<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_tayangs', function (Blueprint $table) {
            $table->increments('id_jadwal');
            $table->unsignedInteger('id_studio');
            $table->unsignedInteger('id_film');
            $table->date('tanggal_tayang');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->timestamps();

            $table->foreign('id_studio')
                ->references('id_studio')
                ->on('studios')
                ->onDelete('cascade')
                ->onUpdate('cascade');

        $table->foreign('id_film')
                ->references('id_film')
                ->on('films')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_tayangs');
    }
};
