<?php

namespace Database\Seeders;

use App\Models\Barang;
use Illuminate\Database\Seeder;

/**
 * Pasang foto barang web resmi berdasarkan kode barang.
 *
 * Seeder ini hanya mengubah kolom foto. Harga, stok, dan data
 * lain tidak disentuh. Aman dijalankan ulang karena barang
 * yang sama hanya ditulis ulang dengan path foto yang sama.
 * Kode yang tidak ada di database dilewati.
 *
 * File foto harus sudah ada di storage/app/public/barang/.
 * Jalankan: php artisan db:seed --class=FotoBarangSeeder
 */
class FotoBarangSeeder extends Seeder
{
    public function run(): void
    {
        $foto = [
            'AUD-001' => 'barang/AUD-001.jpg',
            'AUD-002' => 'barang/AUD-002.jpg',
            'AUD-003' => 'barang/AUD-003.jpg',
            'BLN-001' => 'barang/BLN-001.jpg',
            'BLN-002' => 'barang/BLN-002.jpg',
            'BLN-003' => 'barang/BLN-003.jpg',
            'BLN-004' => 'barang/BLN-004.jpg',
            'BLN-005' => 'barang/BLN-005.jpg',
            'KLB-001' => 'barang/KLB-001.jpg',
            'KLB-002' => 'barang/KLB-002.jpg',
            'KLB-003' => 'barang/KLB-003.jpg',
            'KLB-004' => 'barang/KLB-004.jpg',
            'KLB-005' => 'barang/KLB-005.jpg',
            'KLB-006' => 'barang/KLB-006.jpg',
            'KLB-007' => 'barang/KLB-007.jpg',
            'KLB-008' => 'barang/KLB-008.jpg',
            'KIP-001' => 'barang/KIP-001.jpg',
            'KIP-002' => 'barang/KIP-002.jpg',
            'KIP-003' => 'barang/KIP-003.jpg',
            'KIP-004' => 'barang/KIP-004.jpg',
            'KIP-005' => 'barang/KIP-005.jpg',
            'KIP-006' => 'barang/KIP-006.jpg',
            'KIP-007' => 'barang/KIP-007.jpg',
            'KIP-008' => 'barang/KIP-008.jpg',
            'KIP-009' => 'barang/KIP-009.jpg',
            'KIP-010' => 'barang/KIP-010.jpg',
            'KIP-011' => 'barang/KIP-011.jpg',
            'KMP-001' => 'barang/KMP-001.jpg',
            'KMP-002' => 'barang/KMP-002.jpg',
            'KMP-003' => 'barang/KMP-003.jpg',
            'KMP-004' => 'barang/KMP-004.jpg',
            'KMP-005' => 'barang/KMP-005.jpg',
            'KMP-006' => 'barang/KMP-006.jpg',
            'KMP-007' => 'barang/KMP-007.jpg',
            'KLK-001' => 'barang/KLK-001.jpg',
            'KLK-002' => 'barang/KLK-002.jpg',
            'KLK-003' => 'barang/KLK-003.jpg',
            'KLK-004' => 'barang/KLK-004.jpg',
            'KLK-005' => 'barang/KLK-005.jpg',
            'KLK-006' => 'barang/KLK-006.jpg',
            'KLK-007' => 'barang/KLK-007.jpg',
            'KLK-008' => 'barang/KLK-008.jpg',
            'KLK-009' => 'barang/KLK-009.jpg',
            'KLK-010' => 'barang/KLK-010.jpg',
            'KLK-011' => 'barang/KLK-011.jpg',
            'KLK-012' => 'barang/KLK-012.jpg',
            'KLK-013' => 'barang/KLK-013.jpg',
            'KLK-014' => 'barang/KLK-014.jpg',
            'LLN-001' => 'barang/LLN-001.jpg',
            'MGC-001' => 'barang/MGC-001.jpg',
            'MGC-002' => 'barang/MGC-002.jpg',
            'MGC-003' => 'barang/MGC-003.jpg',
            'MGC-004' => 'barang/MGC-004.jpg',
            'MGC-005' => 'barang/MGC-005.jpg',
            'MCU-001' => 'barang/MCU-001.jpg',
            'MCU-002' => 'barang/MCU-002.jpg',
            'MCU-003' => 'barang/MCU-003.jpg',
            'MCU-004' => 'barang/MCU-004.jpg',
            'MCU-005' => 'barang/MCU-005.jpg',
            'MCU-006' => 'barang/MCU-006.jpg',
            'MCU-007' => 'barang/MCU-007.jpg',
            'MCU-008' => 'barang/MCU-008.jpg',
            'REG-001' => 'barang/REG-001.jpg',
            'REG-002' => 'barang/REG-002.jpg',
            'REG-003' => 'barang/REG-003.jpg',
            'REG-004' => 'barang/REG-004.jpg',
            'REG-005' => 'barang/REG-005.jpg',
            'REG-006' => 'barang/REG-006.jpg',
            'REG-007' => 'barang/REG-007.jpg',
            'REG-008' => 'barang/REG-008.jpg',
            'REG-009' => 'barang/REG-009.jpg',
            'REG-010' => 'barang/REG-010.jpg',
            'STK-001' => 'barang/STK-001.jpg',
            'STK-002' => 'barang/STK-002.jpg',
            'STK-003' => 'barang/STK-003.jpg',
            'TVP-001' => 'barang/TVP-001.jpg',
            'TVP-002' => 'barang/TVP-002.jpg',
            'TVP-003' => 'barang/TVP-003.jpg',
            'TVP-004' => 'barang/TVP-004.jpg',
            'TVP-005' => 'barang/TVP-005.jpg',
        ];

        foreach ($foto as $kode => $path) {
            // where kode membuat seeder tidak membuat barang baru
            // dan tidak mengubah barang selain kolom foto.
            Barang::where('kode', $kode)->update(['foto' => $path]);
        }
    }
}
