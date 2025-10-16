@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card p-3">
        <div class="d-flex justify-content-between align-items-center">
            <h4 class="mb-0">E-Ticket / Boarding Pass</h4>
            <div>
                <a href="{{ route('bookings.ticket.pdf', $booking->id) }}" class="btn btn-outline-secondary btn-sm">Download PDF</a>
                <button class="btn btn-primary btn-sm" onclick="window.print()">Print</button>
            </div>
        </div>
        <hr>

        <div class="row g-3 align-items-start">
            <div class="col-md-8">
                <div class="mb-2"><span class="text-muted">Nama Penumpang:</span> <strong>{{ $booking->passenger_name }}</strong></div>
                <div class="mb-2"><span class="text-muted">Email:</span> {{ $booking->passenger_email }}</div>
                <div class="mb-2"><span class="text-muted">Telepon:</span> {{ $booking->passenger_phone }}</div>
                <div class="mb-2"><span class="text-muted">Kode Booking:</span> <code>{{ $booking->booking_code }}</code></div>

                <hr>

                <div class="mb-2"><span class="text-muted">Maskapai:</span> <strong>{{ $booking->flight->airline }}</strong></div>
                <div class="mb-2"><span class="text-muted">Rute:</span> {{ $booking->flight->origin }} → {{ $booking->flight->destination }}</div>
                <div class="mb-2"><span class="text-muted">Berangkat:</span> {{ \Carbon\Carbon::parse($booking->flight->departure_time)->format('d M Y H:i') }}</div>
                <div class="mb-2"><span class="text-muted">Tiba:</span> {{ \Carbon\Carbon::parse($booking->flight->arrival_time)->format('d M Y H:i') }}</div>
                <div class="mb-2"><span class="text-muted">Kursi:</span> <strong>{{ $booking->seat_number }}</strong></div>
            </div>
            <div class="col-md-4 text-center">
                <div class="border p-2 rounded">
                    <div class="text-muted mb-1">Scan untuk Check-in</div>
                    <img src="{{ $qrUrl }}" alt="QR" width="240" height="240">
                </div>
            </div>
        </div>

        <hr>
        <div class="text-muted">Harap tiba di bandara minimal 60 menit sebelum jadwal berangkat. Simpan tiket ini.</div>
    </div>
</div>
@endsection
