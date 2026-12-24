<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Merek;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Tes jalur kritis Bunda Jaya.
 *
 * Yang dijaga: login username, Kelola Pengguna khusus
 * Admin, penjualan mengurangi stok, kredit melahirkan
 * piutang, laporan khusus Owner, stok kurang ditolak.
 * Tes jalan di database sementara, data toko tidak disentuh.
 */
class JalurKritisTest extends TestCase
{
    use RefreshDatabase;

    private function buatUser(string $role): User
    {
        return User::create([
            'username' => strtolower($role) . 'tes',
            'name' => $role . ' Tes',
            'password' => Hash::make('password-tes'),
            'role' => $role,
            'is_active' => true,
        ]);
    }

    private function buatBarang(int $stok = 5): Barang
    {
        return Barang::create([
            'kode' => 'TES-001',
            'nama' => 'Kamera CCTV Tes',
            'kategori_id' => Kategori::create(['nama' => 'CCTV'])->id,
            'merek_id' => Merek::create(['nama' => 'Acer'])->id,
            'satuan' => 'Unit',
            'harga_beli' => 400000,
            'harga_jual' => 550000,
            'stok' => $stok,
            'stok_minimum' => 1,
        ]);
    }

    public function test_login_username_benar_dan_salah(): void
    {
        $this->buatUser('Admin');

        $this->postJson('/api/login', [
            'username' => 'admintes',
            'password' => 'password-tes',
        ])->assertOk()->assertJsonPath('user.role', 'Admin');

        $this->postJson('/api/login', [
            'username' => 'admintes',
            'password' => 'salah',
        ])->assertUnprocessable();
    }

    public function test_kelola_pengguna_khusus_admin(): void
    {
        $admin = $this->buatUser('Admin');
        $owner = $this->buatUser('Owner');
        $kasir = $this->buatUser('Kasir');

        $this->actingAs($admin, 'sanctum')
            ->getJson('/api/pengguna')
            ->assertOk();

        $this->actingAs($owner, 'sanctum')
            ->getJson('/api/pengguna')
            ->assertForbidden();

        $this->actingAs($kasir, 'sanctum')
            ->getJson('/api/pengguna')
            ->assertForbidden();
    }

    public function test_penjualan_tunai_mengurangi_stok(): void
    {
        $kasir = $this->buatUser('Kasir');
        $barang = $this->buatBarang(5);

        $this->actingAs($kasir, 'sanctum')
            ->postJson('/api/transaksi', [
                'items' => [['barang_id' => $barang->id, 'jumlah' => 2]],
                'metode_bayar' => 'Tunai',
                'jumlah_bayar' => 1200000,
            ])
            ->assertCreated()
            ->assertJsonPath('data.total', 1100000)
            ->assertJsonPath('data.kembalian', 100000);

        $this->assertSame(3, $barang->fresh()->stok);
    }

    public function test_penjualan_kredit_melahirkan_piutang(): void
    {
        $kasir = $this->buatUser('Kasir');
        $barang = $this->buatBarang(5);

        $this->actingAs($kasir, 'sanctum')
            ->postJson('/api/transaksi', [
                'items' => [['barang_id' => $barang->id, 'jumlah' => 1]],
                'metode_bayar' => 'Kredit',
                'pelanggan_nama' => 'Pelanggan Tes',
                'pelanggan_kontak' => '081200000000',
                'uang_muka' => 200000,
                'dp_metode_bayar' => 'Tunai',
            ])
            ->assertCreated();

        $this->assertDatabaseHas('piutang_pelanggan', [
            'pelanggan_nama' => 'Pelanggan Tes',
            'sisa_piutang' => 350000,
            'status' => 'Belum Lunas',
        ]);
        $this->assertSame(4, $barang->fresh()->stok);
    }

    public function test_stok_kurang_ditolak(): void
    {
        $kasir = $this->buatUser('Kasir');
        $barang = $this->buatBarang(1);

        $this->actingAs($kasir, 'sanctum')
            ->postJson('/api/transaksi', [
                'items' => [['barang_id' => $barang->id, 'jumlah' => 2]],
                'metode_bayar' => 'Tunai',
                'jumlah_bayar' => 2000000,
            ])
            ->assertUnprocessable();

        $this->assertSame(1, $barang->fresh()->stok);
        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_laporan_khusus_owner(): void
    {
        $owner = $this->buatUser('Owner');
        $admin = $this->buatUser('Admin');

        $this->actingAs($owner, 'sanctum')
            ->getJson('/api/laporan/kas-harian')
            ->assertOk();

        $this->actingAs($admin, 'sanctum')
            ->getJson('/api/laporan/kas-harian')
            ->assertForbidden();
    }
}