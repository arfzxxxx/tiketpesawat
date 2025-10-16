<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use Carbon\Carbon;

class CheckinController extends Controller
{
    /**
     * Halaman scanner (kamera + hasil).
     */
    public function index()
    {
        return view('admin.scan');
    }

    /**
     * Terima kode dari QR, cari booking, dan kembalikan data penumpang.
     */
    public function check(Request $request)
    {
        $code = trim($request->input('booking_code', ''));

        if (!$code) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Kode booking tidak dikirim.',
            ], 422);
        }

        $booking = Booking::with('flight')->where('booking_code', $code)->first();

        if (!$booking) {
            return response()->json([
                'status'  => 'not_found',
                'message' => 'Tiket tidak ditemukan untuk kode: '.$code,
            ], 404);
        }

        if ($booking->payment_status !== 'paid') {
            return response()->json([
                'status'  => 'unpaid',
                'message' => 'Tiket belum dibayar. Harap validasi pembayaran.',
                'data'    => [
                    'booking_code' => $booking->booking_code,
                    'passenger'    => $booking->passenger_name,
                    'airline'      => $booking->flight->airline,
                ]
            ]);
        }

        // Tandai check-in (kalau belum)
        if ($booking->checkin_status !== 'checked_in') {
            $booking->update([
                'checkin_status' => 'checked_in',
                'checkin_at'     => Carbon::now(),
            ]);
        }

        return response()->json([
            'status'  => 'ok',
            'message' => 'Tiket valid & check-in berhasil.',
            'data'    => [
                'booking_id'     => $booking->id,
                'booking_code'   => $booking->booking_code,
                'passenger_name' => $booking->passenger_name,
                'passenger_email'=> $booking->passenger_email,
                'passenger_phone'=> $booking->passenger_phone,
                'seat_number'    => $booking->seat_number,
                'checkin_status' => $booking->checkin_status,
                'checkin_at'     => optional($booking->checkin_at)->format('d M Y H:i'),
                'airline'        => $booking->flight->airline,
                'origin'         => $booking->flight->origin,
                'destination'    => $booking->flight->destination,
                'departure_time' => \Carbon\Carbon::parse($booking->flight->departure_time)->format('d M Y H:i'),
                'arrival_time'   => \Carbon\Carbon::parse($booking->flight->arrival_time)->format('d M Y H:i'),
            ]
        ]);
    }
}
