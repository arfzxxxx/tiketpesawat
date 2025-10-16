@extends('layouts.app')

@section('content')
<div class="container animate__animated animate__fadeIn">
    <div class="card shadow-lg p-4">
        <h4 class="fw-bold text-center text-primary mb-4">📜 Riwayat Pemesanan</h4>

        @if(session('success'))
            <div class="alert alert-success text-center">{{ session('success') }}</div>
        @endif

        @if($bookings->isEmpty())
            <p class="text-center text-muted">Belum ada pemesanan.</p>
        @else
        <table class="table table-hover align-middle">
            <thead class="table-primary text-center">
                <tr>
                    <th>Maskapai</th>
                    <th>Asal</th>
                    <th>Tujuan</th>
                    <th>Penumpang</th>
                    <th>Kursi</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody class="text-center">
                @foreach($bookings as $booking)
                    <tr>
                        <td>{{ $booking->flight->airline }}</td>
                        <td>{{ $booking->flight->origin }}</td>
                        <td>{{ $booking->flight->destination }}</td>
                        <td>{{ $booking->passenger_name }}</td>
                        <td>{{ $booking->seat_number }}</td>
                        <td>
                            @if($booking->payment_status == 'paid')
