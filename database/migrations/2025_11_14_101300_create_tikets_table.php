<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tikets', function (Blueprint $table) {
            $table->increments('id_tiket');
            
            $table->unsignedInteger('id_transaksi');
            $table->unsignedInteger('id_jadwal');
            $table->unsignedInteger('id_film');
            $table->unsignedInteger('id_kursi');
            
            $table->float('harga_tiket');

            $table->timestamps();

            // FK Transaksi
            $table->foreign('id_transaksi')
                ->references('id_transaksi')
                ->on('transaksis')
                ->onDelete('cascade');

            // FK Jadwal
            $table->foreign('id_jadwal')
                ->references('id_jadwal')
                ->on('jadwal_tayangs')
                ->onDelete('cascade');

            // FK Film
            $table->foreign('id_film')
                ->references('id_film')
                ->on('films')
                ->onDelete('cascade');

            // FK Kursi
            $table->foreign('id_kursi')
                ->references('id_kursi')
                ->on('kursis')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tikets');
    }
};
