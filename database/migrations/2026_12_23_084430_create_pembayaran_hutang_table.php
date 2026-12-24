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
 * Bikin tabel riwayat cicilan hutang supplier.
 * Satu hutang bisa dicicil berkali-kali, tiap cicilan
 * satu baris di sini. Ini catatan sejarah, tidak diedit.
 */
public function up(): void
{
    Schema::create('pembayaran_hutang', function (Blueprint $table) {
        $table->id();
        $table->foreignId('hutang_id')
            ->constrained('hutang_supplier')
            ->restrictOnDelete()
            ->cascadeOnUpdate();
        $table->date('tanggal_bayar');
        $table->decimal('jumlah_bayar', 15, 2);
        $table->string('metode_bayar', 20);
        // Siapa yang mencatat pembayaran, jejak audit.
        $table->foreignId('user_id')
            ->constrained('users')
            ->restrictOnDelete()
            ->cascadeOnUpdate();
        $table->timestamp('created_at')->nullable();

        $table->index('tanggal_bayar');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran_hutang');
    }
};
