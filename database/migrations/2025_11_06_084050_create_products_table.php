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
         Schema::create('suppliers',function(Blueprint $table){
            $table->increments('supplier_id');
            $table->string('namespl');
            $table->string('emailspl');
            $table->string('phonespl');
            $table->string('address');
            $table->timestamps();
        });
        Schema::create('categories',function(Blueprint $table){
            $table->increments('category_id');
            $table->string('category_name');
            $table->timestamps();
        } );
        Schema::create('products', function (Blueprint $table) {
            $table->increments('product_id');
            $table->string('nameprd');
            $table->decimal('price',10,2);
            $table->integer('stock')->default(0);
            $table->string('image_path')->default('null');

            $table->unsignedInteger('supplier_id')->nullable(); 
            $table->foreign('supplier_id')
                    ->references('supplier_id')
                    ->on('suppliers')
                    ->onDelete('set null');
            
            $table->unsignedInteger('category_id')->nullable();
            $table->foreign('category_id')
                    ->references('category_id')
                    ->on('categories')
                    ->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
        Schema::dropIfExists('suppliers');
        Schema::dropIfExists('categories');
    }
};
