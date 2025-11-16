<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posters', function (Blueprint $table) {
            $table->increments('id_poster');
            $table->unsignedInteger('id_film');
            $table->string('nama_poster', 255);
            $table->string('file_path_poster', 255);
            $table->string('keterangan', 255);
            $table->timestamps();

            $table->foreign('id_film')
                ->references('id_film')
                ->on('films')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posters');
    }
};
