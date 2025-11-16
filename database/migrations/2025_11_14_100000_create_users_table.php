<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->increments('id_user'); // PK int(11) auto increment
            $table->string('nama', length:255);
            $table->string('email')->unique();   // sesuai kebutuhan sebenarnya
            $table->string('password', 255);
            $table->string('no_telp', 255);
            $table->date('tanggal_lahir');
            $table->string('gambar_profil', 255)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
