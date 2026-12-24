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
 * Bikin tabel pembelian, catatan barang masuk dari supplier.
 * Ini header-nya, rincian barangnya di pembelian_detail.
 * Status bayar menentukan apakah pembelian ini melahirkan
 * hutang supplier atau tidak.
 */
public function up(): void
{
    Schema::create('pembelian', function (Blueprint $table) {
        $table->id();
        // Nomor dokumen format BUY-YYYYMMDD-NNNN, unik.
        $table->string('nomor', 50)->unique();
        $table->date('tanggal');
        $table->foreignId('supplier_id')
            ->constrained('supplier')
            ->restrictOnDelete()
            ->cascadeOnUpdate();
        $table->decimal('total', 15, 2)->default(0);
        $table->enum('status_bayar', ['Lunas', 'Hutang']);
        // Metode bayar dan jatuh tempo saling bergantian:
        // lunas diisi metode bayarnya, hutang diisi jatuh temponya.
        $table->string('metode_bayar', 20)->nullable();
        $table->date('jatuh_tempo')->nullable();
        // Siapa yang menginput, buat jejak audit.
        $table->foreignId('user_id')
            ->constrained('users')
            ->restrictOnDelete()
            ->cascadeOnUpdate();
        // Kunci anti double-submit dari frontend.
        // Klik simpan dua kali tidak jadi dua pembelian.
        $table->string('idempotency_key', 64)->nullable()->unique();
        $table->timestamps();

        $table->index('tanggal');
        $table->index('status_bayar');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembelian');
    }
};
