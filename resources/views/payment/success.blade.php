@extends('layouts.app')

@section('content')
<div class="container text-center mt-5">
  <h3>Pembayaran Berhasil!</h3>
  <p>Terima kasih, tiket Anda sedang diproses.</p>
  <a href="{{ route('tiket.show', $booking->id) }}" class="btn btn-success">Lihat Tiket</a>
</div>
@endsection
