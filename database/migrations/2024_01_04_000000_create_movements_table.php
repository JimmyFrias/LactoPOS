<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMovementsTable extends Migration
{
    public function up()
    {
        Schema::create('movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained();
            $table->foreignId('user_id')->nullable()->constrained();
            $table->string('type')->comment('entry, exit, adjustment, sale, restock');
            $table->string('quantity_type')->comment('box, piece');
            $table->unsignedInteger('quantity');
            $table->integer('stock_boxes_before');
            $table->integer('stock_pieces_before');
            $table->integer('stock_boxes_after');
            $table->integer('stock_pieces_after');
            $table->text('reason')->nullable();
            $table->foreignId('reference_id')->nullable()->comment('Related sale_id, restock_id, etc.');
            $table->string('reference_type')->nullable()->comment('Sale, Restock, Adjustment');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('movements');
    }
}
