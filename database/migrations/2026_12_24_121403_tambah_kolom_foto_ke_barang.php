<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tambah kolom foto ke tabel barang.
 *
 * Foto hanya untuk web resmi pelanggan.
 * POS admin tidak menampilkan gambar.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('barang', function (Blueprint $table) {
            // Path foto, contoh barang/abc.jpg.
            // Boleh kosong, barang tanpa foto pakai placeholder.
            $table->string('foto')->nullable()->after('deskripsi');
        });
    }

    public function down(): void
    {
        Schema::table('barang', function (Blueprint $table) {
            $table->dropColumn('foto');
        });
    }
};