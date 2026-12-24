<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Penjaga kolom tabel pembayaran.
 *
 * Dulu migration awal pembayaran jalan sebelum isinya
 * ditempel, tabel lahir kosong, migration ini yang
 * menambah kolomnya. File awal sekarang sudah lengkap,
 * jadi migration ini hanya menambah kolom yang belum
 * ada supaya instalasi dari nol tidak dobel.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('pembayaran_hutang', 'hutang_id')) {
            Schema::table('pembayaran_hutang', function (Blueprint $table) {
                $table->foreignId('hutang_id')
                    ->constrained('hutang_supplier')
                    ->restrictOnDelete()
                    ->cascadeOnUpdate();
            });
        }

        if (! Schema::hasColumn('pembayaran_hutang', 'tanggal_bayar')) {
            Schema::table('pembayaran_hutang', function (Blueprint $table) {
                $table->date('tanggal_bayar');
                $table->decimal('jumlah_bayar', 15, 2);
                $table->string('metode_bayar', 20);
                $table->foreignId('user_id')
                    ->constrained('users')
                    ->restrictOnDelete()
                    ->cascadeOnUpdate();
                $table->index('tanggal_bayar');
            });
        }

        if (! Schema::hasColumn('pembayaran_piutang', 'piutang_id')) {
            Schema::table('pembayaran_piutang', function (Blueprint $table) {
                $table->foreignId('piutang_id')
                    ->constrained('piutang_pelanggan')
                    ->restrictOnDelete()
                    ->cascadeOnUpdate();
            });
        }

        if (! Schema::hasColumn('pembayaran_piutang', 'tanggal_bayar')) {
            Schema::table('pembayaran_piutang', function (Blueprint $table) {
                $table->date('tanggal_bayar');
                $table->decimal('jumlah_bayar', 15, 2);
                $table->string('metode_bayar', 20);
                $table->foreignId('user_id')
                    ->constrained('users')
                    ->restrictOnDelete()
                    ->cascadeOnUpdate();
                $table->index('tanggal_bayar');
            });
        }
    }

    public function down(): void
    {
        // Kolom pembayaran milik migration awal, rollback
        // migration ini tidak menghapus apa pun.
    }
};