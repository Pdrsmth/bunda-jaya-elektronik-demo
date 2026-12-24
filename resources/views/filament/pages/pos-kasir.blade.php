<x-filament-panels::page>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:16px">
        <div>
            <input type="text" wire:model.live.debounce.300ms="cari" placeholder="Cari barang atau kode..."
                style="width:100%;padding:12px;border-radius:10px;border:1px solid #334155;background:#111827;color:#F8FAFC;margin-bottom:10px">

            <select wire:model.live="kategoriId"
    style="width:100%;padding:12px;border-radius:10px;border:1px solid #334155;background:#111827;color:#F8FAFC;margin-bottom:12px">
    <option value="">Semua Kategori</option>
    @foreach ($this->kategori as $kategori)
        <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
    @endforeach
</select>

            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:10px">
                @foreach ($this->barang as $barang)
                    <button wire:click="tambah({{ $barang->id }})" @disabled($barang->stok <= 0)
                        style="text-align:left;background:#111827;border:1px solid {{ isset($keranjang[$barang->id]) ? '#4F46E5' : '#1E293B' }};border-radius:12px;padding:12px;color:#F8FAFC;cursor:pointer;opacity:{{ $barang->stok <= 0 ? '0.5' : '1' }}">
                        <div style="font-weight:700;font-size:13px">{{ $barang->nama }}</div>
                        <div style="font-size:11px;color:{{ $barang->stok <= 0 ? '#EF4444' : ($barang->stok <= $barang->stok_minimum ? '#F59E0B' : '#94A3B8') }}">
                            {{ $barang->kode }} · {{ $barang->stok <= 0 ? 'Stok Habis' : 'Stok ' . $barang->stok }}
                        </div>
                        <div style="color:#10B981;font-weight:700;margin-top:8px">Rp{{ number_format((float) $barang->harga_jual, 0, ',', '.') }}</div>
                    </button>
                @endforeach
            </div>
        </div>

        <div id="keranjang" style="background:#111827;border:1px solid #1E293B;border-radius:12px;padding:16px;height:fit-content">
    <div style="font-weight:700;margin-bottom:12px">Keranjang</div>

            @forelse ($this->isiKeranjang as $isi)
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px">
                    <div>
                        <div style="font-size:13px;font-weight:700">{{ $isi['barang']->nama }}</div>
                        <div style="font-size:11px;color:#94A3B8">{{ $isi['jumlah'] }} x Rp{{ number_format((float) $isi['barang']->harga_jual, 0, ',', '.') }}</div>
                    </div>
                    <div style="display:flex;gap:4px;align-items:center">
                        <button wire:click="kurang({{ $isi['barang']->id }})" style="width:28px;height:28px;border-radius:8px;border:0;background:#1E293B;color:#fff;cursor:pointer">-</button>
                        <span style="min-width:20px;text-align:center">{{ $isi['jumlah'] }}</span>
                        <button wire:click="tambah({{ $isi['barang']->id }})" style="width:28px;height:28px;border-radius:8px;border:0;background:#4F46E5;color:#fff;cursor:pointer">+</button>
                    </div>
                    <b style="font-size:13px">Rp{{ number_format($isi['subtotal'], 0, ',', '.') }}</b>
                </div>
            @empty
                <div style="color:#94A3B8;font-size:13px;margin-bottom:12px">Klik barang untuk masuk keranjang.</div>
            @endforelse

            <div style="border-top:1px dashed #334155;margin:12px 0"></div>

            <div style="display:flex;gap:8px;margin-bottom:10px">
                <select wire:model.live="diskonTipe" style="padding:10px;border-radius:8px;background:#1E293B;color:#fff;border:0">
                    <option>Nominal</option>
                    <option>Persen</option>
                </select>
                <input type="number" min="0" wire:model.live="diskonNilai" placeholder="Diskon"
                    style="flex:1;padding:10px;border-radius:8px;background:#1E293B;color:#fff;border:0">
            </div>

            <div style="font-size:13px;line-height:2">
                Subtotal <span style="float:right">Rp{{ number_format($this->subtotal, 0, ',', '.') }}</span><br>
                Diskon <span style="float:right">Rp{{ number_format($this->diskonAmount, 0, ',', '.') }}</span><br>
                <b>Total</b> <span style="float:right;color:#10B981;font-size:20px"><b>Rp{{ number_format($this->total, 0, ',', '.') }}</b></span>
            </div>

            <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:6px;margin:12px 0">
                @foreach (['Tunai', 'Transfer', 'QRIS', 'Kredit'] as $metode)
                    <button wire:click="$set('metodeBayar', '{{ $metode }}')"
                        style="padding:10px;border-radius:8px;border:0;cursor:pointer;font-weight:700;background:{{ $metodeBayar === $metode ? '#059669' : '#1E293B' }};color:#fff">{{ $metode }}</button>
                @endforeach
            </div>

            @if ($metodeBayar === 'Kredit')
                <input type="text" wire:model="pelangganNama" placeholder="Nama pelanggan"
                    style="width:100%;padding:10px;border-radius:8px;background:#1E293B;color:#fff;border:0;margin-bottom:8px">
                <input type="text" wire:model="pelangganKontak" placeholder="Nomor HP pelanggan"
                    style="width:100%;padding:10px;border-radius:8px;background:#1E293B;color:#fff;border:0;margin-bottom:8px">
                <input type="number" min="0" wire:model.live="uangMuka" placeholder="Uang muka"
                    style="width:100%;padding:10px;border-radius:8px;background:#1E293B;color:#fff;border:0;margin-bottom:8px">
                <select wire:model="dpMetode" style="width:100%;padding:10px;border-radius:8px;background:#1E293B;color:#fff;border:0;margin-bottom:8px">
                    <option>Tunai</option>
                    <option>Transfer</option>
                    <option>QRIS</option>
                </select>
            @else
                <input type="number" min="0" wire:model.live="jumlahBayar" placeholder="Jumlah bayar"
                    style="width:100%;padding:12px;border-radius:8px;background:#1E293B;color:#fff;border:0;margin-bottom:8px">
                <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:6px;margin-bottom:10px">
                    <button wire:click="nominalCepat(50000)" style="padding:10px;border-radius:8px;border:0;background:#1E293B;color:#fff;cursor:pointer">50rb</button>
                    <button wire:click="nominalCepat(100000)" style="padding:10px;border-radius:8px;border:0;background:#1E293B;color:#fff;cursor:pointer">100rb</button>
                    <button wire:click="uangPas" style="padding:10px;border-radius:8px;border:0;background:#4F46E5;color:#fff;cursor:pointer;font-weight:700">Uang Pas</button>
                </div>
                <div style="font-size:13px;margin-bottom:12px">Kembalian <span style="float:right;color:#10B981"><b>Rp{{ number_format($this->kembalian, 0, ',', '.') }}</b></span></div>
            @endif

            <button wire:click="checkout" wire:loading.attr="disabled"
                style="width:100%;background:#4F46E5;color:#fff;border:0;border-radius:10px;padding:16px;font-weight:700;cursor:pointer">
                Bayar dan Cetak Struk
            </button>
        </div>
    </div>

{{-- Tombol total melayang khusus HP: kasir tidak perlu
     scroll jauh ke keranjang di bawah grid barang. --}}
@if (count($keranjang) > 0)
    <button type="button"
        onclick="document.getElementById('keranjang').scrollIntoView({ behavior: 'smooth', block: 'start' })"
        class="pos-total-melayang"
style="position:fixed;left:16px;right:16px;bottom:76px;z-index:60;background:#4F46E5;color:#fff;border:0;border-radius:12px;padding:16px;font-weight:700;cursor:pointer;box-shadow:0 8px 24px rgba(0,0,0,.45)">        {{ array_sum($keranjang) }} barang · Rp{{ number_format($this->total, 0, ',', '.') }} · Lihat Keranjang
    </button>
@endif

<style>
    /* Di desktop keranjang sudah kelihatan di samping,
       tombol melayang disembunyikan. */
    @media (min-width: 1024px) {
        .pos-total-melayang { display: none; }
    }
</style>

</x-filament-panels::page>