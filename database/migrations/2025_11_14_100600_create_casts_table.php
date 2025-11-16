<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('casts', function (Blueprint $table) {
            $table->increments('id_cast');
            $table->string('nama_cast', 255);
            $table->string('cast_profile', 255);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('casts');
    }
};
