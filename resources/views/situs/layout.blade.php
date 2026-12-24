<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Bunda Jaya Elektronik')</title>
    <meta name="description" content="Web resmi Bunda Jaya Elektronik. Daftar harga barang, paket CCTV, dan kontak toko.">
    <style>
        *{box-sizing:border-box}body{margin:0;font-family:system-ui,sans-serif;background:#000;color:#fff}
a{color:inherit;text-decoration:none}.wrap{max-width:1280px;margin:auto;padding:0 24px}
header{position:sticky;top:0;background:rgba(0,0,0,.92);backdrop-filter:blur(12px);z-index:10}
.nav{display:flex;justify-content:space-between;align-items:center;gap:16px;padding:16px 0;flex-wrap:wrap}
.logo{font-weight:950;font-size:26px;letter-spacing:-.04em}.logo span{color:#6366f1}
.menu{display:flex;gap:20px;align-items:center;flex-wrap:wrap;color:#d4d4d8;font-size:14px}
.btn{display:inline-block;background:#4f46e5;color:#fff;padding:13px 20px;border-radius:4px;font-weight:900;border:0;cursor:pointer}
.btn-soft{display:inline-block;background:rgba(128,128,128,.35);padding:13px 20px;border-radius:4px;font-weight:800}
.hero{padding:72px 0 48px;background:radial-gradient(circle at 88% 0,#312e81 0,#000 55%)}
.kicker{color:#a5b4fc;font-size:12px;font-weight:900;letter-spacing:.14em}
h1{font-size:clamp(38px,6vw,64px);line-height:1.02;letter-spacing:-.04em;margin:12px 0;max-width:780px}
h2{font-size:26px;margin:0 0 12px}.muted{color:#a3a3a3;line-height:1.65}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:16px}
.card{background:#141414;border:1px solid #262626;border-radius:6px;padding:20px;transition:transform .25s ease,border-color .25s ease}
.card:hover{transform:scale(1.03);border-color:#4f46e5}
.harga{font-size:26px;font-weight:950;margin:12px 0}
section{padding:42px 0}footer{border-top:1px solid #262626;padding:28px 0;color:#a3a3a3}
input,select{width:100%;background:#141414;border:1px solid #404040;color:#fff;border-radius:4px;padding:13px 14px}
.foto{width:100%;aspect-ratio:16/10;object-fit:cover;border-radius:4px;background:#111827}
.placeholder{width:100%;aspect-ratio:16/10;border-radius:4px;background:linear-gradient(145deg,#111827,#312e81);display:grid;place-items:center;color:#a5b4fc;font-weight:900}
.rak{display:flex;gap:12px;overflow-x:auto;padding:6px 2px 18px;scroll-snap-type:x mandatory}
.rak .card{min-width:230px;scroll-snap-align:start}
.rak{scrollbar-width:none}
.rak::-webkit-scrollbar{display:none}
.rak-wrap{position:relative}
.panah{position:absolute;top:50%;transform:translateY(-50%) scale(.92);z-index:2;width:48px;height:88px;border:0;border-radius:6px;background:rgba(0,0,0,.55);backdrop-filter:blur(6px);color:#fff;font-size:34px;cursor:pointer;opacity:0;transition:opacity .25s ease,transform .25s ease,background .25s ease}
.rak-wrap:hover .panah{opacity:1;transform:translateY(-50%) scale(1)}
.panah:hover{background:rgba(79,70,229,.85);transform:translateY(-50%) scale(1.08)}
.panah:active{transform:translateY(-50%) scale(.94)}
.panah-kiri{left:6px}.panah-kanan{right:6px}
.rak-wrap:hover .panah{opacity:1}
.panah-kiri{left:4px}.panah-kanan{right:4px}
@media(max-width:640px){.menu{gap:12px}.hero{padding-top:44px}.rak .card{min-width:190px}}
@media(prefers-reduced-motion:reduce){.card{transition:none}.card:hover{transform:none}}
    </style>
</head>
<body>
<header>
    <div class="wrap nav">
        <a class="logo" href="{{ route('situs.beranda') }}">Bunda Jaya <span>Elektronik</span></a>
        <nav class="menu">
            <a href="{{ route('situs.beranda') }}">Beranda</a>
            <a href="{{ route('situs.daftar-harga') }}">Daftar Harga</a>
            <a href="{{ route('situs.paket-cctv') }}">Paket CCTV</a>
            <a href="{{ route('situs.kontak') }}">Kontak</a>
            <a class="btn" href="/admin">Masuk Admin</a>
        </nav>
    </div>
</header>

<main>@yield('isi')</main>

<footer>
    <div class="wrap">Bunda Jaya Elektronik. Harga dapat berubah, hubungi toko untuk memastikan stok.</div>
</footer>
<script>
document.querySelectorAll('.rak-wrap').forEach(function (wrap) {
    const rak = wrap.querySelector('.rak');
    const langkah = () => rak.clientWidth * 0.8;

    wrap.querySelector('.panah-kanan').addEventListener('click', function () {
        const mentokKanan = rak.scrollLeft + rak.clientWidth >= rak.scrollWidth - 8;
        if (mentokKanan) {
            rak.scrollTo({ left: 0, behavior: 'smooth' });
        } else {
            rak.scrollBy({ left: langkah(), behavior: 'smooth' });
        }
    });

    wrap.querySelector('.panah-kiri').addEventListener('click', function () {
        if (rak.scrollLeft <= 8) {
            rak.scrollTo({ left: rak.scrollWidth, behavior: 'smooth' });
        } else {
            rak.scrollBy({ left: -langkah(), behavior: 'smooth' });
        }
    });
});
</script>
</body>
</html>