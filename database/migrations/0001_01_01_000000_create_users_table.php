<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->increments('uid');
            $table->string('username', 30)->unique();
            $table->string('email', 254)->unique();

            // Allow enough space for a password hash.
            $table->string('password', 255);

            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropifExists('users');
    }
};
