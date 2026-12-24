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
 * Bikin tabel piutang pelanggan, penjualan kredit.
 * Satu transaksi kredit melahirkan tepat satu piutang,
 * makanya transaksi_id unik.
 * Kreditnya fleksibel: cicilan bebas kapan pun,
 * berapa pun, asal tidak melebihi sisa.
 */
public function up(): void
{
    Schema::create('piutang_pelanggan', function (Blueprint $table) {
        $table->id();
        $table->foreignId('transaksi_id')
            ->unique()
            ->constrained('transaksi')
            ->restrictOnDelete()
            ->cascadeOnUpdate();
        // Pelanggan tidak punya tabel master sendiri,
        // namanya dicatat langsung di sini.
        $table->string('pelanggan_nama', 100);
        $table->string('pelanggan_kontak', 30);
        $table->decimal('total_piutang', 15, 2);
        // Uang muka saat checkout, kalau ada.
        $table->decimal('uang_muka', 15, 2)->default(0);
        $table->decimal('sudah_dibayar', 15, 2)->default(0);
        // total_piutang dikurangi sudah_dibayar.
        $table->decimal('sisa_piutang', 15, 2);
        $table->enum('status', ['Belum Lunas', 'Lunas'])
            ->default('Belum Lunas');
        $table->timestamps();

        $table->index('status');
        $table->index('pelanggan_nama');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('piutang_pelanggan');
    }
};
