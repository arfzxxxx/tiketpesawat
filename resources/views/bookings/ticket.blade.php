<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Tiket Penerbangan</title>
    <style>
        *{ font-family: DejaVu Sans, sans-serif; }
        body{ font-size:14px; color:#111; }
        .card{ border:1px solid #ddd; border-radius:8px; padding:20px; }
        .row{ display:flex; gap:24px; }
        .col{ flex:1; }
        .title{ font-size:20px; font-weight:700; margin-bottom:6px; }
        .muted{ color:#666; }
        .hr{ height:1px; background:#eee; margin:16px 0; }
        .qrbox{ width:180px; height:180px; border:1px dashed #bbb; display:flex; align-items:center; justify-content:center; }
        .pair{ margin:6px 0; }
        .label{ width:150px; display:inline-block; color:#666; }
        .value{ font-weight:600; }
    </style>
</head>
<body>
    <div class="card">
        <div class="title">Boarding Pass / E-Ticket</div>
        <div class="muted">{{ now()->format('d M Y H:i') }}</div>
        <div class="hr"></div>

        <div class="row">
            <div class="col">
                <div class="pair"><span class="label">Nama Penumpang</span> <span class="value">{{ $booking->passenger_name }}</span></div>
                <div class="pair"><span class="label">Email</span> <span class="value">{{ $booking->passenger_email }}</span></div>
                <div class="pair"><span class="label">Telepon</span> <span class="value">{{ $booking->passenger_phone }}</span></div>
                <div class="pair"><span class="label">Maskapai</span> <span class="value">{{ $booking->flight->airline }}</span></div>
                <div class="pair"><span class="label">Dari</span> <span class="value">{{ $booking->flight->origin }}</span></div>
                <div class="pair"><span class="label">Tujuan</span> <span class="value">{{ $booking->flight->destination }}</span></div>
                <div class="pair"><span class="label">Berangkat</span> <span class="value">{{ \Carbon\Carbon::parse($booking->flight->departure_time)->format('d M Y H:i') }}</span></div>
                <div class="pair"><span class="label">Tiba</span> <span class="value">{{ \Carbon\Carbon::parse($booking->flight->arrival_time)->format('d M Y H:i') }}</span></div>
                <div class="pair"><span class="label">Kursi</span> <span class="value">{{ $booking->seat_number }}</span></div>
                <div class="pair"><span class="label">Kode Booking</span> <span class="value">{{ $booking->booking_code }}</span></div>
            </div>
            <div class="col" style="flex:0 0 200px; text-align:center;">
                <div class="qrbox">
                    <img src="{{ $qrUrl }}" alt="QR" width="170" height="170">
                </div>
                <div class="muted" style="margin-top:8px;">Tunjukkan kode ini saat check-in</div>
            </div>
        </div>

        <div class="hr"></div>
        <div class="muted">Catatan: Kode booking pada QR akan digunakan admin untuk verifikasi check-in.</div>
    </div>
</body>
</html>
