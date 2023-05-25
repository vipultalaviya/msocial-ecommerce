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
        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('email')->unique();
            $table->string('mobile');
            $table->date('birth_date')->nullable();
            $table->tinyInteger('gender')->default(0)->comment('1: Male, 2: Female');
            $table->string('fcm_token')->nullable();
            $table->tinyInteger('device_id')->nullable()->comment('1: Android, 2: IOS');
            $table->tinyInteger('status')->comment('1: Active, 2: In-active')->default(1);
            $table->tinyInteger('social_login')->comment('0: default, 1: Google, 2: Facebook, 3: Twitter')->default(0);
            $table->tinyInteger('login_type')->comment('1: Web, 2: Android, 3: IOS')->default(1);
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
