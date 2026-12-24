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
.foto{display:block;width:100%;aspect-ratio:16/10;object-fit:cover;border-radius:4px;background:#111827}
.placeholder{width:100%;aspect-ratio:16/10;border-radius:4px;background:linear-gradient(145deg,#111827,#312e81);display:grid;place-items:center;color:#a5b4fc;font-weight:900}
.rak{display:flex;gap:12px;overflow-x:auto;padding:6px 2px 18px;scroll-snap-type:x mandatory}
.rak .card{flex:0 0 260px;width:260px;scroll-snap-align:start}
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

/* Animasi hero dan halaman publik. Semua gerak dimatikan bila pengguna memilih reduced motion. */
header{transition:background .3s ease,box-shadow .3s ease}
.menu a{position:relative;transition:color .25s ease}
.menu a::after{content:"";position:absolute;left:0;bottom:-6px;width:100%;height:2px;background:#6366f1;transform:scaleX(0);transform-origin:left;transition:transform .3s ease}
.menu a:hover{color:#fff}.menu a:hover::after{transform:scaleX(1)}
.btn,.btn-soft{position:relative;overflow:hidden;transition:transform .25s ease,background .25s ease,box-shadow .25s ease}
.btn:hover{transform:translateY(-2px);box-shadow:0 12px 32px rgba(79,70,229,.45)}
.btn-soft:hover{transform:translateY(-2px);background:rgba(128,128,128,.5)}
.btn::after{content:"";position:absolute;top:0;left:-80%;width:50%;height:100%;background:linear-gradient(105deg,transparent,rgba(255,255,255,.35),transparent);transform:skewX(-20deg);transition:left .6s ease}
.btn:hover::after{left:130%}
.hero{position:relative;overflow:hidden;padding:88px 0 110px;background:#000}
.hero::before{content:"";position:absolute;inset:-40%;background:radial-gradient(circle at 78% 22%,rgba(79,70,229,.75),transparent 34%),radial-gradient(circle at 12% 88%,rgba(56,189,248,.28),transparent 30%),radial-gradient(circle at 55% 55%,rgba(129,140,248,.18),transparent 42%);animation:aurora 14s ease-in-out infinite alternate}
.hero::after{content:"";position:absolute;left:0;right:0;bottom:0;height:180px;background:linear-gradient(to top,#000,transparent)}
.hero .wrap{position:relative;z-index:2}
.hero-grid{display:grid;grid-template-columns:minmax(0,1.15fr) minmax(300px,.85fr);gap:48px;align-items:center}
.hero-copy>*{animation:naik .9s cubic-bezier(.2,.7,.2,1) both}
.hero-copy>*:nth-child(2){animation-delay:.12s}.hero-copy>*:nth-child(3){animation-delay:.24s}.hero-copy>*:nth-child(4){animation-delay:.36s}.hero-copy>*:nth-child(5){animation-delay:.48s}
.hero-visual{position:relative;min-height:430px;animation:muncul 1.1s ease .25s both}
.hero-foto{position:absolute;object-fit:cover;border-radius:10px;border:1px solid rgba(255,255,255,.18);box-shadow:0 30px 70px rgba(0,0,0,.65)}
.hero-foto-utama{width:78%;aspect-ratio:16/10;right:0;top:24px;animation:melayang 7s ease-in-out infinite}
.hero-foto-kecil{width:46%;aspect-ratio:16/10;left:0;bottom:34px;animation:melayang 8s ease-in-out -2s infinite reverse}
.hero-badge{position:absolute;right:18px;bottom:8px;background:rgba(20,20,20,.82);backdrop-filter:blur(10px);border:1px solid rgba(129,140,248,.55);border-radius:8px;padding:14px 16px;animation:melayang 6s ease-in-out -1s infinite}
.hero-badge b{font-size:22px}.hero-badge span{display:block;color:#a5b4fc;font-size:12px;font-weight:800;letter-spacing:.08em}
.hero-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-top:34px}
.hero-stats .card{padding:16px}
.marquee{overflow:hidden;border-block:1px solid #262626;background:#050505;padding:14px 0;white-space:nowrap}
.marquee-track{display:inline-flex;gap:44px;padding-right:44px;animation:jalan 26s linear infinite;color:#a5b4fc;font-weight:900;letter-spacing:.12em;font-size:13px}
.marquee:hover .marquee-track{animation-play-state:paused}
.rak-pertama{margin-top:0;position:relative;z-index:3}
.reveal{opacity:0;transform:translateY(34px);transition:opacity .8s ease,transform .8s cubic-bezier(.2,.7,.2,1)}
.reveal.terlihat{opacity:1;transform:none}
.card{transition:transform .35s cubic-bezier(.2,.7,.2,1),border-color .35s ease,box-shadow .35s ease}
.card:hover{transform:translateY(-6px) scale(1.025);box-shadow:0 22px 48px rgba(0,0,0,.55)}
.card .foto{transition:transform .6s cubic-bezier(.2,.7,.2,1)}
.card:hover .foto{transform:scale(1.04)}
@keyframes aurora{from{transform:translate3d(-2%,-1%,0) scale(1)}to{transform:translate3d(3%,2%,0) scale(1.08)}}
@keyframes naik{from{opacity:0;transform:translateY(36px)}to{opacity:1;transform:none}}
@keyframes muncul{from{opacity:0;transform:translateX(48px) scale(.97)}to{opacity:1;transform:none}}
@keyframes melayang{0%,100%{transform:translateY(0) rotate(-.4deg)}50%{transform:translateY(-16px) rotate(.6deg)}}
@keyframes jalan{to{transform:translateX(-50%)}}
@media(max-width:900px){.hero-grid{grid-template-columns:1fr}.hero-visual{min-height:340px}.hero{padding-top:56px}}
@media(max-width:640px){.hero-stats{grid-template-columns:1fr}.hero-visual{min-height:280px}.rak .card{flex-basis:210px;width:210px}}
@media(prefers-reduced-motion:reduce){*,*::before,*::after{animation:none!important;transition:none!important}.reveal{opacity:1;transform:none}}

/* Popup pratinjau ala Netflix: kartu membesar saat hover, klik membuka detail. */
.rak .card{position:relative;overflow:visible}
.card-popup{position:fixed;left:0;top:0;width:340px;max-width:88vw;background:#181818;border:1px solid #333;border-radius:8px;box-shadow:0 30px 80px rgba(0,0,0,.85);opacity:0;pointer-events:none;transform:translateY(18px) scale(.92);transition:opacity .28s ease,transform .34s cubic-bezier(.2,.7,.2,1);z-index:200;overflow:hidden}
.card-popup.tampil{opacity:1;pointer-events:auto;transform:translateY(0) scale(1)}
.card-popup img{width:100%;aspect-ratio:16/9;object-fit:cover;display:block}
.card-popup-isi{padding:16px}.card-popup h3{margin:0 0 6px;font-size:20px}
.popup-aksi{display:flex;gap:8px;margin-top:14px}.popup-aksi .btn,.popup-aksi .btn-soft{padding:10px 14px;font-size:14px}
.modal-bg{position:fixed;inset:0;background:rgba(0,0,0,.78);backdrop-filter:blur(6px);z-index:300;display:grid;place-items:center;padding:20px;opacity:0;pointer-events:none;transition:opacity .3s ease}
.modal-bg.buka{opacity:1;pointer-events:auto}
.modal{width:min(760px,100%);background:#141414;border:1px solid #333;border-radius:10px;overflow:hidden;transform:translateY(28px) scale(.96);transition:transform .38s cubic-bezier(.2,.7,.2,1);box-shadow:0 40px 100px rgba(0,0,0,.9)}
.modal-bg.buka .modal{transform:none}
.modal img{width:100%;aspect-ratio:16/8;object-fit:cover;display:block}
.modal-isi{padding:24px}.modal-isi h2{font-size:34px;margin:0 0 8px}
.modal-tutup{position:absolute;top:14px;right:14px;width:42px;height:42px;border-radius:50%;border:0;background:rgba(0,0,0,.75);color:#fff;font-size:24px;cursor:pointer}
.modal-wrap{position:relative}
.status{display:inline-block;padding:5px 10px;border-radius:999px;font-size:12px;font-weight:900;background:#14532d;color:#86efac}
.status.habis{background:#450a0a;color:#fca5a5}.status.menipis{background:#451a03;color:#fcd34d}
@media(max-width:640px){.card-popup{display:none}.modal-isi h2{font-size:26px}}

footer{position:relative;isolation:isolate;overflow:hidden;border-top:0;padding:132px 0 48px;background:linear-gradient(180deg,#050505 0%,#0b1020 100%);text-align:center}
.footer-background{position:absolute;inset:auto 0 0;width:100%;height:230px;overflow:hidden;pointer-events:none;z-index:-1}
.footer-background svg{position:absolute;bottom:0;left:0;width:100%;height:100%;transform-origin:center;will-change:transform}
.footer-background .wave-a{animation:gelombang-a 3.5s ease-in-out infinite alternate}
.footer-background .wave-b{animation:gelombang-b 2.8s ease-in-out infinite alternate}
.footer-background .wave-c{animation:gelombang-c 4.2s ease-in-out infinite alternate}
@keyframes gelombang-c{from{transform:translate3d(-.7%,2px,0)}to{transform:translate3d(.7%,-2px,0)}}
@keyframes gelombang-a{from{transform:translate3d(-1%,0,0)}to{transform:translate3d(1%,0,0)}}
@keyframes gelombang-b{from{transform:translate3d(.8%,-1px,0)}to{transform:translate3d(-.8%,1px,0)}}
.footer-isi{position:relative;z-index:2;display:flex;flex-direction:column;align-items:center;gap:26px;padding:0}
.footer-logo{font-size:34px;font-weight:950;letter-spacing:-.04em}
.footer-logo span{color:#818cf8}
.footer-sosial{display:flex;gap:10px;list-style:none;padding:0;margin:0}
.footer-sosial a{position:relative;width:44px;height:44px;display:grid;place-items:center;border-radius:50%;background:rgb(79 70 229 / 28%);backdrop-filter:blur(10px);font-size:15px;font-weight:900;transition:scale .25s ease,background .25s ease}
.footer-sosial a:hover{scale:1.12;background:#4f46e5}
.footer-sosial a::after{content:attr(data-tooltip);position:absolute;bottom:calc(100% + 10px);left:50%;translate:-50% 6px;padding:6px 10px;border-radius:8px;background:rgb(8 11 18 / 94%);color:#eceefc;font-size:12px;line-height:1;white-space:nowrap;pointer-events:none;opacity:0;transition:opacity .25s,translate .25s}
.footer-sosial a:hover::after{opacity:1;translate:-50% 0}
.footer-menu{display:flex;gap:6px;flex-wrap:wrap;justify-content:center;list-style:none;padding:0;margin:0}
.footer-menu a{padding:0 8px;cursor:pointer;transition:opacity .3s}
.footer-menu:has(a:hover) a:not(:hover){opacity:.3}
.footer-legal{font-size:12px;margin:0;color:#a5b4fc}
@media(max-width:640px){footer{padding:112px 0 34px}.footer-background{height:175px}.footer-isi{gap:20px}.footer-logo{font-size:30px}}
    </style>
</head>
<body>
<header>
    <div class="wrap nav">
        <a class="logo" href="{{ route('situs.beranda') }}">BUNDA<span>JAYA</span></a>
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
    <div class="footer-background" aria-hidden="true">
        <svg class="wave-a" viewBox="0 0 1440 320" preserveAspectRatio="none">
            <path d="M0,150 C240,230 480,60 720,130 C960,200 1200,80 1440,150 L1440,320 L0,320 Z" fill="#312e81" opacity=".65"></path>
        </svg>
        <svg class="wave-c" viewBox="0 0 1440 320" preserveAspectRatio="none">
            <path d="M0,175 C240,95 480,235 720,165 C960,95 1200,215 1440,155 L1440,320 L0,320 Z" fill="#3730a3" opacity=".8"></path>
        </svg>
        <svg class="wave-b" viewBox="0 0 1440 320" preserveAspectRatio="none">
            <path d="M0,200 C240,120 480,260 720,190 C960,120 1200,240 1440,180 L1440,320 L0,320 Z" fill="#4f46e5"></path>
        </svg>
    </div>
    <section class="footer-isi">
        <div>
            <div class="footer-logo">BUNDA<span>JAYA</span></div>
            <p class="muted">Elektronik rumah, harga jelas, dibantu sampai beres.</p>
        </div>
        <ul class="footer-sosial">
            <li><a href="{{ route('situs.kontak') }}" data-tooltip="WhatsApp" aria-label="WhatsApp">WA</a></li>
            <li><a href="#" data-tooltip="Instagram" aria-label="Instagram">IG</a></li>
            <li><a href="#" data-tooltip="TikTok" aria-label="TikTok">TT</a></li>
            <li><a href="#" data-tooltip="YouTube" aria-label="YouTube">YT</a></li>
        </ul>
        <ul class="footer-menu">
            <li><a href="{{ route('situs.beranda') }}">Beranda</a></li>
            <li><a href="{{ route('situs.daftar-harga') }}">Daftar Harga</a></li>
            <li><a href="{{ route('situs.paket-cctv') }}">Paket CCTV</a></li>
            <li><a href="{{ route('situs.kontak') }}">Kontak</a></li>
        </ul>
        <p class="footer-legal">© {{ date('Y') }} Bunda Jaya Elektronik. All rights reserved.</p>
    </section>
</footer>

<div class="modal-bg" id="modal-barang" aria-hidden="true">
    <div class="modal modal-wrap" role="dialog" aria-modal="true" aria-labelledby="modal-nama">
        <button class="modal-tutup" type="button" id="modal-tutup" aria-label="Tutup">×</button>
        <img id="modal-foto" src="" alt="">
        <div class="modal-isi">
            <span class="status" id="modal-status">Tersedia</span>
            <h2 id="modal-nama"></h2>
            <p class="muted" id="modal-meta"></p>
            <div class="harga" id="modal-harga"></div>
            <p class="muted">Harga dari data toko. Hubungi toko untuk memastikan stok sebelum datang.</p>
            <div class="popup-aksi">
                <a class="btn" href="{{ route('situs.daftar-harga') }}">Lihat Daftar Harga</a>
                <a class="btn-soft" href="{{ route('situs.kontak') }}">Hubungi Toko</a>
            </div>
        </div>
    </div>
</div>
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

// Munculkan section saat masuk layar, sekali saja per section.
const pengamat = new IntersectionObserver(function (entri) {
    entri.forEach(function (item) {
        if (item.isIntersecting) {
            item.target.classList.add('terlihat');
            pengamat.unobserve(item.target);
        }
    });
}, { threshold: 0.12 });
document.querySelectorAll('section, footer').forEach(function (el) {
    el.classList.add('reveal');
    pengamat.observe(el);
});

// Popup detail barang: data dibaca dari atribut kartu, tidak ada data sensitif toko.
const modalBg = document.getElementById('modal-barang');
function bukaModal(kartu) {
    document.getElementById('modal-foto').src = kartu.dataset.foto || '';
    document.getElementById('modal-foto').alt = kartu.dataset.nama || '';
    document.getElementById('modal-nama').textContent = kartu.dataset.nama || '';
    document.getElementById('modal-meta').textContent = kartu.dataset.meta || '';
    document.getElementById('modal-harga').textContent = kartu.dataset.harga || '';
    const status = document.getElementById('modal-status');
    status.textContent = kartu.dataset.status || 'Tersedia';
    status.className = 'status ' + (kartu.dataset.statusKelas || '');
    modalBg.classList.add('buka');
    modalBg.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
}
function tutupModal() {
    modalBg.classList.remove('buka');
    modalBg.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
}
document.querySelectorAll('[data-barang]').forEach(function (kartu) {
    kartu.addEventListener('click', function () { bukaModal(kartu); });
});
document.getElementById('modal-tutup').addEventListener('click', tutupModal);
modalBg.addEventListener('click', function (e) { if (e.target === modalBg) tutupModal(); });
document.addEventListener('keydown', function (e) { if (e.key === 'Escape') tutupModal(); });

// Popup hover diposisikan fixed supaya tidak kepotong rak yang bisa di-scroll.
document.querySelectorAll('[data-barang]').forEach(function (kartu) {
    const popup = kartu.querySelector('.card-popup');
    if (!popup || window.matchMedia('(max-width: 640px)').matches) return;
    document.body.appendChild(popup);
    let timerSembunyi;
    function tampil() {
        clearTimeout(timerSembunyi);
        const r = kartu.getBoundingClientRect();
        const lebar = Math.min(340, window.innerWidth - 24);
        popup.style.width = lebar + 'px';
        popup.style.left = Math.max(12, Math.min(r.left + r.width / 2 - lebar / 2, window.innerWidth - lebar - 12)) + 'px';
        popup.style.top = Math.max(76, r.top - 14) + 'px';
        popup.classList.add('tampil');
    }
    function sembunyi() { timerSembunyi = setTimeout(function () { popup.classList.remove('tampil'); }, 90); }
    kartu.addEventListener('mouseenter', tampil);
    kartu.addEventListener('mouseleave', sembunyi);
    kartu.addEventListener('focusin', tampil);
    kartu.addEventListener('focusout', sembunyi);
    popup.addEventListener('mouseenter', function () { clearTimeout(timerSembunyi); });
    popup.addEventListener('mouseleave', sembunyi);
    popup.addEventListener('click', function () { sembunyi(); bukaModal(kartu); });
    window.addEventListener('scroll', sembunyi, { passive: true });
});
</script>
</body>
</html>
