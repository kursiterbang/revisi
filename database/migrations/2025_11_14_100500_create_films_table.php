<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('films', function (Blueprint $table) {
            $table->increments('id_film');
            $table->string('judul_film', 255);
            $table->string('durasi', 255);
            $table->string('rating_umur',3);
            $table->date('tanggal_rilis');
            $table->string('genre', 255);
            $table->string('sinopsis', 255);
            $table->string('video_url', 255);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('films');
    }
};
