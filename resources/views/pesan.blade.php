<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Pemesanan Kos / Kontrakan - KostKu</title>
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
    --muted: #7a859c;
    --line: #e6ebf5;
    --primary: #1264e8;
    --primary-soft: #e8f1ff;
    --error: #d92d2d;
  }
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: "Plus Jakarta Sans", system-ui, sans-serif; background: var(--bg); color: var(--text); font-size: 13px; }
  a { color: inherit; text-decoration: none; }
  button, input, select, textarea { font-family: inherit; font-size: inherit; color: inherit; }
  button { cursor: pointer; }
  svg { width: 20px; height: 20px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; flex-shrink: 0; }
  :focus-visible { outline: 2px solid var(--primary); outline-offset: 2px; }

  .layout { display: grid; grid-template-columns: 256px 1fr; min-height: 100vh; }

  /* Sidebar */
  .sidebar { background: var(--surface); border-right: 1px solid var(--line); }
  .brand { height: 68px; display: flex; align-items: center; gap: 10px; padding: 0 24px; font-size: 26px; font-weight: 800; color: var(--navy); border-bottom: 1px solid var(--line); }
  .brand svg { width: 34px; height: 34px; color: var(--primary); fill: var(--primary); stroke: none; }
  .nav { padding: 16px 14px; display: grid; gap: 6px; }
  .nav a { display: flex; align-items: center; gap: 14px; padding: 12px 14px; border-radius: 8px; color: #5b6579; font-size: 14px; font-weight: 500; }
  .nav a:hover { background: #f1f5fd; }
  .nav a.active { background: var(--primary-soft); color: var(--primary); }
  .nav-logout { display: flex; align-items: center; gap: 14px; width: 100%; padding: 12px 14px; border: 0; border-radius: 8px; background: none; color: #e02424; font-size: 14px; font-weight: 500; text-align: left; }
  .nav-logout:hover { background: #fde4e4; }

  /* Topbar */
  .topbar { height: 68px; background: var(--surface); border-bottom: 1px solid var(--line); display: flex; align-items: center; gap: 24px; padding: 0 32px 0 22px; }
  .top-search { flex: 0 1 614px; display: flex; align-items: center; gap: 10px; height: 36px; padding: 0 14px; background: var(--primary-soft); border: 1px solid #cfe0fb; border-radius: 6px; color: #5b6579; }
  .top-search input { flex: 1; border: 0; background: none; outline: none; font-size: 12px; min-width: 0; }
  .top-right { margin-left: auto; display: flex; align-items: center; gap: 28px; }
  .bell { position: relative; background: none; border: 0; color: var(--navy); }
  .bell::after { content: ""; position: absolute; top: -2px; right: -1px; width: 8px; height: 8px; background: #ef4444; border-radius: 50%; }
  .user { display: flex; align-items: center; gap: 10px; padding-left: 24px; border-left: 1px solid var(--line); height: 68px; font-size: 14px; font-weight: 500; }
  .avatar { width: 34px; height: 34px; border-radius: 50%; background: var(--primary); color: #fff; display: grid; place-items: center; }

  /* Content */
  .content { display: grid; grid-template-columns: minmax(0, 1fr) 484px; gap: 24px; padding: 28px 24px 48px 22px; align-items: start; max-width: 1280px; }
  .back { display: inline-flex; align-items: center; gap: 10px; color: #55607a; font-size: 14px; margin-bottom: 14px; }
  .back svg { width: 16px; height: 16px; }
  h1 { font-size: 30px; font-weight: 700; color: var(--navy); line-height: 1.2; }

  /* Stepper */
  .stepper { display: grid; grid-template-columns: repeat(4, 1fr); margin: 22px 0 22px; list-style: none; }
  .step { position: relative; display: flex; flex-direction: column; align-items: center; gap: 12px; color: #55607a; font-size: 14px; }
  .step::before { content: ""; position: absolute; top: 13px; left: 50%; width: 100%; height: 2px; background: #dfe5f1; }
  .step:last-child::before { display: none; }
  .step .dot { position: relative; z-index: 1; width: 28px; height: 28px; border-radius: 50%; background: #fff; border: 1.5px solid #cfd7e8; display: grid; place-items: center; font-size: 13px; }
  .step.active { color: var(--primary); font-weight: 600; }
  .step.active .dot { background: var(--primary); border-color: var(--primary); color: #fff; box-shadow: 0 0 0 4px #d6e5fc; }
  .step.active::before { background: linear-gradient(to right, var(--primary) 0 40%, #dfe5f1 40%); }

  .card { background: var(--surface); border: 1px solid var(--line); border-radius: 8px; }
  .section { padding: 22px 22px 24px; margin-bottom: 16px; }
  h2 { font-size: 16px; font-weight: 700; color: var(--navy); margin-bottom: 16px; }
  .section h2 { padding-bottom: 14px; border-bottom: 1px solid var(--line); }
  .section:first-of-type h2 { border-bottom: 0; padding-bottom: 0; }

  .placeholder { background: #d2d3d6; position: relative; border-radius: 4px; flex-shrink: 0; overflow: hidden; }
  .placeholder::before, .placeholder::after { content: ""; position: absolute; inset: 0; background: linear-gradient(to top right, transparent calc(50% - 1px), #8d8e92 50%, transparent calc(50% + 1px)); }
  .placeholder::after { transform: scaleX(-1); }
  .placeholder img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; z-index: 1; }
  .placeholder.has-img::before, .placeholder.has-img::after { display: none; }

  .hunian { display: grid; grid-template-columns: 1.1fr 1fr; border: 1px solid var(--line); border-radius: 6px; padding: 14px 12px; gap: 20px; background: #fcfdff; }
  .hunian-left { display: flex; gap: 16px; padding-right: 16px; border-right: 1px solid var(--line); }
  .hunian-left .placeholder { width: 90px; height: 112px; }
  .hunian-left h3 { font-size: 16px; font-weight: 600; color: var(--navy); }
  .pill { display: inline-block; padding: 3px 14px; border-radius: 999px; background: #dceafc; color: var(--primary); font-size: 12px; font-weight: 500; margin: 8px 0 10px; }
  .pill.kontrakan { background: #ece4fb; color: #7c3aed; }
  .loc { display: flex; align-items: flex-start; gap: 8px; color: #55607a; line-height: 1.4; }
  .loc svg { width: 14px; height: 14px; margin-top: 2px; }
  .price-blue { color: var(--primary); font-size: 16px; font-weight: 700; margin-top: 10px; }

  label.lbl { display: block; color: #55607a; margin-bottom: 8px; font-size: 12px; }
  .control { position: relative; }
  .control select, .control input, .control textarea { width: 100%; height: 40px; padding: 0 14px; border: 1px solid #d5dcec; border-radius: 5px; background: #fff; font-size: 13px; outline: 0; }
  .control select { appearance: none; padding-right: 36px; cursor: pointer; }
  .control > svg { position: absolute; right: 12px; top: 12px; width: 16px; height: 16px; pointer-events: none; color: #3b465f; }
  .control input[type="date"] { padding-right: 38px; }
  .control input[type="date"]::-webkit-calendar-picker-indicator { opacity: 0; position: absolute; right: 0; width: 40px; height: 40px; cursor: pointer; }
  .control select:focus, .control input:focus, .control textarea:focus { border-color: var(--primary); box-shadow: 0 0 0 3px #d6e5fc; }
  .control.invalid input { border-color: var(--error); }
  .err { display: none; margin-top: 6px; color: var(--error); font-size: 12px; }
  .control.invalid + .err { display: block; }
  .ro { height: 40px; display: flex; align-items: center; padding: 0 14px; background: #f5f7fb; border: 1px solid var(--line); border-radius: 5px; color: #3b465f; }

  .facs { display: flex; flex-wrap: wrap; gap: 8px 14px; margin-top: 4px; }
  .facs span { display: inline-flex; align-items: center; gap: 6px; font-size: 11px; color: #55607a; }
  .facs i { width: 24px; height: 24px; border-radius: 50%; background: var(--primary-soft); color: var(--primary); display: grid; place-items: center; font-style: normal; }
  .facs svg { width: 12px; height: 12px; }

  .note { display: flex; align-items: center; gap: 12px; margin-top: 14px; padding: 12px 14px; background: var(--primary-soft); border: 1px solid #cfe0fb; border-radius: 6px; color: var(--primary); font-size: 12px; }
  .note svg { width: 16px; height: 16px; }

  .two { display: grid; grid-template-columns: 1fr 1fr; gap: 18px 24px; }

  .alert { margin: 14px 0 0; padding: 12px 14px; background: #fde8e8; border: 1px solid #f6c6c6; border-radius: 6px; color: var(--error); font-size: 13px; }

  /* Summary */
  .summary { padding: 20px 20px 22px; position: sticky; top: 16px; }
  .sum-box { display: flex; gap: 14px; padding: 8px; border: 1px solid var(--line); border-radius: 6px; margin-bottom: 14px; }
  .sum-box .placeholder { width: 66px; height: 76px; }
  .sum-box h3 { font-size: 15px; font-weight: 600; color: var(--navy); display: flex; align-items: center; gap: 10px; }
  .sum-box h3 .pill { margin: 0; padding: 2px 12px; }
  .sum-box .loc { margin: 6px 0 8px; }
  .line { display: flex; justify-content: space-between; padding: 6px 0; color: #3b465f; }
  .line.total { border-top: 1px solid var(--line); margin-top: 8px; padding-top: 14px; }
  .pay { display: flex; align-items: center; justify-content: space-between; margin: 14px 0; padding: 18px 14px; background: var(--primary-soft); border: 1px solid #d6e5fb; border-radius: 6px; color: var(--primary); font-weight: 600; }
  .pay strong { font-size: 22px; }
  .sum-note { display: flex; gap: 12px; padding: 12px 14px; background: var(--primary-soft); border: 1px solid #d6e5fb; border-radius: 6px; color: var(--primary); line-height: 1.5; }
  .sum-note svg { width: 16px; height: 16px; margin-top: 2px; }
  .notes { border-top: 1px solid var(--line); margin: 18px -20px 0; padding: 18px 20px 0; }
  .notes textarea { height: 108px; padding: 12px 14px; resize: vertical; line-height: 1.5; }
  .counter { text-align: right; margin-top: 8px; color: #55607a; font-size: 13px; }
  .btn { display: flex; align-items: center; justify-content: center; gap: 10px; width: 100%; height: 42px; border-radius: 5px; font-size: 14px; font-weight: 600; margin-top: 16px; transition: background .15s; }
  .btn svg { width: 16px; height: 16px; }
  .btn.primary { background: var(--primary); color: #fff; border: 0; }
  .btn.primary:hover { background: #0d52c4; }
  .btn.primary:disabled { background: #94b6ea; cursor: wait; }
  .btn.ghost { background: #fff; color: var(--primary); border: 1px solid var(--primary); margin-top: 10px; }
  .btn.ghost:hover { background: var(--primary-soft); }

  .toast { position: fixed; bottom: 24px; left: 50%; transform: translate(-50%, 20px); background: var(--navy); color: #fff; padding: 12px 20px; border-radius: 8px; opacity: 0; pointer-events: none; transition: .25s; }
  .toast.show { opacity: 1; transform: translate(-50%, 0); }

  @media (max-width: 1100px) { .content { grid-template-columns: 1fr; } .summary { position: static; } }
  @media (max-width: 760px) {
    .layout { grid-template-columns: 1fr; }
    .sidebar { display: none; }
    .topbar { padding: 0 16px; }
    .user span { display: none; }
    .content { padding: 18px 14px 40px; }
    .hunian { grid-template-columns: 1fr; }
    .hunian-left { border-right: 0; padding-right: 0; border-bottom: 1px solid var(--line); padding-bottom: 14px; }
    .two { grid-template-columns: 1fr; }
    .step span:last-child { font-size: 11px; text-align: center; }
    h1 { font-size: 24px; }
  }
</style>
</head>
<body>
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <symbol id="i-home" viewBox="0 0 24 24"><path d="M3 11l9-8 9 8v9a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/></symbol>
  <symbol id="i-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></symbol>
  <symbol id="i-list" viewBox="0 0 24 24"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 8h6M9 12h6M9 16h4"/></symbol>
  <symbol id="i-history" viewBox="0 0 24 24"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5M12 7v5l3 2"/></symbol>
  <symbol id="i-user" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0z"/></symbol>
  <symbol id="i-bell" viewBox="0 0 24 24"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9M10 21a2 2 0 0 0 4 0"/></symbol>
  <symbol id="i-chev" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></symbol>
  <symbol id="i-back" viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></symbol>
  <symbol id="i-pin" viewBox="0 0 24 24"><path d="M12 21s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/></symbol>
  <symbol id="i-cal" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></symbol>
  <symbol id="i-info" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></symbol>
  <symbol id="i-logout" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></symbol>
  <symbol id="i-wifi" viewBox="0 0 24 24"><path d="M2 9a15 15 0 0 1 20 0M5 12.5a10 10 0 0 1 14 0M8.5 16a5 5 0 0 1 7 0"/><circle cx="12" cy="19.5" r="1"/></symbol>
  <symbol id="i-ac" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="10" rx="2"/><path d="M8 18l-1 3M12 18v3M16 18l1 3"/></symbol>
  <symbol id="i-fan" viewBox="0 0 24 24"><circle cx="12" cy="12" r="2"/><path d="M12 10c0-4 1-7 4-7s2 5-4 7zM14 12c4 0 7 1 7 4s-5 2-7-4zM12 14c0 4-1 7-4 7s-2-5 4-7zM10 12c-4 0-7-1-7-4s5-2 7 4z"/></symbol>
  <symbol id="i-bath" viewBox="0 0 24 24"><path d="M3 12h18v3a5 5 0 0 1-5 5H8a5 5 0 0 1-5-5zM6 12V6a2 2 0 0 1 4 0"/></symbol>
</svg>

<div class="layout">
  <aside class="sidebar">
    <a class="brand" href="{{ route('cari-hunian') }}"><svg><use href="#i-home"/></svg>KostKu</a>
    <nav class="nav" aria-label="Menu utama">
      <a href="#"><svg><use href="#i-home"/></svg>Beranda</a>
      <a href="{{ route('cari-hunian') }}" class="active" aria-current="page"><svg><use href="#i-search"/></svg>Cari Hunian</a>
      <a href="#"><svg><use href="#i-list"/></svg>Pesanan Saya</a>
      <a href="#"><svg><use href="#i-history"/></svg>Riwayat</a>
      <a href="#"><svg><use href="#i-user"/></svg>Akun</a>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="nav-logout"><svg><use href="#i-logout"/></svg>Keluar</button>
      </form>
    </nav>
  </aside>

  <div>
    <header class="topbar">
      <label class="top-search">
        <svg><use href="#i-search"/></svg>
        <input type="search" placeholder="Cari kos, kontrakan, atau lokasi..." aria-label="Cari cepat">
      </label>
      <div class="top-right">
        <button class="bell" aria-label="Notifikasi"><svg><use href="#i-bell"/></svg></button>
        <div class="user">
          <div class="avatar"><svg><use href="#i-user"/></svg></div>
          <span>{{ Auth::user()->name }}</span>
          <svg style="width:16px;height:16px"><use href="#i-chev"/></svg>
        </div>
      </div>
    </header>

    <main class="content">
      <section>
        <a class="back" href="{{ route('detail', $hunian['id']) }}"><svg><use href="#i-back"/></svg>Kembali ke Detail</a>
        <h1>Pemesanan Kos / Kontrakan</h1>

        <ol class="stepper" aria-label="Langkah pemesanan">
          <li class="step active" aria-current="step"><span class="dot">1</span><span>Informasi Pemesanan</span></li>
          <li class="step"><span class="dot">2</span><span>Pembayaran</span></li>
          <li class="step"><span class="dot">3</span><span>Konfirmasi</span></li>
          <li class="step"><span class="dot">4</span><span>Selesai</span></li>
        </ol>

        @if ($errors->any())
          <div class="alert" role="alert" style="margin:0 0 16px">{{ $errors->first() }}</div>
        @endif

        <form id="form" method="POST" action="{{ route('pesan.store', $hunian['id']) }}" novalidate>
          @csrf

          <div class="card section">
            <h2>1. Informasi Hunian</h2>
            <div class="hunian">
              <div class="hunian-left">
                <div class="placeholder {{ $hunian['image'] ? 'has-img' : '' }}" role="img" aria-label="Foto {{ $hunian['name'] }}">
                  @if ($hunian['image'])
                    <img src="{{ $hunian['image'] }}" alt="">
                  @endif
                </div>
                <div>
                  <h3>{{ $hunian['name'] }}</h3>
                  <span class="pill {{ strtolower($hunian['type']) }}">{{ $hunian['type'] }}</span>
                  <div class="loc"><svg><use href="#i-pin"/></svg>{{ $hunian['location'] }}</div>
                  <div class="price-blue" id="hun-price"></div>
                </div>
              </div>
              <div>
                @if ($rooms->isNotEmpty())
                  <label class="lbl" for="room">Kamar yang Dipilih</label>
                  <div class="control">
                    <select id="room" name="room_id">
                      @foreach ($rooms as $r)
                        <option value="{{ $r['id'] }}" {{ (int) old('room_id', $selected) === $r['id'] ? 'selected' : '' }}>{{ $r['name'] }}</option>
                      @endforeach
                    </select>
                    <svg><use href="#i-chev"/></svg>
                  </div>
                @else
                  <span class="lbl">Unit yang Dipesan</span>
                  <div class="ro">Seluruh unit</div>
                @endif
                <label class="lbl" style="margin-top:14px">Fasilitas</label>
                <div class="facs" id="facs"></div>
              </div>
            </div>
            <div class="note"><svg><use href="#i-info"/></svg>Pastikan data hunian dan kamar yang dipilih sudah sesuai sebelum melanjutkan ke proses pembayaran.</div>
          </div>

          <div class="card section">
            <h2>2. Durasi Sewa</h2>
            <div class="two">
              <div>
                <label class="lbl" for="durasi">Durasi Sewa</label>
                <div class="control">
                  <select id="durasi" name="duration_months">
                    @foreach ([1 => '1 Bulan', 3 => '3 Bulan', 6 => '6 Bulan', 12 => '12 Bulan'] as $v => $t)
                      <option value="{{ $v }}" {{ (int) old('duration_months', 6) === $v ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                  </select>
                  <svg><use href="#i-chev"/></svg>
                </div>
              </div>
              <div>
                <label class="lbl" for="tanggal">Tanggal Mulai Sewa</label>
                <div class="control" id="c-tanggal">
                  <input type="date" id="tanggal" name="start_date" value="{{ old('start_date', now()->toDateString()) }}" min="{{ now()->toDateString() }}">
                  <svg><use href="#i-cal"/></svg>
                </div>
                <div class="err">Pilih tanggal mulai sewa (hari ini atau setelahnya).</div>
              </div>
            </div>
          </div>

          <div class="card section">
            <h2>3. Informasi Penyewa</h2>
            <div class="two">
              <div>
                <label class="lbl" for="nama">Nama Lengkap</label>
                <div class="control" id="c-nama"><input id="nama" name="tenant_name" value="{{ old('tenant_name', Auth::user()->name) }}" autocomplete="name"></div>
                <div class="err">Nama lengkap wajib diisi.</div>
              </div>
              <div>
                <label class="lbl" for="email">Email</label>
                <div class="control" id="c-email"><input id="email" name="tenant_email" type="email" value="{{ old('tenant_email', Auth::user()->email) }}" autocomplete="email"></div>
                <div class="err">Masukkan alamat email yang valid.</div>
              </div>
              <div>
                <label class="lbl" for="telp">Nomor Telepon</label>
                <div class="control" id="c-telp"><input id="telp" name="tenant_phone" type="tel" value="{{ old('tenant_phone', Auth::user()->phone) }}" autocomplete="tel"></div>
                <div class="err">Masukkan nomor telepon yang valid.</div>
              </div>
              <div>
                <label class="lbl" for="alamat">Alamat Domisili</label>
                <div class="control" id="c-alamat"><input id="alamat" name="tenant_address" value="{{ old('tenant_address') }}" placeholder="Contoh: Jl. Melati No. 10, Batam" autocomplete="street-address"></div>
                <div class="err">Alamat domisili wajib diisi.</div>
              </div>
            </div>
          </div>
        </form>
      </section>

      <aside class="card summary" aria-label="Ringkasan pemesanan">
        <h2>Ringkasan Pemesanan</h2>
        <div class="sum-box">
          <div class="placeholder {{ $hunian['image'] ? 'has-img' : '' }}" role="img" aria-label="Foto {{ $hunian['name'] }}">
            @if ($hunian['image'])
              <img src="{{ $hunian['image'] }}" alt="">
            @endif
          </div>
          <div>
            <h3>{{ $hunian['name'] }} <span class="pill {{ strtolower($hunian['type']) }}">{{ $hunian['type'] }}</span></h3>
            <div class="loc"><svg><use href="#i-pin"/></svg>{{ $hunian['location'] }}</div>
            <div id="sum-room"></div>
          </div>
        </div>
        <div class="line"><span>Harga Sewa</span><span id="sum-price"></span></div>
        <div class="line"><span>Durasi Sewa</span><span id="sum-dur"></span></div>
        <div class="line total"><span>Total Biaya Sewa</span><span id="sum-total"></span></div>
        <div class="pay"><span>Total Pembayaran</span><strong id="sum-pay"></strong></div>
        <div class="sum-note"><svg><use href="#i-info"/></svg>Pembayaran dapat dilakukan setelah pemesanan berhasil dikonfirmasi oleh sistem.</div>

        <div class="notes">
          <label class="lbl" for="catatan" style="font-size:13px;font-weight:600;color:#3b465f">Catatan (Opsional)</label>
          <div class="control"><textarea id="catatan" name="notes" form="form" maxlength="200" placeholder="Tulis catatan tambahan jika ada...">{{ old('notes') }}</textarea></div>
          <div class="counter" id="counter">0/200</div>
        </div>

        <button class="btn primary" id="next" type="submit" form="form"><svg><use href="#i-cal"/></svg><span id="next-text">Lanjut ke Pembayaran</span></button>
        <a class="btn ghost" href="{{ route('detail', $hunian['id']) }}">Batal</a>
      </aside>
    </main>
  </div>
</div>
<div class="toast" id="toast" role="status"></div>

<script>
  const rooms = @json($rooms);
  const BASE_PRICE = @json($hunian['price']);
  const TODAY = @json(now()->toDateString());
  const ICONS = { "WiFi": "i-wifi", "AC": "i-ac", "Kipas Angin": "i-fan", "Kamar Mandi Dalam": "i-bath" };

  const $ = id => document.getElementById(id);
  const rupiah = n => "Rp " + Number(n).toLocaleString("id-ID");
  const esc = s => String(s).replace(/[&<>"']/g, c => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));

  // Ringkasan otomatis mengikuti pilihan
  function updateSummary() {
    const sel = $("room");
    const room = sel ? rooms.find(r => r.id === Number(sel.value)) : null;
    const price = room ? room.price : BASE_PRICE;
    const m = Number($("durasi").value);
    const total = price * m;

    $("hun-price").textContent = rupiah(price) + " / bulan";
    $("sum-price").textContent = rupiah(price) + " / bulan";
    $("sum-dur").textContent = m + " bulan";
    $("sum-total").textContent = rupiah(total);
    $("sum-pay").textContent = rupiah(total);
    $("sum-room").textContent = room ? room.name : "";

    const f = room ? room.facilities : [];
    $("facs").innerHTML = f.length
      ? f.map(n => `<span><i><svg><use href="#${ICONS[n] || "i-info"}"/></svg></i>${esc(n)}</span>`).join("")
      : `<span>Belum ada data fasilitas.</span>`;
  }
  $("durasi").addEventListener("change", updateSummary);
  if ($("room")) $("room").addEventListener("change", updateSummary);

  // Penghitung catatan
  $("catatan").addEventListener("input", e => {
    $("counter").textContent = e.target.value.length + "/200";
  });
  $("counter").textContent = $("catatan").value.length + "/200";

  // Validasi
  const rules = {
    tanggal: v => !!v && v >= TODAY,
    nama:    v => v.trim().length > 1,
    email:   v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v),
    telp:    v => v.replace(/\D/g, "").length >= 9,
    alamat:  v => v.trim().length > 3,
  };
  function check(id) {
    const ok = rules[id]($(id).value);
    $("c-" + id).classList.toggle("invalid", !ok);
    return ok;
  }
  Object.keys(rules).forEach(id => $(id).addEventListener("blur", () => check(id)));

  function toast(msg) {
    const t = $("toast");
    t.textContent = msg;
    t.classList.add("show");
    clearTimeout(toast.t);
    toast.t = setTimeout(() => t.classList.remove("show"), 2400);
  }

  // Jika data benar, form dikirim ke server. Jika tidak, ditahan.
  $("form").addEventListener("submit", e => {
    const results = Object.keys(rules).map(check);
    if (!results.every(Boolean)) {
      e.preventDefault();
      return toast("Lengkapi data yang masih salah.");
    }
    $("next").disabled = true;
    $("next-text").textContent = "Memproses...";
  });

  updateSummary();
</script>
</body>
</html>