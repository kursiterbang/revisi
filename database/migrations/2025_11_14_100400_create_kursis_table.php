<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kursis', function (Blueprint $table) {
            $table->increments('id_kursi'); // PK
            $table->unsignedInteger('id_studio'); // FK
            $table->string('kode_kursi', 255);
            $table->string('status', 255);
            $table->timestamps();

            // Foreign Key
            $table->foreign('id_studio')
                ->references('id_studio')
                ->on('studios')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kursis');
    }
};
