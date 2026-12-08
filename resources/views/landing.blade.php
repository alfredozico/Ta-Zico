<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>KostKu - Temukan Kos dan Kontrakan Terbaik</title>
<meta name="description" content="KostKu membantu Anda menemukan, membandingkan, dan memesan kos atau kontrakan dengan mudah. Pemilik juga bisa mengelola properti dan kamar dalam satu tempat.">
<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  :root {
    --bg: #f5f8ff;
    --surface: #ffffff;
    --text: #1e2a44;
    --navy: #0f2a5c;
    --muted: #5b6a8c;
    --line: #e3e9f5;
    --primary: #1264e8;
    --primary-dark: #0d52c4;
    --primary-soft: #e8f1ff;
    --green: #1f9d55;
    --green-soft: #d9f5e3;
    --red: #e02424;
    --red-soft: #fde4e4;
    --purple: #7c3aed;
    --purple-soft: #ece4fb;
  }
  * { box-sizing: border-box; margin: 0; padding: 0; }
  html { scroll-behavior: smooth; scroll-padding-top: 84px; }
  body { font-family: "Plus Jakarta Sans", system-ui, sans-serif; color: var(--text); background: #fff; font-size: 16px; line-height: 1.6; }
  a { color: inherit; text-decoration: none; }
  button { font-family: inherit; font-size: inherit; color: inherit; cursor: pointer; }
  svg { width: 24px; height: 24px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; flex-shrink: 0; }
  :focus-visible { outline: 2px solid var(--primary); outline-offset: 3px; border-radius: 6px; }
  .wrap { width: 100%; max-width: 1180px; margin: 0 auto; padding: 0 24px; }
 
  /* Tombol */
  .btn { display: inline-flex; align-items: center; justify-content: center; gap: 10px; height: 48px; padding: 0 26px; border-radius: 8px; font-size: 15px; font-weight: 700; border: 1.5px solid transparent; transition: background .15s, box-shadow .15s, transform .15s; white-space: nowrap; }
  .btn svg { width: 18px; height: 18px; }
  .btn-primary { background: var(--primary); color: #fff; }
  .btn-primary:hover { background: var(--primary-dark); box-shadow: 0 8px 20px rgba(18,100,232,.28); transform: translateY(-1px); }
  .btn-outline { background: #fff; color: var(--primary); border-color: var(--primary); }
  .btn-outline:hover { background: var(--primary-soft); }
  .btn-sm { height: 40px; padding: 0 20px; font-size: 14px; }
  .btn-white { background: #fff; color: var(--primary); }
  .btn-white:hover { background: var(--primary-soft); }
  .btn-ghost-white { background: transparent; color: #fff; border-color: rgba(255,255,255,.6); }
  .btn-ghost-white:hover { background: rgba(255,255,255,.12); }
 
  /* Header */
  header.site { position: sticky; top: 0; z-index: 40; background: rgba(255,255,255,.92); backdrop-filter: blur(10px); border-bottom: 1px solid transparent; transition: border-color .2s, box-shadow .2s; }
  header.site.scrolled { border-color: var(--line); box-shadow: 0 4px 18px rgba(15,42,92,.06); }
  .nav-row { height: 72px; display: flex; align-items: center; gap: 32px; }
  .logo { display: inline-flex; align-items: center; gap: 10px; font-size: 26px; font-weight: 800; color: var(--navy); letter-spacing: -.3px; }
  .logo svg { width: 34px; height: 34px; fill: var(--primary); stroke: none; }
  .menu { display: flex; align-items: center; gap: 28px; margin-left: 12px; }
  .menu a { font-size: 15px; font-weight: 600; color: #3b465f; transition: color .15s; }
  .menu a:hover { color: var(--primary); }
  .nav-actions { margin-left: auto; display: flex; align-items: center; gap: 12px; }
  .burger { display: none; margin-left: auto; width: 44px; height: 44px; border: 1px solid var(--line); border-radius: 8px; background: #fff; place-items: center; }
  .mobile-menu { display: none; border-top: 1px solid var(--line); background: #fff; padding: 12px 24px 20px; }
  .mobile-menu.open { display: block; }
  .mobile-menu a.link { display: block; padding: 12px 0; font-weight: 600; border-bottom: 1px solid var(--line); }
  .mobile-menu .btns { display: grid; gap: 10px; margin-top: 16px; }
 
  /* Hero */
  .hero { background: linear-gradient(180deg, #eef4ff 0%, #ffffff 100%); overflow: hidden; }
  .hero-grid { display: grid; grid-template-columns: 1.05fr .95fr; gap: 56px; align-items: center; padding: 64px 0 80px; }
  .eyebrow { display: inline-flex; align-items: center; gap: 8px; padding: 6px 14px; border-radius: 999px; background: #fff; border: 1px solid #cfe0fb; color: var(--primary); font-size: 13px; font-weight: 700; }
  .eyebrow svg { width: 16px; height: 16px; }
  h1 { margin-top: 18px; font-size: 52px; line-height: 1.12; font-weight: 800; color: var(--navy); letter-spacing: -1px; }
  h1 em { font-style: normal; color: var(--primary); }
  .lead { margin-top: 20px; font-size: 18px; color: var(--muted); max-width: 520px; }
  .hero-cta { display: flex; flex-wrap: wrap; gap: 14px; margin-top: 32px; }
  .hero-points { display: flex; flex-wrap: wrap; gap: 10px 24px; margin-top: 28px; color: #3b465f; font-size: 14px; font-weight: 500; }
  .hero-points span { display: inline-flex; align-items: center; gap: 8px; }
  .hero-points svg { width: 18px; height: 18px; color: var(--green); }
 
  .visual { position: relative; height: 460px; }
  .v-bg { position: absolute; inset: 0; border-radius: 28px; background: linear-gradient(145deg, #2a6fd6 0%, #1264e8 55%, #0d52c4 100%); overflow: hidden; }
  .v-bg::before { content: ""; position: absolute; width: 320px; height: 320px; border-radius: 50%; background: rgba(255,255,255,.08); right: -90px; top: -90px; }
  .v-bg::after { content: ""; position: absolute; width: 220px; height: 220px; border-radius: 50%; background: rgba(255,255,255,.06); left: -60px; bottom: -60px; }
  .v-house { position: absolute; left: 50%; top: 50%; transform: translate(-50%, -52%); width: 230px; height: 230px; fill: #fff; stroke: none; filter: drop-shadow(0 18px 30px rgba(8,40,110,.35)); }
  .float { position: absolute; background: #fff; border-radius: 14px; padding: 14px 16px; box-shadow: 0 16px 36px rgba(15,42,92,.18); animation: bob 6s ease-in-out infinite; }
  .float.f1 { left: -18px; top: 56px; min-width: 210px; }
  .float.f2 { right: -14px; bottom: 70px; min-width: 190px; animation-delay: -2s; }
  .float.f3 { left: 34px; bottom: 34px; animation-delay: -4s; }
  .float .t { font-size: 13px; font-weight: 700; color: var(--navy); }
  .float .s { font-size: 12px; color: var(--muted); margin-top: 2px; }
  .float .p { font-size: 15px; font-weight: 800; color: var(--primary); margin-top: 6px; }
  .tag { display: inline-block; padding: 2px 10px; border-radius: 999px; font-size: 11px; font-weight: 700; background: var(--green-soft); color: var(--green); margin-top: 8px; }
  .float.f3 { display: flex; align-items: center; gap: 10px; font-size: 13px; font-weight: 700; color: var(--navy); }
  .float.f3 .ic { width: 34px; height: 34px; border-radius: 50%; background: var(--primary-soft); color: var(--primary); display: grid; place-items: center; }
  .float.f3 .ic svg { width: 18px; height: 18px; }
  @keyframes bob { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
 
  /* Statistik */
  .stats { margin-top: -36px; position: relative; z-index: 2; }
  .stats-card { display: grid; grid-template-columns: repeat(3, 1fr); background: #fff; border: 1px solid var(--line); border-radius: 16px; box-shadow: 0 14px 40px rgba(15,42,92,.08); }
  .stat { padding: 26px 24px; text-align: center; }
  .stat + .stat { border-left: 1px solid var(--line); }
  .stat strong { display: block; font-size: 34px; font-weight: 800; color: var(--primary); line-height: 1.1; }
  .stat span { color: var(--muted); font-size: 14px; font-weight: 500; }
 
  /* Section umum */
  section.block { padding: 88px 0; }
  .sec-head { text-align: center; max-width: 640px; margin: 0 auto 48px; }
  .sec-head .eyebrow { margin-bottom: 14px; }
  h2 { font-size: 36px; font-weight: 800; color: var(--navy); line-height: 1.2; letter-spacing: -.5px; }
  .sec-head p { margin-top: 14px; color: var(--muted); font-size: 17px; }
 
  /* Fitur */
  .features { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
  .feature { padding: 28px 24px; border: 1px solid var(--line); border-radius: 16px; background: #fff; transition: box-shadow .2s, transform .2s, border-color .2s; }
  .feature:hover { box-shadow: 0 14px 34px rgba(15,42,92,.09); transform: translateY(-3px); border-color: #cfe0fb; }
  .f-ico { width: 52px; height: 52px; border-radius: 14px; background: var(--primary-soft); color: var(--primary); display: grid; place-items: center; margin-bottom: 18px; }
  .feature h3 { font-size: 18px; color: var(--navy); margin-bottom: 8px; }
  .feature p { font-size: 15px; color: var(--muted); }
 
  /* Cara kerja */
  .how { background: var(--bg); }
  .tabs { display: inline-flex; padding: 5px; border: 1px solid var(--line); border-radius: 999px; background: #fff; margin: 0 auto 40px; }
  .tabs-wrap { display: flex; justify-content: center; }
  .tab { border: 0; background: none; padding: 10px 26px; border-radius: 999px; font-weight: 700; font-size: 14px; color: #3b465f; }
  .tab[aria-selected="true"] { background: var(--primary); color: #fff; }
  .steps { display: none; grid-template-columns: repeat(3, 1fr); gap: 24px; }
  .steps.active { display: grid; }
  .step { position: relative; padding: 30px 26px; background: #fff; border: 1px solid var(--line); border-radius: 16px; }
  .step .n { width: 40px; height: 40px; border-radius: 50%; background: var(--primary); color: #fff; font-weight: 800; display: grid; place-items: center; margin-bottom: 16px; box-shadow: 0 0 0 5px #d6e5fc; }
  .step h3 { font-size: 18px; color: var(--navy); margin-bottom: 8px; }
  .step p { font-size: 15px; color: var(--muted); }
 
  /* Hunian */
  .grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
  .prop { display: flex; flex-direction: column; background: #fff; border: 1px solid var(--line); border-radius: 16px; overflow: hidden; transition: box-shadow .2s, transform .2s; }
  .prop:hover { box-shadow: 0 14px 34px rgba(15,42,92,.11); transform: translateY(-3px); }
  .prop-img { position: relative; height: 200px; background: #dfe6f3; display: grid; place-items: center; }
  .prop-img img { width: 100%; height: 100%; object-fit: cover; }
  .prop-img > svg { width: 56px; height: 56px; fill: #f4f6fa; stroke: none; }
  .b { position: absolute; top: 14px; padding: 3px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; }
  .b.type { left: 14px; background: #d6e7fc; color: var(--primary); }
  .b.type.kontrakan { background: var(--purple-soft); color: var(--purple); }
  .b.status { right: 14px; background: var(--green-soft); color: var(--green); }
  .b.status.no { background: var(--red-soft); color: var(--red); }
  .prop-body { padding: 20px; display: flex; flex-direction: column; gap: 8px; flex: 1; }
  .prop-body h3 { font-size: 18px; color: var(--navy); }
  .loc { display: flex; gap: 6px; align-items: flex-start; color: var(--muted); font-size: 14px; }
  .loc svg { width: 16px; height: 16px; margin-top: 3px; }
  .price { margin-top: auto; padding-top: 12px; font-size: 20px; font-weight: 800; color: var(--primary); }
  .price small { font-size: 13px; font-weight: 500; color: var(--muted); }
  .empty { text-align: center; padding: 56px 24px; border: 1.5px dashed #cfd9ec; border-radius: 16px; color: var(--muted); background: #fff; }
  .empty strong { display: block; color: var(--navy); font-size: 18px; margin-bottom: 6px; }
  .more { text-align: center; margin-top: 40px; }
 
  /* CTA */
  .cta { padding: 0 0 88px; }
  .cta-card { position: relative; overflow: hidden; display: grid; grid-template-columns: 1.3fr .7fr; gap: 24px; align-items: center; padding: 56px 56px; border-radius: 24px; background: linear-gradient(135deg, #1264e8 0%, #0d52c4 100%); color: #fff; }
  .cta-card::before { content: ""; position: absolute; width: 360px; height: 360px; border-radius: 50%; background: rgba(255,255,255,.07); right: -100px; top: -140px; }
  .cta-card h2 { color: #fff; position: relative; }
  .cta-card p { margin-top: 12px; color: #d6e5fc; font-size: 17px; max-width: 520px; position: relative; }
  .cta-actions { display: flex; flex-direction: column; gap: 12px; position: relative; }
 
  /* Footer */
  footer.site { background: var(--navy); color: #b9c5e0; padding: 56px 0 28px; }
  .foot-grid { display: grid; grid-template-columns: 1.4fr 1fr 1fr; gap: 40px; }
  footer .logo { color: #fff; }
  footer .logo svg { fill: #fff; }
  footer p.about { margin-top: 14px; font-size: 14px; max-width: 340px; }
  footer h4 { color: #fff; font-size: 15px; margin-bottom: 14px; }
  footer ul { list-style: none; display: grid; gap: 10px; font-size: 14px; }
  footer ul a:hover { color: #fff; }
  .copy { margin-top: 40px; padding-top: 22px; border-top: 1px solid rgba(255,255,255,.12); font-size: 13px; text-align: center; }
 
  @media (max-width: 1000px) {
    .hero-grid { grid-template-columns: 1fr; gap: 40px; padding: 44px 0 64px; }
    .visual { height: 400px; max-width: 560px; margin: 0 auto; width: 100%; }
    .features { grid-template-columns: repeat(2, 1fr); }
    .grid { grid-template-columns: repeat(2, 1fr); }
    .cta-card { grid-template-columns: 1fr; padding: 44px 32px; }
    .cta-actions { flex-direction: row; flex-wrap: wrap; }
    h1 { font-size: 42px; }
  }
  @media (max-width: 820px) {
    .menu, .nav-actions { display: none; }
    .burger { display: grid; }
    .steps.active { grid-template-columns: 1fr; }
  }
  @media (max-width: 640px) {
    .wrap { padding: 0 18px; }
    h1 { font-size: 34px; letter-spacing: -.5px; }
    h2 { font-size: 28px; }
    .lead { font-size: 16px; }
    section.block { padding: 64px 0; }
    .features, .grid { grid-template-columns: 1fr; }
    .stats-card { grid-template-columns: 1fr; }
    .stat + .stat { border-left: 0; border-top: 1px solid var(--line); }
    .float.f1 { left: -6px; min-width: 180px; }
    .float.f2 { right: -6px; min-width: 160px; }
    .foot-grid { grid-template-columns: 1fr; gap: 28px; }
    .cta-card { padding: 36px 24px; }
    .hero-cta .btn { width: 100%; }
  }
  @media (prefers-reduced-motion: reduce) {
    html { scroll-behavior: auto; }
    .float { animation: none; }
    .btn, .feature, .prop { transition: none; }
  }
</style>
</head>
<body>
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <symbol id="i-house" viewBox="0 0 24 24"><path d="M12 2.5l9 7.6V21a1 1 0 0 1-1 1h-5v-7.5a1.5 1.5 0 0 0-1.5-1.5h-3A1.5 1.5 0 0 0 9 14.5V22H4a1 1 0 0 1-1-1V10.1z" fill="currentColor" stroke="none"/></symbol>
  <symbol id="i-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></symbol>
  <symbol id="i-image" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M21 16l-5-5-8 8"/></symbol>
  <symbol id="i-cal" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></symbol>
  <symbol id="i-build" viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="1"/><path d="M9 7h.01M15 7h.01M9 11h.01M15 11h.01M9 15h.01M15 15h.01M10 21v-3h4v3"/></symbol>
  <symbol id="i-check" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M8 12.5l2.7 2.7L16 9.5"/></symbol>
  <symbol id="i-pin" viewBox="0 0 24 24"><path d="M12 21s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/></symbol>
  <symbol id="i-arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></symbol>
  <symbol id="i-menu" viewBox="0 0 24 24"><path d="M3 6h18M3 12h18M3 18h18"/></symbol>
  <symbol id="i-spark" viewBox="0 0 24 24"><path d="M12 3l2.2 5.8L20 11l-5.8 2.2L12 19l-2.2-5.8L4 11l5.8-2.2z"/></symbol>
  <symbol id="i-img" viewBox="0 0 24 24"><path d="M2 20V6a1 1 0 0 1 1-1h18a1 1 0 0 1 1 1v14zM6.5 11.5a2 2 0 1 0 0-4 2 2 0 0 0 0 4zM3 19l6-6 4 4 3-3 5 5z" fill="currentColor" stroke="none"/></symbol>
</svg>
 
<header class="site" id="site-header">
  <div class="wrap nav-row">
    <a class="logo" href="{{ route('home') }}" aria-label="KostKu, beranda"><svg><use href="#i-house"/></svg>KostKu</a>
    <nav class="menu" aria-label="Menu utama">
      <a href="#fitur">Fitur</a>
      <a href="#cara-kerja">Cara Kerja</a>
      <a href="#hunian">Hunian</a>
      <a href="#pemilik">Untuk Pemilik</a>
    </nav>
    <div class="nav-actions">
      @if ($home)
        <a class="btn btn-primary btn-sm" href="{{ $home }}">Buka Dashboard</a>
      @else
        <a class="btn btn-outline btn-sm" href="{{ route('login') }}">Masuk</a>
        <a class="btn btn-primary btn-sm" href="{{ route('register') }}">Daftar</a>
      @endif
    </div>
    <button class="burger" id="burger" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="mobile-menu"><svg><use href="#i-menu"/></svg></button>
  </div>
  <div class="mobile-menu" id="mobile-menu">
    <a class="link" href="#fitur">Fitur</a>
    <a class="link" href="#cara-kerja">Cara Kerja</a>
    <a class="link" href="#hunian">Hunian</a>
    <a class="link" href="#pemilik">Untuk Pemilik</a>
    <div class="btns">
      @if ($home)
        <a class="btn btn-primary" href="{{ $home }}">Buka Dashboard</a>
      @else
        <a class="btn btn-outline" href="{{ route('login') }}">Masuk</a>
        <a class="btn btn-primary" href="{{ route('register') }}">Daftar</a>
      @endif
    </div>
  </div>
</header>
 
<main>
  {{-- Hero --}}
  <section class="hero">
    <div class="wrap hero-grid">
      <div>
        <span class="eyebrow"><svg><use href="#i-spark"/></svg>Platform kos dan kontrakan</span>
        <h1>Temukan <em>kos dan kontrakan</em> terbaik untuk kebutuhan Anda</h1>
        <p class="lead">Cari, bandingkan, dan pesan hunian secara online. Lihat foto, fasilitas, dan harga dalam satu tempat, tanpa perlu keliling mencari.</p>
        <div class="hero-cta">
          <a class="btn btn-primary" href="{{ $home ?? route('register') }}">{{ $home ? 'Cari Hunian' : 'Mulai Cari Hunian' }}<svg><use href="#i-arrow"/></svg></a>
          <a class="btn btn-outline" href="#pemilik">Punya Properti?</a>
        </div>
        <div class="hero-points">
          <span><svg><use href="#i-check"/></svg>Gratis mendaftar</span>
          <span><svg><use href="#i-check"/></svg>Info harga jelas</span>
          <span><svg><use href="#i-check"/></svg>Pesan secara online</span>
        </div>
      </div>
 
      <div class="visual" aria-hidden="true">
        <div class="v-bg"><svg class="v-house"><use href="#i-house"/></svg></div>
        <div class="float f1">
          <div class="t">Kost Mawar</div>
          <div class="s">Jl. Sudirman, Batam</div>
          <div class="p">Rp 1.500.000 / bulan</div>
        </div>
        <div class="float f2">
          <div class="t">Kamar tersedia</div>
          <div class="s">WiFi, AC, Kamar Mandi Dalam</div>
          <span class="tag">Tersedia</span>
        </div>
        <div class="float f3"><span class="ic"><svg><use href="#i-cal"/></svg></span>Pesan online</div>
      </div>
    </div>
  </section>
 
  {{-- Statistik --}}
  <section class="stats" aria-label="Ringkasan">
    <div class="wrap">
      <div class="stats-card">
        <div class="stat"><strong>{{ number_format($stats['properti'], 0, ',', '.') }}</strong><span>Hunian aktif</span></div>
        <div class="stat"><strong>{{ number_format($stats['kamar'], 0, ',', '.') }}</strong><span>Kamar tersedia</span></div>
        <div class="stat"><strong>{{ number_format($stats['pengguna'], 0, ',', '.') }}</strong><span>Pengguna terdaftar</span></div>
      </div>
    </div>
  </section>
 
  {{-- Fitur --}}
  <section class="block" id="fitur">
    <div class="wrap">
      <div class="sec-head">
        <span class="eyebrow">Fitur</span>
        <h2>Semua yang Anda butuhkan untuk mencari hunian</h2>
        <p>Dirancang agar proses mencari dan memesan hunian terasa sederhana, baik untuk penyewa maupun pemilik.</p>
      </div>
      <div class="features">
        <article class="feature">
          <div class="f-ico"><svg><use href="#i-search"/></svg></div>
          <h3>Pencarian mudah</h3>
          <p>Saring hunian berdasarkan jenis, lokasi, dan rentang harga sesuai anggaran Anda.</p>
        </article>
        <article class="feature">
          <div class="f-ico"><svg><use href="#i-image"/></svg></div>
          <h3>Informasi lengkap</h3>
          <p>Lihat foto, fasilitas, harga, dan ketersediaan kamar sebelum memutuskan.</p>
        </article>
        <article class="feature">
          <div class="f-ico"><svg><use href="#i-cal"/></svg></div>
          <h3>Pemesanan online</h3>
          <p>Pilih kamar, tentukan durasi dan tanggal mulai sewa, lalu pesan dari mana saja.</p>
        </article>
        <article class="feature">
          <div class="f-ico"><svg><use href="#i-build"/></svg></div>
          <h3>Kelola properti</h3>
          <p>Pemilik dapat menambah properti dan kamar, mengatur harga, fasilitas, dan status.</p>
        </article>
      </div>
    </div>
  </section>
 
  {{-- Cara kerja --}}
  <section class="block how" id="cara-kerja">
    <div class="wrap">
      <div class="sec-head">
        <span class="eyebrow">Cara Kerja</span>
        <h2>Mulai hanya dalam tiga langkah</h2>
        <p>Pilih peran Anda untuk melihat alurnya.</p>
      </div>
 
      <div class="tabs-wrap">
        <div class="tabs" role="tablist" aria-label="Pilih peran">
          <button class="tab" role="tab" id="tab-penyewa" aria-selected="true" aria-controls="steps-penyewa" data-target="steps-penyewa">Penyewa</button>
          <button class="tab" role="tab" id="tab-pemilik" aria-selected="false" aria-controls="steps-pemilik" data-target="steps-pemilik">Pemilik</button>
        </div>
      </div>
 
      <div class="steps active" id="steps-penyewa" role="tabpanel" aria-labelledby="tab-penyewa">
        <div class="step"><div class="n">1</div><h3>Cari hunian</h3><p>Daftar atau masuk, lalu telusuri kos dan kontrakan dengan filter jenis, lokasi, dan harga.</p></div>
        <div class="step"><div class="n">2</div><h3>Lihat detail dan pilih kamar</h3><p>Periksa foto, fasilitas, dan harga, lalu pilih kamar yang masih tersedia.</p></div>
        <div class="step"><div class="n">3</div><h3>Pesan sekarang</h3><p>Tentukan durasi dan tanggal mulai sewa, lengkapi data diri, dan pesanan Anda tersimpan.</p></div>
      </div>
 
      <div class="steps" id="steps-pemilik" role="tabpanel" aria-labelledby="tab-pemilik">
        <div class="step"><div class="n">1</div><h3>Daftar sebagai Pemilik</h3><p>Buat akun dengan peran Pemilik, gratis dan hanya butuh beberapa menit.</p></div>
        <div class="step"><div class="n">2</div><h3>Tambah properti dan kamar</h3><p>Isi nama, lokasi, harga, fasilitas, dan unggah foto agar hunian Anda menarik.</p></div>
        <div class="step"><div class="n">3</div><h3>Tampil ke calon penyewa</h3><p>Properti berstatus aktif langsung terlihat oleh penyewa, dan statusnya bisa Anda atur kapan saja.</p></div>
      </div>
    </div>
  </section>
 
  {{-- Hunian terbaru --}}
  <section class="block" id="hunian">
    <div class="wrap">
      <div class="sec-head">
        <span class="eyebrow">Hunian</span>
        <h2>Hunian terbaru di KostKu</h2>
        <p>Beberapa hunian yang baru ditambahkan oleh pemilik.</p>
      </div>
 
      @if (count($featured))
        <div class="grid">
          @foreach ($featured as $p)
            <a class="prop" href="{{ $p['url'] }}" aria-label="{{ $p['name'] }}, {{ $p['type'] }}">
              <div class="prop-img">
                @if ($p['image'])
                  <img src="{{ $p['image'] }}" alt="Foto {{ $p['name'] }}" loading="lazy">
                @else
                  <svg><use href="#i-img"/></svg>
                @endif
                <span class="b type {{ strtolower($p['type']) }}">{{ $p['type'] }}</span>
                <span class="b status {{ $p['ok'] ? '' : 'no' }}">{{ $p['ok'] ? 'Tersedia' : 'Tidak Tersedia' }}</span>
              </div>
              <div class="prop-body">
                <h3>{{ $p['name'] }}</h3>
                <div class="loc"><svg><use href="#i-pin"/></svg>{{ $p['location'] }}</div>
                <div class="price">Rp {{ number_format($p['price'], 0, ',', '.') }} <small>/ bulan</small></div>
              </div>
            </a>
          @endforeach
        </div>
        <div class="more">
          <a class="btn btn-outline" href="{{ $home ?? route('login') }}">{{ $home ? 'Lihat Semua Hunian' : 'Masuk untuk Melihat Semua' }}<svg><use href="#i-arrow"/></svg></a>
        </div>
      @else
        <div class="empty">
          <strong>Belum ada hunian yang ditampilkan</strong>
          Hunian akan muncul di sini setelah pemilik menambahkan properti.
        </div>
      @endif
    </div>
  </section>
 
  {{-- CTA pemilik --}}
  <section class="cta" id="pemilik">
    <div class="wrap">
      <div class="cta-card">
        <div>
          <h2>Punya kos atau kontrakan?</h2>
          <p>Daftarkan properti Anda di KostKu agar mudah ditemukan calon penyewa. Kelola harga, fasilitas, foto, dan ketersediaan kamar dari satu tempat.</p>
        </div>
        <div class="cta-actions">
          @if ($home)
            <a class="btn btn-white" href="{{ $home }}">Buka Dashboard<svg><use href="#i-arrow"/></svg></a>
          @else
            <a class="btn btn-white" href="{{ route('register') }}">Daftar sebagai Pemilik<svg><use href="#i-arrow"/></svg></a>
            <a class="btn btn-ghost-white" href="{{ route('login') }}">Sudah punya akun? Masuk</a>
          @endif
        </div>
      </div>
    </div>
  </section>
</main>
 
<footer class="site">
  <div class="wrap">
    <div class="foot-grid">
      <div>
        <a class="logo" href="{{ route('home') }}"><svg><use href="#i-house"/></svg>KostKu</a>
        <p class="about">Platform untuk mencari, memesan, dan mengelola kos serta kontrakan dengan lebih mudah.</p>
      </div>
      <div>
        <h4>Jelajahi</h4>
        <ul>
          <li><a href="#fitur">Fitur</a></li>
          <li><a href="#cara-kerja">Cara Kerja</a></li>
          <li><a href="#hunian">Hunian</a></li>
        </ul>
      </div>
      <div>
        <h4>Akun</h4>
        <ul>
          @if ($home)
            <li><a href="{{ $home }}">Dashboard</a></li>
          @else
            <li><a href="{{ route('login') }}">Masuk</a></li>
            <li><a href="{{ route('register') }}">Daftar</a></li>
            <li><a href="{{ route('password.request') }}">Lupa Password</a></li>
          @endif
        </ul>
      </div>
    </div>
    <p class="copy">&copy; {{ now()->year }} KostKu. Semua hak dilindungi.</p>
  </div>
</footer>
 
<script>
  const $ = id => document.getElementById(id);
 
  // Bayangan header saat halaman digulir
  const header = $("site-header");
  const onScroll = () => header.classList.toggle("scrolled", window.scrollY > 8);
  window.addEventListener("scroll", onScroll, { passive: true });
  onScroll();
 
  // Menu HP
  const burger = $("burger"), mobile = $("mobile-menu");
  burger.addEventListener("click", () => {
    const open = mobile.classList.toggle("open");
    burger.setAttribute("aria-expanded", open);
  });
  mobile.querySelectorAll("a").forEach(a => a.addEventListener("click", () => {
    mobile.classList.remove("open");
    burger.setAttribute("aria-expanded", "false");
  }));
 
  // Tab cara kerja
  const tabs = document.querySelectorAll(".tab");
  tabs.forEach(tab => tab.addEventListener("click", () => {
    tabs.forEach(t => t.setAttribute("aria-selected", t === tab));
    document.querySelectorAll(".steps").forEach(s => s.classList.toggle("active", s.id === tab.dataset.target));
  }));
</script>
</body>
</html>