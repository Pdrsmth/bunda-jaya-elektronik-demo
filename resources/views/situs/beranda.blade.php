@extends('situs.layout')

@section('judul', 'Bunda Jaya Elektronik')

@section('isi')
<div class="hero">
    <div class="wrap hero-grid">
        <div class="hero-copy">
            <div class="kicker">TOKO ELEKTRONIK KELUARGA</div>
            <h1>Elektronik rumah, harga jelas, dibantu sampai beres.</h1>
            <p class="muted">Cek harga barang langsung dari data toko, pilih paket CCTV, lalu hubungi kami untuk stok dan pemasangan.</p>
            <p>
                <a class="btn" href="{{ route('situs.daftar-harga') }}">Lihat Daftar Harga</a>
                <a class="btn-soft" href="{{ route('situs.paket-cctv') }}">Paket CCTV</a>
            </p>
            <div class="hero-stats">
                <div class="card"><b>{{ $totalBarang }} barang</b><p class="muted">Harga dari sistem toko.</p></div>
                <div class="card"><b>Free pemasangan</b><p class="muted">Untuk paket CCTV.</p></div>
                <div class="card"><b>Bergaransi</b><p class="muted">Sesuai paket pilihan.</p></div>
            </div>
        </div>
        <div class="hero-visual" aria-hidden="true">
            <img class="hero-foto hero-foto-utama" src="{{ asset('storage/barang/TVP-005.jpg') }}" alt="">
            <img class="hero-foto hero-foto-kecil" src="{{ asset('storage/barang/MGC-003.jpg') }}" alt="">
            <div class="hero-badge"><span>PAKET CCTV 4 CHANNEL</span><b>Rp4.500.000</b></div>
        </div>
    </div>
</div>

<div class="marquee" aria-hidden="true">
    <div class="marquee-track">
        <span>KULKAS</span><span>MESIN CUCI</span><span>PAKET CCTV</span><span>MAGIC COM</span><span>KIPAS ANGIN</span><span>KOMPOR</span><span>TV</span><span>BLENDER</span>
        <span>KULKAS</span><span>MESIN CUCI</span><span>PAKET CCTV</span><span>MAGIC COM</span><span>KIPAS ANGIN</span><span>KOMPOR</span><span>TV</span><span>BLENDER</span>
    </div>
</div>

@foreach ($rakKategori as $kategori)
<section class="{{ $loop->first ? 'rak-pertama' : '' }}" style="padding:24px 0 0">
    <div class="wrap">
        <h2>{{ $kategori->nama }}</h2>
        <div class="rak-wrap">
            <button class="panah panah-kiri" type="button" aria-label="Geser kiri">‹</button>
            <div class="rak">
                @foreach ($kategori->barang as $item)
                    @php
                        $statusStok = $item->stok <= 0 ? 'Habis' : ($item->stok <= $item->stok_minimum ? 'Menipis' : 'Tersedia');
                        $statusKelas = $item->stok <= 0 ? 'habis' : ($item->stok <= $item->stok_minimum ? 'menipis' : '');
                    @endphp
                    <article class="card" data-barang tabindex="0"
                        data-nama="{{ $item->nama }}"
                        data-meta="{{ $kategori->nama }} · {{ $item->merek->nama }}"
                        data-harga="Rp{{ number_format($item->harga_jual, 0, ',', '.') }}"
                        data-status="{{ $statusStok }}"
                        data-status-kelas="{{ $statusKelas }}"
                        data-foto="{{ $item->foto ? asset('storage/' . $item->foto) : '' }}">
                        @if ($item->foto)
                            <img class="foto" src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama }}" loading="lazy">
                        @else
                            <div class="placeholder">Bunda Jaya</div>
                        @endif
                        <h3>{{ $item->nama }}</h3>
                        <p class="muted">{{ $item->merek->nama }}</p>
                        <div class="harga">Rp{{ number_format($item->harga_jual, 0, ',', '.') }}</div>
                        <div class="card-popup">
                            @if ($item->foto)
                                <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama }}" loading="lazy">
                            @endif
                            <div class="card-popup-isi">
                                <span class="status {{ $statusKelas }}">{{ $statusStok }}</span>
                                <h3>{{ $item->nama }}</h3>
                                <p class="muted">{{ $kategori->nama }} · {{ $item->merek->nama }}</p>
                                <div class="harga">Rp{{ number_format($item->harga_jual, 0, ',', '.') }}</div>
                                <div class="popup-aksi">
                                    <span class="btn">Lihat Detail</span>
                                    <span class="btn-soft">Hubungi Toko</span>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
            <button class="panah panah-kanan" type="button" aria-label="Geser kanan">›</button>
        </div>
    </div>
</section>
@endforeach

<section>
    <div class="wrap">
        <h2>Paket CCTV Unggulan</h2>
        <p class="muted">Sudah termasuk DVR, kamera 2MP, HDD 500 GB, kabel, pemasangan, dan garansi.</p>
        <div class="rak-wrap">
            <button class="panah panah-kiri" type="button" aria-label="Geser kiri">‹</button>
            <div class="rak">
                <div class="card"><b>2 Channel</b><div class="harga">Rp2.750.000</div><p class="muted">Kabel 50 m, free pemasangan.</p></div>
                <div class="card" style="border:2px solid #4f46e5"><b>4 Channel</b><div class="harga">Rp4.500.000</div><p class="muted">Kabel 50 m, free pemasangan.</p></div>
                <div class="card"><b>8 Channel</b><div class="harga">Rp7.500.000</div><p class="muted">Kabel 100 m, free pemasangan.</p></div>
            </div>
            <button class="panah panah-kanan" type="button" aria-label="Geser kanan">›</button>
        </div>
    </div>
</section>
@endsection