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
 * Bikin tabel kas harian toko.
 * Satu baris per tanggal, makanya tanggal unik.
 * Saldo akhir hari ini jadi saldo awal besok.
 */
public function up(): void
{
    Schema::create('kas', function (Blueprint $table) {
        $table->id();
        $table->date('tanggal')->unique();
        $table->decimal('saldo_awal', 15, 2)->default(0);
        // Kas masuk dari penjualan tunai,
        // kas keluar buat pembelian tunai.
        $table->decimal('kas_masuk', 15, 2)->default(0);
        $table->decimal('kas_keluar', 15, 2)->default(0);
        // saldo_awal tambah kas_masuk kurang kas_keluar.
        $table->decimal('saldo_akhir', 15, 2)->default(0);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kas');
    }
};
