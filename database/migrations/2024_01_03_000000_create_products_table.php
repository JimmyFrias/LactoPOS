<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained();
            $table->string('name');
            $table->string('barcode')->nullable()->unique();
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->decimal('cost', 10, 2)->default(0);
            $table->unsignedInteger('pieces_per_box')->default(1);
            $table->unsignedInteger('stock_boxes')->default(0);
            $table->unsignedInteger('stock_pieces')->default(0);
            $table->unsignedInteger('min_stock_boxes')->default(5)->comment('Alert threshold for boxes');
            $table->unsignedInteger('min_stock_pieces')->default(10)->comment('Alert threshold for pieces');
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('products');
    }
}
