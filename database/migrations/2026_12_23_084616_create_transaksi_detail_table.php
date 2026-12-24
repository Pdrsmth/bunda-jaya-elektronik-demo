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
 * Bikin tabel rincian penjualan, satu baris per barang.
 * Harga jual dan harga beli dua-duanya snapshot saat
 * transaksi, karena laba dihitung dari selisih keduanya
 * dan harga master bisa berubah besok.
 */
public function up(): void
{
    Schema::create('transaksi_detail', function (Blueprint $table) {
        $table->id();
        $table->foreignId('transaksi_id')
            ->constrained('transaksi')
            ->restrictOnDelete()
            ->cascadeOnUpdate();
        $table->foreignId('barang_id')
            ->constrained('barang')
            ->restrictOnDelete()
            ->cascadeOnUpdate();
        $table->integer('jumlah');
        $table->decimal('harga_jual', 15, 2);
        $table->decimal('harga_beli', 15, 2);
        // jumlah kali harga_jual.
        $table->decimal('subtotal', 15, 2);
        $table->timestamp('created_at')->nullable();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_detail');
    }
};
