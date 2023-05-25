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
        Schema::create('variations', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('product_id')->unsigned();
            $table->string('product_type_id')->nullable();
            $table->integer('color_id')->unsigned();
            $table->integer('size_id')->unsigned()->nullable();
            $table->text('images')->nullable();
            $table->integer('purchase_price')->unsigned()->default(0)->comment("In Paisa, Purchase price");
            $table->integer('price')->unsigned()->default(0)->comment("In Paisa, Selling Price");
            $table->integer('discount')->unsigned()->default(0)->comment("percentage");
            $table->integer('qty')->default(0);
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            $table->foreign('color_id')->references('id')->on('colors')->onDelete('cascade');
            $table->foreign('size_id')->references('id')->on('sizes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('variations');
    }
};
