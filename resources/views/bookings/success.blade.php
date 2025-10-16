@extends('layouts.app')

@section('title','Pembayaran Berhasil')

@section('content')
<div class="container py-5">
    <div class="card shadow-sm">
        <div class="card-body text-center">
            <h3 class="mb-3">✅ Pembayaran Berhasil</h3>
            <p class="text-muted">Tiket Anda sudah aktif dan siap digunakan.</p>

            @php $bookingId = session('booking_id'); @endphp

            @if($bookingId)
                <div class="d-flex gap-2 justify-content-center mt-3">
                    <a href="{{ route('bookings.ticket', $bookingId) }}" class="btn btn-primary">
                        Lihat Tiket (QR)
                    </a>
                    <a href="{{ route('bookings.ticket.pdf', $bookingId) }}" class="btn btn-outline-secondary">
                        Unduh PDF
                    </a>
                </div>
            @else
                <div class="alert alert-warning mt-3">
                    ID booking tidak ditemukan di sesi. Silakan cek <a href="{{ route('bookings.history') }}">Riwayat Pemesanan</a>.
                </div>
            @endif

            <div class="mt-4">
                <a href="{{ route('flights.index') }}" class="btn btn-link">Kembali ke Daftar Penerbangan</a>
            </div>
        </div>
    </div>
</div>
@endsection
