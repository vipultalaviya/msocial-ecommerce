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
        Schema::create('offers', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name')->nullable();
            $table->string('code')->unique();
            $table->unsignedInteger('discount')->default(0)->comment('In %');
            $table->unsignedInteger('amount')->default(0)->comment('In Paisa');
            $table->unsignedInteger('amount_limit')->default(0);
            $table->date('start_date');
            $table->date('end_date');
            $table->string('image')->nullable()->comment('Profile Pic');
            $table->longText('description')->nullable();
            $table->tinyInteger('use_time')->default(1)->unsigned()->comment('1: Multiple, 2: Single Time');
            $table->tinyInteger('status')->comment('1: Active, 2: In-active')->default(1);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offers');
    }
};
