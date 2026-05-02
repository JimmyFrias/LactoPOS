<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            ['category_id' => 1, 'name' => 'Leche Entera 1L', 'barcode' => '7501234567001', 'price' => 25.00, 'cost' => 18.00, 'pieces_per_box' => 12, 'stock_boxes' => 50, 'stock_pieces' => 24, 'min_stock_boxes' => 10, 'min_stock_pieces' => 24],
            ['category_id' => 1, 'name' => 'Leche Deslactosada 1L', 'barcode' => '7501234567002', 'price' => 29.00, 'cost' => 21.00, 'pieces_per_box' => 12, 'stock_boxes' => 30, 'stock_pieces' => 6, 'min_stock_boxes' => 10, 'min_stock_pieces' => 24],
            ['category_id' => 1, 'name' => 'Leche Descremada 1L', 'barcode' => '7501234567003', 'price' => 27.00, 'cost' => 19.00, 'pieces_per_box' => 12, 'stock_boxes' => 25, 'stock_pieces' => 0, 'min_stock_boxes' => 10, 'min_stock_pieces' => 24],
            ['category_id' => 2, 'name' => 'Yogurt Natural 1kg', 'barcode' => '7501234567004', 'price' => 45.00, 'cost' => 32.00, 'pieces_per_box' => 6, 'stock_boxes' => 20, 'stock_pieces' => 3, 'min_stock_boxes' => 5, 'min_stock_pieces' => 12],
            ['category_id' => 2, 'name' => 'Yogurt Fresa 250ml', 'barcode' => '7501234567005', 'price' => 12.00, 'cost' => 8.00, 'pieces_per_box' => 24, 'stock_boxes' => 15, 'stock_pieces' => 12, 'min_stock_boxes' => 5, 'min_stock_pieces' => 24],
            ['category_id' => 2, 'name' => 'Yogurt Durazno 250ml', 'barcode' => '7501234567006', 'price' => 12.00, 'cost' => 8.00, 'pieces_per_box' => 24, 'stock_boxes' => 10, 'stock_pieces' => 8, 'min_stock_boxes' => 5, 'min_stock_pieces' => 24],
            ['category_id' => 3, 'name' => 'Queso Panela 400g', 'barcode' => '7501234567007', 'price' => 42.00, 'cost' => 30.00, 'pieces_per_box' => 20, 'stock_boxes' => 15, 'stock_pieces' => 5, 'min_stock_boxes' => 5, 'min_stock_pieces' => 20],
            ['category_id' => 3, 'name' => 'Queso Oaxaca 250g', 'barcode' => '7501234567008', 'price' => 38.00, 'cost' => 27.00, 'pieces_per_box' => 20, 'stock_boxes' => 12, 'stock_pieces' => 0, 'min_stock_boxes' => 5, 'min_stock_pieces' => 20],
            ['category_id' => 3, 'name' => 'Queso Fresco 500g', 'barcode' => '7501234567009', 'price' => 55.00, 'cost' => 38.00, 'pieces_per_box' => 10, 'stock_boxes' => 8, 'stock_pieces' => 3, 'min_stock_boxes' => 3, 'min_stock_pieces' => 10],
            ['category_id' => 4, 'name' => 'Crema Acida 500ml', 'barcode' => '7501234567010', 'price' => 32.00, 'cost' => 22.00, 'pieces_per_box' => 12, 'stock_boxes' => 20, 'stock_pieces' => 6, 'min_stock_boxes' => 5, 'min_stock_pieces' => 12],
            ['category_id' => 4, 'name' => 'Crema para Cafe 250ml', 'barcode' => '7501234567011', 'price' => 18.00, 'cost' => 12.00, 'pieces_per_box' => 24, 'stock_boxes' => 10, 'stock_pieces' => 0, 'min_stock_boxes' => 3, 'min_stock_pieces' => 24],
            ['category_id' => 5, 'name' => 'Mantequilla sin Sal 250g', 'barcode' => '7501234567012', 'price' => 45.00, 'cost' => 32.00, 'pieces_per_box' => 24, 'stock_boxes' => 15, 'stock_pieces' => 12, 'min_stock_boxes' => 5, 'min_stock_pieces' => 24],
            ['category_id' => 5, 'name' => 'Mantequilla con Sal 250g', 'barcode' => '7501234567013', 'price' => 45.00, 'cost' => 32.00, 'pieces_per_box' => 24, 'stock_boxes' => 10, 'stock_pieces' => 6, 'min_stock_boxes' => 5, 'min_stock_pieces' => 24],
            ['category_id' => 6, 'name' => 'Cajeta Celaya 380g', 'barcode' => '7501234567014', 'price' => 65.00, 'cost' => 45.00, 'pieces_per_box' => 12, 'stock_boxes' => 8, 'stock_pieces' => 4, 'min_stock_boxes' => 3, 'min_stock_pieces' => 12],
            ['category_id' => 6, 'name' => 'Leche Condensada 390g', 'barcode' => '7501234567015', 'price' => 28.00, 'cost' => 20.00, 'pieces_per_box' => 24, 'stock_boxes' => 20, 'stock_pieces' => 0, 'min_stock_boxes' => 5, 'min_stock_pieces' => 24],
        ];
        foreach ($products as $prod) {
            Product::create($prod);
        }
    }
}
