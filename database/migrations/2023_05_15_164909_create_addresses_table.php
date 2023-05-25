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
        Schema::create('addresses', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id')->unsigned();
            $table->string('name');
            $table->string('mobile');
            $table->text('address');
            $table->text('address_1')->nullable();
            $table->text('landmark')->nullable();
            $table->string('pincode');
            $table->string('city');
            $table->string('state');
            $table->string('country')->nullable();
            $table->tinyInteger('default')->comment('Default')->default(0);
            $table->tinyInteger('type')->comment('type: 1: Home, 2: Office')->default(1);
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};
