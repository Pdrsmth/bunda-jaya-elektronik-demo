<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    /**
 * Bikin tabel rincian pembelian, satu baris per barang.
 * Harga beli di sini snapshot harga saat transaksi,
 * bukan harga master barang yang bisa berubah besok.
 * Riwayat harus tetap jujur.
 */
public function up(): void
{
    Schema::create('pembelian_detail', function (Blueprint $table) {
        $table->id();
        $table->foreignId('pembelian_id')
            ->constrained('pembelian')
            ->restrictOnDelete()
            ->cascadeOnUpdate();
        $table->foreignId('barang_id')
            ->constrained('barang')
            ->restrictOnDelete()
            ->cascadeOnUpdate();
        $table->integer('jumlah');
        $table->decimal('harga_beli', 15, 2);
        // jumlah kali harga_beli, disimpan supaya laporan
        // tidak perlu menghitung ulang tiap kali dibuka.
        $table->decimal('subtotal', 15, 2);
        // Detail tidak pernah diubah setelah dibuat,
        // jadi cukup created_at, tidak perlu updated_at.
        $table->timestamp('created_at')->nullable();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembelian_detail');
    }
};
