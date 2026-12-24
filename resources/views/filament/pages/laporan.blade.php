<x-filament-panels::page>
    {{-- Pilihan tanggal laporan, angka di bawah ikut berubah. --}}
    <div class="flex items-center gap-3">
        <label for="tanggal" class="text-sm font-medium">Tanggal</label>
        <input
            id="tanggal"
            type="date"
            wire:model.live="tanggal"
            class="rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-800"
        />
        <span class="text-sm text-gray-500">{{ $tanggalTampil }}</span>
    </div>

    {{-- Penjualan harian per metode bayar. --}}
    <x-filament::section>
        <x-slot name="heading">Penjualan Harian</x-slot>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:1rem">
            @foreach (['Tunai', 'Transfer', 'QRIS', 'Kredit'] as $metode)
                <div>
                    <div class="text-sm text-gray-500">{{ $metode }}</div>
                    <div class="text-lg font-semibold">
                        {{ $this->rupiah((float) ($perMetode[$metode]->total ?? 0)) }}
                    </div>
                    <div class="text-xs text-gray-500">{{ $perMetode[$metode]->jumlah ?? 0 }} transaksi</div>
                </div>
            @endforeach
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:1rem;margin-top:1rem;border-top:1px solid #e5e7eb;padding-top:1rem">
            <div>
                <div class="text-sm text-gray-500">Total Transaksi</div>
                <div class="text-lg font-semibold">{{ $jumlahTransaksi }}</div>
            </div>
            <div>
                <div class="text-sm text-gray-500">Pendapatan</div>
                <div class="text-lg font-semibold">{{ $this->rupiah($pendapatan) }}</div>
            </div>
            <div>
                <div class="text-sm text-gray-500">HPP</div>
                <div class="text-lg font-semibold">{{ $this->rupiah($hpp) }}</div>
            </div>
            <div>
                <div class="text-sm text-gray-500">Laba Kotor</div>
                <div class="text-lg font-semibold">{{ $this->rupiah($laba) }}</div>
            </div>
        </div>
    </x-filament::section>

    {{-- Barang terlaris 30 hari sampai tanggal pilihan. --}}
    <x-filament::section>
        <x-slot name="heading">Barang Terlaris 30 Hari</x-slot>

        @if ($terlaris->isEmpty())
            <p class="text-sm text-gray-500">Belum ada penjualan pada periode ini.</p>
        @else
            <table style="width:100%;font-size:0.875rem;border-collapse:collapse;table-layout:fixed">
                <thead>
                    <tr style="border-bottom:1px solid #e5e7eb;text-align:left;color:#6b7280">
                        <th style="padding:0.5rem 0">Barang</th>
                        <th style="padding:0.5rem 0;text-align:right">Terjual</th>
                        <th style="padding:0.5rem 0;text-align:right">Pendapatan</th>
                        <th style="padding:0.5rem 0;text-align:right">Laba</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($terlaris as $barang)
                        <tr class="border-b last:border-0">
                            <td style="padding:0.5rem 0">{{ $barang->nama }}</td>
                            <td style="padding:0.5rem 0;text-align:right">{{ $barang->jumlah }}</td>
                            <td style="padding:0.5rem 0;text-align:right">{{ $this->rupiah((float) $barang->pendapatan) }}</td>
                            <td style="padding:0.5rem 0;text-align:right">{{ $this->rupiah((float) $barang->laba) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </x-filament::section>

    {{-- Stok yang sudah menyentuh batas minimum. --}}
    <x-filament::section>
        <x-slot name="heading">Stok Menipis</x-slot>

        @if ($stokMenipis->isEmpty())
            <p class="text-sm text-gray-500">Semua stok aman.</p>
        @else
            <table style="width:100%;font-size:0.875rem;border-collapse:collapse;table-layout:fixed">
                <thead>
                    <tr style="border-bottom:1px solid #e5e7eb;text-align:left;color:#6b7280">
                        <th style="padding:0.5rem 0">Barang</th>
                        <th style="padding:0.5rem 0;text-align:right">Stok</th>
                        <th style="padding:0.5rem 0;text-align:right">Minimum</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($stokMenipis as $barang)
                        <tr class="border-b last:border-0">
                            <td style="padding:0.5rem 0">{{ $barang->nama }}</td>
                            <td style="padding:0.5rem 0;text-align:right">{{ $barang->stok }}</td>
                            <td style="padding:0.5rem 0;text-align:right">{{ $barang->stok_minimum }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </x-filament::section>

    {{-- Kas harian, hanya arus uang tunai. --}}
    <x-filament::section>
        <x-slot name="heading">Kas Harian Tunai</x-slot>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:1rem">
            <div>
                <div class="text-sm text-gray-500">Masuk dari Penjualan</div>
                <div class="text-lg font-semibold">{{ $this->rupiah($kasMasukPenjualan) }}</div>
            </div>
            <div>
                <div class="text-sm text-gray-500">Masuk dari Piutang</div>
                <div class="text-lg font-semibold">{{ $this->rupiah($kasMasukPiutang) }}</div>
            </div>
            <div>
                <div class="text-sm text-gray-500">Total Masuk</div>
                <div class="text-lg font-semibold text-green-600">{{ $this->rupiah($kasMasuk) }}</div>
            </div>
            <div>
                <div class="text-sm text-gray-500">Keluar untuk Pembelian</div>
                <div class="text-lg font-semibold">{{ $this->rupiah($kasKeluarPembelian) }}</div>
            </div>
            <div>
                <div class="text-sm text-gray-500">Keluar untuk Hutang</div>
                <div class="text-lg font-semibold">{{ $this->rupiah($kasKeluarHutang) }}</div>
            </div>
            <div>
                <div class="text-sm text-gray-500">Selisih Kas</div>
                <div class="text-lg font-semibold">{{ $this->rupiah($kasMasuk - $kasKeluar) }}</div>
            </div>
        </div>
    </x-filament::section>
</x-filament-panels::page>