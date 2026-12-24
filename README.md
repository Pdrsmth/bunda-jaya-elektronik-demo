# Bunda Jaya Elektronik

Sistem toko Bunda Jaya Elektronik berbasis Laravel dan Filament.
Dibangun untuk mengelola barang, pembelian, penjualan POS,
hutang supplier, piutang pelanggan, dan laporan toko.

Status saat ini: berjalan lokal, belum dipakai toko dan
belum deploy production.

## Tampilan

### Dashboard

![Dashboard Bunda Jaya Elektronik](docs/screenshots/dashboard.png)

### Barang

![Tabel barang](docs/screenshots/barang.png)

### POS Kasir Mobile

![POS Kasir di layar mobile](docs/screenshots/pos-mobile.png)

### Hutang dan Piutang Mobile

| Hutang Supplier | Piutang Pelanggan |
| --- | --- |
| ![Hutang supplier mobile](docs/screenshots/hutang-mobile.png) | ![Piutang pelanggan mobile](docs/screenshots/piutang-mobile.png) |

## Fitur

- Login username dengan rate limit percobaan gagal
- Role Owner, Admin, dan Kasir
- Kelola Pengguna khusus Admin
- Laporan khusus Owner
- Data master kategori, merek, supplier, dan barang
- Pembelian barang dengan status Lunas atau Hutang
- POS Kasir grid dengan pencarian, filter kategori,
  diskon, nominal cepat, dan Uang Pas
- Metode bayar Tunai, Transfer, QRIS, dan Kredit
- Hutang supplier dan piutang pelanggan dengan cicilan
- Dashboard ringkasan toko, grafik omzet 7 hari,
  stok rendah, dan transaksi terakhir
- Laporan penjualan harian, barang terlaris,
  stok menipis, dan kas harian
- Struk cetak lebar 72mm
- API Sanctum untuk integrasi katalog
- Tampilan mobile dengan tabel bertumpuk dan
  tombol total melayang di POS

## Teknologi

- PHP 8.3
- Laravel 13
- Filament 5
- Livewire
- MySQL
- Laravel Sanctum
- Debugbar khusus development

## Menjalankan Lokal

Syarat: PHP 8.3, Composer, MySQL, dan Laragon atau
server lokal sejenis.

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Atur koneksi database di `.env`, lalu:

```bash
php artisan migrate --seed
php artisan serve
```

Panel admin dibuka di `/admin`.
POS Kasir dibuka di `/admin/pos-kasir`.

Akun awal dibuat dari seeder. Password awal dibaca dari
`SEED_USER_PASSWORD` di `.env` lokal dan tidak boleh
dimasukkan ke repository.

## Tes

```bash
php artisan test
```

Tes jalur kritis mencakup login, aturan role,
penjualan tunai, penjualan kredit, stok kurang,
dan laporan khusus Owner.

## Catatan Keamanan

- File `.env` tidak masuk repository.
- Debug dan Debugbar hanya untuk development.
- Backup database tidak disimpan di GitHub.
- Sebelum production, ganti `APP_KEY`, hapus
  `SEED_USER_PASSWORD`, matikan debug, pasang SSL,
  dan tes restore backup.
- Jangan aktifkan upload atau import ODS sebelum
  advisory OpenSpout ditinjau ulang.
