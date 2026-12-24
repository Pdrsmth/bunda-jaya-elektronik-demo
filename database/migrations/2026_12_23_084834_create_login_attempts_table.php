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
 * Bikin tabel pencatat percobaan login gagal.
 * Dipakai membatasi brute-force: alamat IP dan username
 * yang sama gagal berkali-kali, login dikunci sementara.
 * Catatan: Laravel punya rate limiting bawaan, tabel ini
 * dipertahankan dulu demi fitur sama persis, dievaluasi
 * lagi di Fase 4 auth.
 */
public function up(): void
{
    Schema::create('login_attempts', function (Blueprint $table) {
        $table->id();
        // 45 karakter cukup buat alamat IPv6 terpanjang.
        $table->string('ip', 45);
        $table->string('username', 50);
        $table->integer('attempts')->default(0);
        $table->dateTime('last_attempt');

        // Satu pasangan IP dan username cuma satu baris,
        // percobaan berikutnya menambah attempts-nya.
        $table->unique(['ip', 'username']);
        $table->index('last_attempt');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('login_attempts');
    }
};
