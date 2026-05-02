<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCashRegistersTable extends Migration
{
    public function up()
    {
        Schema::create('cash_registers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->date('date');
            $table->decimal('opening_amount', 10, 2)->comment('Fondo de caja');
            $table->decimal('expected_cash', 10, 2)->nullable()->comment('Opening + sales');
            $table->decimal('actual_bills_1000', 10, 2)->default(0);
            $table->decimal('actual_bills_500', 10, 2)->default(0);
            $table->decimal('actual_bills_200', 10, 2)->default(0);
            $table->decimal('actual_bills_100', 10, 2)->default(0);
            $table->decimal('actual_bills_50', 10, 2)->default(0);
            $table->decimal('actual_bills_20', 10, 2)->default(0);
            $table->decimal('actual_coins_10', 10, 2)->default(0);
            $table->decimal('actual_coins_5', 10, 2)->default(0);
            $table->decimal('actual_coins_2', 10, 2)->default(0);
            $table->decimal('actual_coins_1', 10, 2)->default(0);
            $table->decimal('actual_coins_050', 10, 2)->default(0);
            $table->decimal('actual_total', 10, 2)->nullable()->comment('Sum of all bills and coins');
            $table->decimal('difference', 10, 2)->nullable()->comment('actual_total - expected_cash');
            $table->string('status')->default('open')->comment('open, closed');
            $table->text('observations')->nullable();
            $table->timestamp('opened_at');
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('cash_registers');
    }
}
