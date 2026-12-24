@extends('situs.layout')

@section('judul', 'Daftar Harga - Bunda Jaya Elektronik')

@section('isi')
<section>
    <div class="wrap">
        <div class="kicker">BUNDA JAYA ELEKTRONIK</div>
        <h1>Daftar Harga</h1>
        <p class="muted">Cari barang dan lihat harga jual terbaru dari data toko.</p>

        <form method="GET" action="{{ route('situs.daftar-harga') }}" style="display:grid;grid-template-columns:1fr 220px auto;gap:10px;margin:24px 0">
            <input name="cari" value="{{ request('cari') }}" placeholder="Cari nama barang...">
            <select name="kategori">
                <option value="">Semua kategori</option>
                @foreach ($kategori as $item)
                    <option value="{{ $item->id }}" @selected(request('kategori') == $item->id)>{{ $item->nama }}</option>
                @endforeach
            </select>
            <button class="btn" type="submit">Cari</button>
        </form>

        <div class="grid">
            @forelse ($barang as $item)
                <article class="card">
                    @if ($item->foto)
                        <img class="foto" src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama }}" loading="lazy">
                    @else
                        <div class="placeholder">Bunda Jaya</div>
                    @endif

                    <p class="kicker" style="margin-top:16px">{{ $item->kategori->nama }} · {{ $item->merek->nama }}</p>
                    <h3>{{ $item->nama }}</h3>
                    <div class="harga">Rp{{ number_format($item->harga_jual, 0, ',', '.') }}</div>

                    @if ($item->stok <= 0)
                        <span style="color:#ef4444;font-weight:800">Stok habis</span>
                    @elseif ($item->stok <= $item->stok_minimum)
                        <span style="color:#f59e0b;font-weight:800">Stok menipis</span>
                    @else
                        <span style="color:#10b981;font-weight:800">Stok tersedia</span>
                    @endif
                </article>
            @empty
                <div class="card">Barang tidak ditemukan.</div>
            @endforelse
        </div>

        <div style="margin-top:28px">{{ $barang->links() }}</div>
    </div>
</section>
@endsection