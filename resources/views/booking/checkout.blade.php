@extends('layouts.app')

@section('content')
<div class="container">
  <h4>Konfirmasi Pemesanan</h4>
  <p>Maskapai: {{ $flight->maskapai }}</p>
  <p>Rute: {{ $flight->asal }} → {{ $flight->tujuan }}</p>
  <p>Harga Tiket: Rp {{ number_format($flight->harga, 0, ',', '.') }}</p>

  <form method="POST" action="{{ route('booking.store', $flight->id) }}">
    @csrf
    <label>Jumlah Penumpang:</label>
    <input type="number" name="jumlah_penumpang" min="1" class="form-control" required>
    <button class="btn btn-primary mt-3">Lanjut ke Pembayaran</button>
  </form>
</div>
@endsection
