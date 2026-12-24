<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Bikin tabel kategori barang, contohnya TV, Kulkas, CCTV.
     * Nama kategori unik supaya tidak ada kategori dobel
     * yang bikin laporan berantakan.
     */
    public function up(): void
    {
        Schema::create('kategori', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100)->unique();
            $table->text('deskripsi')->nullable();
            // timestamps() membuat kolom created_at dan updated_at.
            // Laravel mengisi dua kolom ini otomatis tiap data
            // dibuat atau diubah, kita tidak perlu urus manual.
            $table->timestamps();
        });
    }

    /**
     * Kebalikan up(): hapus tabelnya.
     * Dipakai saat php artisan migrate:rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('kategori');
    }
};