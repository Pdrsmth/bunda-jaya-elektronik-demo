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
 * Tambah kolom khas toko ke tabel users bawaan Laravel.
 * Login pakai username, bukan email, karena kasir toko
 * tidak semuanya punya email. Email bawaan Laravel
 * dibuat boleh kosong, bukan dihapus, supaya fitur
 * bawaan Laravel tetap bisa dipakai nanti.
 */
public function up(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->string('username', 50)->unique()->after('id');
        $table->enum('role', ['Owner', 'Admin', 'Kasir']);
        // 0 berarti akun dinonaktifkan. Akun tidak dihapus
        // supaya riwayat transaksi orang itu tetap utuh.
        $table->boolean('is_active')->default(true);
        $table->string('email')->nullable()->change();
    });
}

    /**
     * Reverse the migrations.
     */
    /**
 * Kebalikan up(): buang kolom toko, kembalikan
 * tabel users ke bentuk bawaan Laravel.
 */
public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['username', 'role', 'is_active']);
        $table->string('email')->nullable(false)->change();
    });
}
};
