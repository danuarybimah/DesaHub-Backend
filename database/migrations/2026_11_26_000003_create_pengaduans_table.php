<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Pengaduan anonim: tidak ada kolom nama, kontak, atau alamat pelapor.
        Schema::create('pengaduans', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique();
            $table->string('kategori', 30);
            $table->string('judul', 150);
            $table->text('isi');
            $table->string('lokasi', 150)->nullable();
            $table->string('status', 20)->default('Diterima');
            $table->text('tanggapan')->nullable();
            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaduans');
    }
};
