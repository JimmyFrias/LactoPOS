<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - LactoPOS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 250px;
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #27ae60;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
        }
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: var(--primary-color);
            color: white;
            overflow-y: auto;
            transition: all 0.3s;
            z-index: 1000;
        }
        .sidebar-brand {
            padding: 1rem;
            font-size: 1.5rem;
            font-weight: bold;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .sidebar-brand i { color: var(--secondary-color); }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 0.75rem 1rem;
            border-radius: 0;
            transition: all 0.2s;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        .sidebar .nav-link i { margin-right: 10px; width: 20px; }
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 2rem;
            min-height: 100vh;
        }
        .topbar {
            background: white;
            padding: 1rem 2rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .card-stat {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            transition: transform 0.2s;
        }
        .card-stat:hover { transform: translateY(-5px); }
        .card-stat .icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        .table-responsive { border-radius: 10px; }
        .btn-primary { background: var(--secondary-color); border-color: var(--secondary-color); }
        .btn-success { background: var(--accent-color); border-color: var(--accent-color); }
        .pos-product-card {
            cursor: pointer;
            transition: all 0.2s;
            border: 2px solid transparent;
        }
        .pos-product-card:hover {
            border-color: var(--secondary-color);
            transform: scale(1.02);
        }
        .pos-product-card.low-stock { border-color: #e74c3c; }
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.active { transform: translateX(0); }
            .main-content { margin-left: 0; }
        }
        .offline-indicator {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 9999;
        }
        .low-stock-badge {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
    </style>
    @stack('styles')
</head>
<body>
    @auth
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <i class="bi bi-cup-hot-fill"></i>
            <span>LactoPOS</span>
        </div>
        <ul class="nav flex-column mt-3">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('pos.*') ? 'active' : '' }}" href="{{ route('pos.index') }}">
                    <i class="bi bi-cart3"></i> Punto de Venta
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('sales.*') ? 'active' : '' }}" href="{{ route('sales.index') }}">
                    <i class="bi bi-receipt"></i> Ventas
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('inventory.*') ? 'active' : '' }}" href="{{ route('inventory.index') }}">
                    <i class="bi bi-box-seam"></i> Inventario
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                    <i class="bi bi-box"></i> Productos
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('restocks.*') ? 'active' : '' }}" href="{{ route('restocks.index') }}">
                    <i class="bi bi-truck"></i> Reabastecimiento
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('cash-registers.*') ? 'active' : '' }}" href="{{ route('cash-registers.index') }}">
                    <i class="bi bi-cash-stack"></i> Arqueo de Caja
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                    <i class="bi bi-bar-chart3"></i> Reportes
                </a>
            </li>
            @if(auth()->user()->isAdmin())
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('activity-logs.*') ? 'active' : '' }}" href="{{ route('activity-logs.index') }}">
                    <i class="bi bi-clock-history"></i> Logs de Actividad
                </a>
            </li>
            @endif
        </ul>
    </nav>
    @endauth

    <div class="main-content">
        @auth
        <div class="topbar">
            <button class="btn btn-sm btn-outline-secondary d-md-none" onclick="document.getElementById('sidebar').classList.toggle('active')">
                <i class="bi bi-list"></i>
            </button>
            <h5 class="mb-0">@yield('page-title', 'Dashboard')</h5>
            <div class="d-flex align-items-center gap-3">
                <span id="connection-status" class="badge bg-success">
                    <i class="bi bi-wifi"></i> Online
                </span>
                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><span class="dropdown-item-text text-muted">{{ auth()->user()->role->name }}</span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right"></i> Cerrar Sesion</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        @endauth

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle"></i>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <div class="offline-indicator" id="pending-sync" style="display:none;">
        <button class="btn btn-warning shadow" onclick="syncOfflineData()">
            <i class="bi bi-arrow-repeat"></i> <span id="pending-count">0</span> ventas pendientes
        </button>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            window.addEventListener('online', updateOnlineStatus);
            window.addEventListener('offline', updateOnlineStatus);
            updateOnlineStatus();
            checkPendingSync();
        });

        function updateOnlineStatus() {
            const status = document.getElementById('connection-status');
            if (status) {
                if (navigator.onLine) {
                    status.className = 'badge bg-success';
                    status.innerHTML = '<i class="bi bi-wifi"></i> Online';
                } else {
                    status.className = 'badge bg-danger';
                    status.innerHTML = '<i class="bi bi-wifi-off"></i> Offline';
                }
            }
        }

        function saveOfflineSale(saleData) {
            let offlineSales = JSON.parse(localStorage.getItem('offline_sales') || '[]');
            saleData.local_id = 'L-' + Date.now();
            saleData.timestamp = new Date().toISOString();
            offlineSales.push(saleData);
            localStorage.setItem('offline_sales', JSON.stringify(offlineSales));
            checkPendingSync();
        }

        function checkPendingSync() {
            let offlineSales = JSON.parse(localStorage.getItem('offline_sales') || '[]');
            const indicator = document.getElementById('pending-sync');
            const countEl = document.getElementById('pending-count');
            if (indicator) {
                if (offlineSales.length > 0) {
                    indicator.style.display = 'block';
                    countEl.textContent = offlineSales.length;
                } else {
                    indicator.style.display = 'none';
                }
            }
        }

        async function syncOfflineData() {
            let offlineSales = JSON.parse(localStorage.getItem('offline_sales') || '[]');
            if (offlineSales.length === 0) return;

            try {
                const response = await fetch('/sync', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ sales: offlineSales })
                });
                const result = await response.json();
                if (result.success) {
                    localStorage.setItem('offline_sales', '[]');
                    checkPendingSync();
                    alert('Sincronizacion completada: ' + result.synced.length + ' ventas');
                    location.reload();
                }
            } catch (e) {
                alert('Error de sincronizacion. Intenta de nuevo.');
            }
        }
    </script>
    @stack('scripts')
</body>
</html>
