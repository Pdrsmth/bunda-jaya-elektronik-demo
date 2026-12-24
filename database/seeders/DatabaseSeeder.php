<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * DatabaseSeeder
 *
 * Tugasnya: mengisi data awal yang wajib ada sebelum
 * sistem dipakai, yaitu kategori, merek, supplier contoh,
 * dan akun owner serta admin.
 *
 * Seeder ini aman dijalankan berkali-kali. Semua insert
 * memakai updateOrInsert, jadi data yang sudah ada
 * diperbarui, bukan didobelkan.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Kategori bawaan toko elektronik.
        $kategori = [
            ['nama' => 'Handphone', 'deskripsi' => 'Smartphone dan HP'],
            ['nama' => 'Laptop', 'deskripsi' => 'Laptop dan Notebook'],
            ['nama' => 'TV', 'deskripsi' => 'Televisi semua ukuran'],
            ['nama' => 'AC', 'deskripsi' => 'Air Conditioner'],
            ['nama' => 'Aksesoris', 'deskripsi' => 'Aksesoris elektronik (charger, case, dll)'],
            ['nama' => 'Spare Part', 'deskripsi' => 'Komponen dan spare part'],
        ];
        foreach ($kategori as $item) {
            DB::table('kategori')->updateOrInsert(
                ['nama' => $item['nama']],
                $item + ['updated_at' => now(), 'created_at' => now()]
            );
        }

        // Merek bawaan.
        $merek = ['Apple', 'Samsung', 'Xiaomi', 'Oppo', 'Vivo', 'LG',
            'Sony', 'Polytron', 'Panasonic', 'Sharp', 'Asus',
            'Lenovo', 'HP', 'Dell', 'Acer'];
        foreach ($merek as $nama) {
            DB::table('merek')->updateOrInsert(
                ['nama' => $nama],
                ['nama' => $nama, 'updated_at' => now(), 'created_at' => now()]
            );
        }

        // Supplier contoh, nanti diganti data asli toko.
        $supplier = [
            ['nama' => 'PT Sharp Electronics Indonesia', 'kontak' => '021-54390000', 'alamat' => 'Jl. Swadaya IV No.1, Jakarta'],
            ['nama' => 'PT LG Electronics Indonesia', 'kontak' => '021-57941111', 'alamat' => 'Wisma GKBI Lt.25, Jakarta'],
            ['nama' => 'PT Panasonic Gobel Indonesia', 'kontak' => '021-29601688', 'alamat' => 'Jl. Dewi Sartika, Jakarta'],
            ['nama' => 'PT Polytron Indonesia', 'kontak' => '0291-4265000', 'alamat' => 'Kudus, Jawa Tengah'],
            ['nama' => 'CV Jaya Makmur Elektronik', 'kontak' => '0821-3344-5566', 'alamat' => 'Pasar Glodok, Jakarta'],
        ];
        foreach ($supplier as $item) {
            DB::table('supplier')->updateOrInsert(
                ['nama' => $item['nama']],
                $item + ['updated_at' => now(), 'created_at' => now()]
            );
        }
        // Akun awal owner dan admin.
// Password dibaca dari .env, tidak pernah ditulis di kode.
// Kalau .env kosong, bagian ini dilewati dengan peringatan,
// supaya tidak ada akun berpassword tebakan.
$passwordAwal = env('SEED_USER_PASSWORD');
if (! $passwordAwal) {
    $this->command->warn('SEED_USER_PASSWORD kosong, akun awal dilewati.');
} else {
    $akun = [
        ['username' => 'owner', 'name' => 'Owner Toko', 'role' => 'Owner'],
        ['username' => 'admin', 'name' => 'Admin Toko', 'role' => 'Admin'],
    ];
    foreach ($akun as $item) {
        DB::table('users')->updateOrInsert(
            ['username' => $item['username']],
            $item + [
                // Hash::make mengenkripsi password satu arah.
                // Database tidak pernah menyimpan password asli.
                'password' => Hash::make($passwordAwal),
                'is_active' => true,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }
}
    }
}