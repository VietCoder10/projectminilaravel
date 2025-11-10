<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->increments('order_id');
            $table->string('order_name');
            $table->date('order_date');
            $table->decimal('total',10,2)->default(0);
            $table->enum('status',['open', 'paid', 'cancelled'])->default('open');
            $table->timestamps();
        });
        Schema::create('orders_item',function(Blueprint $table){
            $table->increments('orderitem_id');
            $table->unsignedInteger('order_id');
            $table->foreign('order_id')->references('order_id')->on('orders');
            $table->unsignedInteger('product_id')->nullable();
            $table->foreign('product_id')->references('product_id')->on('products');
            $table->unsignedInteger('quantity');
            $table->decimal('price',10,2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {   
        Schema::dropIfExists(table: 'orders_item');
        Schema::dropIfExists('orders');
    }
};
