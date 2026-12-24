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
 * Bikin tabel barang, data master produk yang dijual toko.
 * Tiap barang wajib punya kategori dan merek, makanya
 * dua kolom itu foreign key, bukan teks bebas.
 */
public function up(): void
{
    Schema::create('barang', function (Blueprint $table) {
        $table->id();

        // Kode barang unik, dipakai kasir buat cari barang cepat.
        $table->string('kode', 20)->unique();
        $table->string('nama', 200);

        // foreignId bikin kolom kategori_id sekaligus relasinya.
        // restrictOnDelete: kategori yang masih dipakai barang
        // tidak boleh dihapus, biar barang tidak jadi yatim.
        $table->foreignId('kategori_id')
            ->constrained('kategori')
            ->restrictOnDelete()
            ->cascadeOnUpdate();
        $table->foreignId('merek_id')
            ->constrained('merek')
            ->restrictOnDelete()
            ->cascadeOnUpdate();

        $table->string('satuan', 20)->default('Unit');

        // Uang selalu decimal, jangan float.
        // Float bisa bikin Rp2.750.000 jadi 2749999.99 diam-diam.
        $table->decimal('harga_beli', 15, 2)->default(0);
        $table->decimal('harga_jual', 15, 2)->default(0);

        // Stok saat ini, diubah backend tiap pembelian dan penjualan.
        // stok_minimum batas alert kalau stok menipis.
        $table->integer('stok')->default(0);
        $table->integer('stok_minimum')->default(1);

        $table->text('deskripsi')->nullable();
        $table->timestamps();

        // Index buat kolom yang sering dicari atau difilter,
        // biar query tetap cepat saat barang sudah ribuan.
        $table->index('nama');
        $table->index('stok');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barang');
    }
};
