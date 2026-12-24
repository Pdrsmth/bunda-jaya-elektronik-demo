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
 * Bikin tabel hutang ke supplier.
 * Satu pembelian berstatus Hutang melahirkan tepat
 * satu record di sini, makanya pembelian_id unik.
 * Sisa hutang disimpan, bukan dihitung ulang terus,
 * supaya daftar hutang bisa difilter dan diurutkan cepat.
 */
public function up(): void
{
    Schema::create('hutang_supplier', function (Blueprint $table) {
        $table->id();
        $table->foreignId('pembelian_id')
            ->unique()
            ->constrained('pembelian')
            ->restrictOnDelete()
            ->cascadeOnUpdate();
        $table->foreignId('supplier_id')
            ->constrained('supplier')
            ->restrictOnDelete()
            ->cascadeOnUpdate();
        $table->decimal('total_hutang', 15, 2);
        $table->decimal('sudah_dibayar', 15, 2)->default(0);
        // total_hutang dikurangi sudah_dibayar.
        // Backend yang menjaga angka ini selalu sinkron.
        $table->decimal('sisa_hutang', 15, 2);
        $table->date('jatuh_tempo');
        $table->enum('status', ['Belum Lunas', 'Lunas'])
            ->default('Belum Lunas');
        $table->timestamps();

        $table->index('status');
        $table->index('jatuh_tempo');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hutang_supplier');
    }
};
