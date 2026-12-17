<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('direktoris', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('kategori', 20);
            $table->text('deskripsi')->nullable();
            $table->string('alamat')->nullable();
            $table->string('jam_operasional', 150)->nullable();
            $table->string('kontak', 100)->nullable();
            $table->string('tautan_peta', 500)->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();

            $table->index('kategori');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('direktoris');
    }
};
