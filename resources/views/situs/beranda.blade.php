@extends('situs.layout')

@section('judul', 'Bunda Jaya Elektronik')

@section('isi')
<div class="hero">
    <div class="wrap">
        <div class="kicker">TOKO ELEKTRONIK KELUARGA</div>
        <h1>Elektronik rumah, harga jelas, dibantu sampai beres.</h1>
        <p class="muted">Cek harga barang langsung dari data toko, pilih paket CCTV, lalu hubungi kami untuk stok dan pemasangan.</p>
        <p>
            <a class="btn" href="{{ route('situs.daftar-harga') }}">Lihat Daftar Harga</a>
            <a class="btn-soft" href="{{ route('situs.paket-cctv') }}">Paket CCTV</a>
        </p>
        <div class="grid">
            <div class="card"><b>{{ $totalBarang }} barang</b><p class="muted">Harga dari sistem toko.</p></div>
            <div class="card"><b>Free pemasangan</b><p class="muted">Untuk paket CCTV.</p></div>
            <div class="card"><b>Bergaransi</b><p class="muted">Sesuai paket pilihan.</p></div>
        </div>
    </div>
</div>

@foreach ($rakKategori as $kategori)
<section style="padding:24px 0 0">
    <div class="wrap">
        <h2>{{ $kategori->nama }}</h2>
        <div class="rak-wrap">
            <button class="panah panah-kiri" type="button" aria-label="Geser kiri">‹</button>
            <div class="rak">
                @foreach ($kategori->barang as $item)
                    <article class="card">
                        @if ($item->foto)
                            <img class="foto" src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama }}" loading="lazy">
                        @else
                            <div class="placeholder">Bunda Jaya</div>
                        @endif
                        <h3>{{ $item->nama }}</h3>
                        <p class="muted">{{ $item->merek->nama }}</p>
                        <div class="harga">Rp{{ number_format($item->harga_jual, 0, ',', '.') }}</div>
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