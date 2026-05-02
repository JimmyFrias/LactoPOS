<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', 'name', 'barcode', 'description', 'price', 'cost',
        'pieces_per_box', 'stock_boxes', 'stock_pieces',
        'min_stock_boxes', 'min_stock_pieces', 'image', 'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'cost' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function saleDetails()
    {
        return $this->hasMany(SaleDetail::class);
    }

    public function movements()
    {
        return $this->hasMany(Movement::class);
    }

    public function restockDetails()
    {
        return $this->hasMany(RestockDetail::class);
    }

    public function getTotalStock()
    {
        return ($this->stock_boxes * $this->pieces_per_box) + $this->stock_pieces;
    }

    public function isLowStock()
    {
        $totalPieces = $this->getTotalStock();
        $minPieces = ($this->min_stock_boxes * $this->pieces_per_box) + $this->min_stock_pieces;
        return $totalPieces <= $minPieces;
    }

    public function getImageUrl()
    {
        return $this->image ? asset('storage/' . $this->image) : asset('images/no-image.png');
    }
}
