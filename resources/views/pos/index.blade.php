@extends('layouts.app')

@section('title', 'Punto de Venta')
@section('page-title', 'Punto de Venta')

@section('content')
@if(!$activeCashRegister)
<div class="alert alert-warning text-center">
    <i class="bi bi-exclamation-triangle"></i> Debes abrir caja antes de realizar ventas.
    <a href="{{ route('cash-registers.create') }}" class="btn btn-sm btn-warning ms-2">Abrir Caja</a>
</div>
@endif

<div class="row">
    <div class="col-lg-7">
        <div class="card card-stat mb-3">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col">
                        <input type="text" id="search-product" class="form-control" placeholder="Buscar producto por nombre o codigo de barras..." autofocus>
                    </div>
                </div>
                <div class="mb-2">
                    <button class="btn btn-sm btn-outline-secondary category-btn active" data-category="all">Todos</button>
                    @foreach($categories as $cat)
                    <button class="btn btn-sm btn-outline-secondary category-btn" data-category="{{ $cat->id }}">{{ $cat->name }}</button>
                    @endforeach
                </div>
                <div class="row g-2" id="products-grid" style="max-height: 500px; overflow-y: auto;">
                    @foreach($products as $product)
                    <div class="col-4 col-md-3 product-item" data-id="{{ $product['id'] }}" onclick="addToCart({{ $product['id'] }})">
                        <div class="card pos-product-card h-100 {{ $product['isLowStock'] ? 'low-stock' : '' }}">
                            <div class="card-body p-2 text-center">
                                <h6 class="mb-1 text-truncate">{{ $product['name'] }}</h6>
                                <small class="text-primary fw-bold">${{ number_format($product['price'], 2) }}</small>
                                <div class="small text-muted">
                                    <i class="bi bi-box"></i> {{ $product['stock_boxes'] }} | <i class="bi bi-box-seam"></i> {{ $product['stock_pieces'] }}
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card card-stat">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-cart3"></i> Carrito de Venta</h5>
            </div>
            <div class="card-body">
                <div id="cart-items" style="max-height: 300px; overflow-y: auto;">
                    <p class="text-center text-muted py-4" id="empty-cart-msg">
                        <i class="bi bi-cart-x" style="font-size: 2rem;"></i><br>
                        El carrito esta vacio
                    </p>
                </div>
                <hr>
                <div class="mb-2">
                    <label class="form-label">Cliente (opcional)</label>
                    <input type="text" id="customer-name" class="form-control form-control-sm" placeholder="Nombre del cliente">
                </div>
                <table class="table table-sm mb-2">
                    <tr><td>Subtotal:</td><td class="text-end" id="subtotal">$0.00</td></tr>
                    <tr><td>IVA (16%):</td><td class="text-end" id="tax">$0.00</td></tr>
                    <tr class="table-active"><td><strong>TOTAL:</strong></td><td class="text-end"><strong id="total">$0.00</strong></td></tr>
                </table>
                <div class="mb-2">
                    <label class="form-label">Monto Recibido</label>
                    <input type="number" id="amount-paid" class="form-control" step="0.01" min="0" value="0">
                </div>
                <div class="alert alert-success py-2">
                    <strong>Cambio:</strong> <span id="change-amount">$0.00</span>
                </div>
                <button class="btn btn-success w-100 btn-lg" id="btn-complete-sale" onclick="completeSale()" disabled>
                    <i class="bi bi-check-circle"></i> Completar Venta
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="quantityModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Seleccionar Cantidad</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <p><strong id="modal-product-name"></strong></p>
                <div class="mb-3">
                    <label class="form-label">Tipo</label>
                    <select class="form-select" id="modal-quantity-type">
                        <option value="piece">Piezas</option>
                        <option value="box">Cajas</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Cantidad</label>
                    <input type="number" class="form-control" id="modal-quantity" value="1" min="1" autofocus>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="btn-confirm-cart">
                    <i class="bi bi-cart-plus"></i> Agregar
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let cart = [];
    let currentProduct = null;
    const products = @json($products);
    const qtyModal = new bootstrap.Modal(document.getElementById('quantityModal'));

    document.getElementById('search-product').addEventListener('input', function(e) {
        const query = e.target.value.toLowerCase();
        document.querySelectorAll('.product-item').forEach(function(item) {
            const id = parseInt(item.dataset.id);
            const p = products.find(function(x) { return x.id === id; });
            item.style.display = (p && p.name.toLowerCase().includes(query)) ? '' : 'none';
        });
    });

    document.querySelectorAll('.category-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.category-btn').forEach(function(b) { b.classList.remove('active'); });
            this.classList.add('active');
            const cat = this.dataset.category;
            document.querySelectorAll('.product-item').forEach(function(item) {
                const id = parseInt(item.dataset.id);
                const p = products.find(function(x) { return x.id === id; });
                item.style.display = (cat === 'all' || (p && p.category_id === parseInt(cat))) ? '' : 'none';
            });
        });
    });

    window.addToCart = function(productId) {
        var p = products.find(function(x) { return x.id === productId; });
        if (!p) return;
        currentProduct = p;
        document.getElementById('modal-product-name').textContent = p.name;
        document.getElementById('modal-quantity').value = 1;
        document.getElementById('modal-quantity-type').value = 'piece';
        qtyModal.show();
    };

    document.getElementById('btn-confirm-cart').addEventListener('click', function(e) {
        e.preventDefault();
        if (!currentProduct) return;
        var type = document.getElementById('modal-quantity-type').value;
        var qty = parseInt(document.getElementById('modal-quantity').value);
        if (qty < 1 || isNaN(qty)) return;
        var unitPrice = parseFloat(currentProduct.price);
        var existing = cart.find(function(i) { return i.product_id === currentProduct.id && i.quantity_type === type; });
        if (existing) {
            existing.quantity += qty;
            existing.total = existing.quantity * existing.unit_price;
        } else {
            cart.push({
                product_id: currentProduct.id,
                name: currentProduct.name,
                quantity_type: type,
                quantity: qty,
                unit_price: unitPrice,
                total: qty * unitPrice
            });
        }
        renderCart();
        qtyModal.hide();
        document.getElementById('modal-quantity').value = 1;
        playBeep();
    });

    window.removeFromCart = function(index) {
        cart.splice(index, 1);
        renderCart();
    };

    function renderCart() {
        var container = document.getElementById('cart-items');
        if (cart.length === 0) {
            container.innerHTML = '<p class="text-center text-muted py-4" id="empty-cart-msg"><i class="bi bi-cart-x" style="font-size: 2rem;"></i><br>El carrito esta vacio</p>';
            document.getElementById('btn-complete-sale').disabled = true;
        } else {
            var html = '';
            for (var i = 0; i < cart.length; i++) {
                var item = cart[i];
                var t = item.quantity * item.unit_price;
                html += '<div class="d-flex justify-content-between align-items-center mb-2 p-2 bg-light rounded">' +
                    '<div><strong class="d-block">' + item.name + '</strong>' +
                    '<small class="text-muted">' + item.quantity + ' ' + (item.quantity_type === 'box' ? 'caja(s)' : 'pieza(s)') + ' x $' + item.unit_price.toFixed(2) + '</small></div>' +
                    '<div class="d-flex align-items-center gap-2"><strong>$' + t.toFixed(2) + '</strong>' +
                    '<button class="btn btn-sm btn-danger py-0" onclick="removeFromCart(' + i + ')"><i class="bi bi-x"></i></button></div></div>';
            }
            container.innerHTML = html;
            document.getElementById('btn-complete-sale').disabled = false;
        }
        updateTotals();
    }

    function updateTotals() {
        var subtotal = 0;
        for (var i = 0; i < cart.length; i++) {
            subtotal += cart[i].quantity * cart[i].unit_price;
        }
        var tax = subtotal * 0.16;
        var total = subtotal + tax;
        document.getElementById('subtotal').textContent = '$' + subtotal.toFixed(2);
        document.getElementById('tax').textContent = '$' + tax.toFixed(2);
        document.getElementById('total').textContent = '$' + total.toFixed(2);
        updateChange(total);
    }

    function updateChange(total) {
        var paid = parseFloat(document.getElementById('amount-paid').value) || 0;
        var change = paid - total;
        document.getElementById('change-amount').textContent = '$' + Math.max(0, change).toFixed(2);
    }

    document.getElementById('amount-paid').addEventListener('input', function() {
        var totalText = document.getElementById('total').textContent.replace('$', '');
        updateChange(parseFloat(totalText));
    });

    window.completeSale = async function() {
        if (cart.length === 0) return;
        var total = parseFloat(document.getElementById('total').textContent.replace('$', ''));
        var paid = parseFloat(document.getElementById('amount-paid').value) || 0;
        if (paid < total) { alert('El monto recibido es menor al total.'); return; }
        var btn = document.getElementById('btn-complete-sale');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Procesando...';
        var subtotal = 0;
        for (var i = 0; i < cart.length; i++) { subtotal += cart[i].quantity * cart[i].unit_price; }
        var tax = subtotal * 0.16;
        try {
            var response = await fetch('{{ route("pos.store") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify({ customer_name: document.getElementById('customer-name').value, items: cart, subtotal: subtotal, tax: tax, total: total, amount_paid: paid, payment_method: 'cash' })
            });
            var result = await response.json();
            if (result.success) {
                window.open('/pos/' + result.sale.id + '/print', '_blank');
                cart = []; renderCart();
                document.getElementById('customer-name').value = '';
                document.getElementById('amount-paid').value = 0;
                location.reload();
            } else { throw new Error(result.error); }
        } catch (e) {
            if (!navigator.onLine) { saveOfflineSale({ customer_name: document.getElementById('customer-name').value, items: cart, subtotal: subtotal, tax: tax, total: total, amount_paid: paid, payment_method: 'cash' }); cart = []; renderCart(); alert('Sin conexion. Venta guardada offline.'); location.reload(); }
            else { alert('Error: ' + e.message); }
        }
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-check-circle"></i> Completar Venta';
    };

    function playBeep() {
        try { var ctx = new (window.AudioContext || window.webkitAudioContext)(); var osc = ctx.createOscillator(); var gain = ctx.createGain(); osc.connect(gain); gain.connect(ctx.destination); osc.frequency.value = 800; gain.gain.value = 0.1; osc.start(); osc.stop(ctx.currentTime + 0.1); } catch(e) {}
    }
});
</script>
@endpush
