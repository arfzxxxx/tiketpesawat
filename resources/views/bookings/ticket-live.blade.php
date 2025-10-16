@extends('layouts.app')

@section('title','Tiket Penerbangan')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">🎫 Tiket Penerbangan</h4>
        <div>
            <a href="{{ route('bookings.ticket.pdf', $booking->id) }}" class="btn btn-sm btn-outline-secondary">
                Unduh PDF
            </a>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-7">
            <div class="card h-100">
                <div class="card-header fw-semibold">Detail Penumpang</div>
                <div class="card-body">
                    <div class="mb-2">Nama: <strong>{{ $booking->passenger_name }}</strong></div>
                    <div class="mb-2">Email: {{ $booking->passenger_email }}</div>
                    <div class="mb-2">Telepon: {{ $booking->passenger_phone }}</div>
                    <div class="mb-2">WhatsApp: {{ $booking->whatsapp_number }}</div>
                    <div class="mb-2">Kursi: <strong>{{ $booking->seat_number }}</strong></div>
                    <div class="mb-2">Kode Booking: <strong>{{ $booking->booking_code }}</strong></div>
                    <hr>
                    <div class="mb-2">Maskapai: <strong>{{ $booking->flight->airline }}</strong></div>
                    <div class="mb-2">Dari: {{ $booking->flight->origin }}</div>
                    <div class="mb-2">Ke: {{ $booking->flight->destination }}</div>
                    <div class="mb-2">Berangkat: {{ \Carbon\Carbon::parse($booking->flight->departure_time)->format('d M Y H:i') }}</div>
                    <div class="mb-2">Tiba: {{ \Carbon\Carbon::parse($booking->flight->arrival_time)->format('d M Y H:i') }}</div>
                    <div class="mb-2">Harga: Rp {{ number_format($booking->flight->price, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card h-100">
                <div class="card-header fw-semibold">QR Code (Tunjukkan saat Check-In)</div>
                <div class="card-body d-flex flex-column align-items-center justify-content-center">
                    @php
                        $qrData = $booking->booking_code; // cukup kode booking
                        $qrUrl  = 'https://api.qrserver.com/v1/create-qr-code/?size=220x220&data='.urlencode($qrData);
                    @endphp

                    <img src="{{ $qrUrl }}" alt="QR Tiket" class="img-thumbnail mb-3" width="220" height="220">
                    <small class="text-muted">Kode: {{ $booking->booking_code }}</small>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
