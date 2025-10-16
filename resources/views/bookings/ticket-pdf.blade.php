<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Tiket #{{ $booking->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color:#111; }
        .box { border:1px solid #ccc; padding:16px; border-radius:8px; }
        .row { display:flex; gap:16px; }
        .col { flex:1; }
        .title { font-weight:bold; margin-bottom:6px; }
        .qr { text-align:center; margin-top:8px; }
        .muted { color:#666; }
        .divider { border-top:1px solid #ddd; margin:10px 0; }
    </style>
</head>
<body>
    <h3 style="margin:0 0 10px;">Tiket Penerbangan - #{{ $booking->id }}</h3>
    <div class="row">
        <div class="col">
            <div class="box">
                <div class="title">Data Penumpang</div>
                <div>Nama: <strong>{{ $booking->passenger_name }}</strong></div>
                <div>Email: {{ $booking->passenger_email }}</div>
                <div>Telepon: {{ $booking->passenger_phone }}</div>
                <div>WhatsApp: {{ $booking->whatsapp_number }}</div>
                <div>Kursi: <strong>{{ $booking->seat_number }}</strong></div>
                <div>Kode Booking: <strong>{{ $booking->booking_code }}</strong></div>
                <div class="divider"></div>
                <div class="title">Penerbangan</div>
                <div>Maskapai: <strong>{{ $booking->flight->airline }}</strong></div>
                <div>Asal: {{ $booking->flight->origin }}</div>
                <div>Tujuan: {{ $booking->flight->destination }}</div>
                <div>Berangkat: {{ \Carbon\Carbon::parse($booking->flight->departure_time)->format('d M Y H:i') }}</div>
                <div>Tiba: {{ \Carbon\Carbon::parse($booking->flight->arrival_time)->format('d M Y H:i') }}</div>
                <div>Harga: Rp {{ number_format($booking->flight->price, 0, ',', '.') }}</div>
                <div class="divider"></div>
                <div class="muted">Tunjukkan QR pada petugas check-in.</div>
            </div>
        </div>
        <div class="col">
            <div class="box qr">
                <div class="title">QR Code</div>
                @php
                    $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=220x220&data='.urlencode($booking->booking_code);
                @endphp
                <img src="{{ $qrUrl }}" alt="QR Tiket" width="220" height="220">
                <div class="muted" style="margin-top:6px;">{{ $booking->booking_code }}</div>
            </div>
        </div>
    </div>
</body>
</html>
