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
 * Bikin tabel transaksi penjualan, header struk kasir.
 * Rincian barangnya di transaksi_detail.
 * Semua angka uang dihitung backend, frontend hanya
 * mengirim barang dan jumlah bayar.
 */
public function up(): void
{
    Schema::create('transaksi', function (Blueprint $table) {
        $table->id();
        // Nomor struk format TRX-YYYYMMDD-NNNN, unik.
        $table->string('nomor', 50)->unique();
        $table->dateTime('tanggal');
        // Kasir yang melayani, jejak audit.
        // Nama kolom kasir_id, tabelnya tetap users.
        $table->foreignId('kasir_id')
            ->constrained('users')
            ->restrictOnDelete()
            ->cascadeOnUpdate();
        $table->decimal('subtotal', 15, 2);
        // Diskon bisa nominal rupiah atau persen.
        // diskon_amount selalu hasil akhirnya dalam rupiah,
        // supaya laporan tidak perlu menebak tipe diskonnya.
        $table->enum('diskon_tipe', ['Nominal', 'Persen'])->nullable();
        $table->decimal('diskon_nilai', 15, 2)->default(0);
        $table->decimal('diskon_amount', 15, 2)->default(0);
        $table->decimal('total', 15, 2);
        $table->string('metode_bayar', 20);
        $table->decimal('jumlah_bayar', 15, 2);
        $table->decimal('kembalian', 15, 2)->default(0);
        // Kunci anti double-submit, sama kayak pembelian.
        // Kasir klik bayar dua kali tidak jadi dua struk.
        $table->string('idempotency_key', 64)->nullable()->unique();
        $table->timestamps();

        $table->index('tanggal');
        $table->index('metode_bayar');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
