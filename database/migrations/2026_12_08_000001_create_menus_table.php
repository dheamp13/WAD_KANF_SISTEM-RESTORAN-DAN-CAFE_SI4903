<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('menus');
        if (!Schema::hasTable('menu')) {
            Schema::create('menu', function (Blueprint $table) {
                $table->id();
                $table->string('nama');
                $table->string('kategori');
                $table->integer('harga');
                $table->string('alergen')->nullable();
                $table->string('halal')->nullable();
                $table->text('deskripsi')->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('menu');
    }
};