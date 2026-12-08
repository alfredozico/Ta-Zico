<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Pembayaran - KostKu</title>
<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: "Plus Jakarta Sans", system-ui, sans-serif; background: #f5f8ff; color: #1e2a44; font-size: 14px; display: grid; place-items: center; min-height: 100vh; padding: 24px; }
  .card { width: 100%; max-width: 560px; background: #fff; border: 1px solid #e6ebf5; border-radius: 10px; padding: 32px; }
  h1 { font-size: 24px; font-weight: 800; color: #0f2a5c; }
  .status { display: inline-block; margin: 12px 0 20px; padding: 4px 14px; border-radius: 999px; background: #fff3d6; color: #a06a00; font-weight: 600; font-size: 12px; }
  dl { display: grid; grid-template-columns: 160px 1fr; row-gap: 12px; }
  dt { color: #6b7694; }
  .total { margin-top: 20px; padding: 16px; background: #eaf2ff; border-radius: 6px; display: flex; justify-content: space-between; align-items: center; font-weight: 600; }
  .total strong { font-size: 22px; color: #0f2a5c; }
  p.note { margin-top: 18px; color: #6b7694; line-height: 1.6; }
  a.btn { display: block; margin-top: 22px; text-align: center; padding: 13px; border-radius: 6px; background: #1264e8; color: #fff; text-decoration: none; font-weight: 600; }
</style>
</head>
<body>
  <div class="card">
    <h1>Pesanan Berhasil Dibuat</h1>
    <span class="status">{{ $booking->status }}</span>

    <dl>
      <dt>Nomor Pesanan</dt><dd>#{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</dd>
      <dt>Hunian</dt><dd>{{ $booking->property->name }}</dd>
      <dt>Kamar</dt><dd>{{ $booking->room->name ?? 'Seluruh unit' }}</dd>
      <dt>Durasi Sewa</dt><dd>{{ $booking->duration_months }} bulan</dd>
      <dt>Mulai Sewa</dt><dd>{{ $booking->start_date->translatedFormat('j F Y') }}</dd>
      <dt>Sampai</dt><dd>{{ $booking->start_date->copy()->addMonths($booking->duration_months)->translatedFormat('j F Y') }}</dd>
      <dt>Harga Sewa</dt><dd>Rp {{ number_format($booking->price_per_month, 0, ',', '.') }} / bulan</dd>
      <dt>Nama Penyewa</dt><dd>{{ $booking->tenant_name ?? '-' }}</dd>
      <dt>Email</dt><dd>{{ $booking->tenant_email ?? '-' }}</dd>
      <dt>Nomor Telepon</dt><dd>{{ $booking->tenant_phone ?? '-' }}</dd>
      <dt>Alamat Domisili</dt><dd>{{ $booking->tenant_address ?? '-' }}</dd>
      @if ($booking->notes)
        <dt>Catatan</dt><dd>{{ $booking->notes }}</dd>
      @endif
    </dl>

    <div class="total"><span>Total Pembayaran</span><strong>Rp {{ number_format($booking->total, 0, ',', '.') }}</strong></div>

    <p class="note">Halaman pembayaran (metode transfer dan unggah bukti) menyusul. Pesanan Anda sudah tersimpan.</p>
    <a class="btn" href="{{ route('cari-hunian') }}">Kembali ke Cari Hunian</a>
  </div>
</body>
</html>