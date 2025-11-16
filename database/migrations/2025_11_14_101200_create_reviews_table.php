<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->increments('id_review');
            $table->unsignedInteger('id_film'); 
            $table->unsignedInteger('id_user'); 
            $table->unsignedInteger('id_pembayaran'); 
            $table->integer('rating');
            $table->timestamps();

            $table->foreign('id_film')
                ->references('id_film')
                ->on('films')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreign('id_user')
                ->references('id_user')
                ->on('users')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreign('id_pembayaran')
                ->references('id_pembayaran')
                ->on('pembayarans')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
