<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_casts', function (Blueprint $table) {
            $table->increments('id_detail_cast');
            $table->unsignedInteger('id_cast');
            $table->unsignedInteger('id_film');
            $table->string('role_cast', 255);
            $table->timestamps();

            $table->foreign('id_cast')
                ->references('id_cast')
                ->on('casts')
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
        Schema::dropIfExists('detail_casts');
    }
};
