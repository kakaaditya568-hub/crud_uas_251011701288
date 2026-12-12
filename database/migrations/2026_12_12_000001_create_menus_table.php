<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id('id_menu');
            $table->string('gambar')->nullable();
            $table->string('nama_menu', 100);
            $table->string('kategori', 50);
            $table->unsignedInteger('harga');
            $table->text('deskripsi');
            $table->string('level_pedas', 20);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
