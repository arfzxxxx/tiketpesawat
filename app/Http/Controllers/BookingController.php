<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Flight;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Barryvdh\DomPDF\Facade\Pdf;

class BookingController extends Controller
{
    /**
     * Form pemesanan untuk flight tertentu
     */
    public function create($flight_id)
    {
        $flight = Flight::findOrFail($flight_id);
        return view('bookings.create', compact('flight'));
    }

    /**
     * Simpan data pemesanan
     */
    public function store(Request $request, $flight_id)
    {
        $validated = $request->validate([
            'passenger_name'   => 'required|string|max:255',
            'passenger_email'  => 'required|email',
            'passenger_phone'  => 'required|string|max:30',
            'whatsapp_number'  => 'required|string|max:30',
            'seat_number'      => 'required|string|max:10',
        ]);

        $bookingCode = 'ARF' . str_pad((string)now()->format('His'), 6, '0', STR_PAD_LEFT);

        $booking = Booking::create([
            'user_id'         => auth()->id(),
            'flight_id'       => $flight_id,
            'passenger_name'  => $validated['passenger_name'],
            'passenger_email' => $validated['passenger_email'],
            'passenger_phone' => $validated['passenger_phone'],
            'whatsapp_number' => $validated['whatsapp_number'],
            'seat_number'     => $validated['seat_number'],
            'payment_status'  => 'pending',
            'checkin_status'  => 'pending',
            'booking_code'    => $bookingCode,
        ]);

        return redirect()->route('bookings.pay', $booking->id);
    }

    /**
     * Halaman konfirmasi pembayaran
     */
    public function pay($id)
    {
        $booking = Booking::with('flight')->findOrFail($id);
        return view('bookings.pay', compact('booking'));
    }

    /**
     * Proses pembayaran, generate PDF, dan kirim ke WhatsApp
     */
    public function processPayment($id)
    {
        $booking = Booking::with('flight')->findOrFail($id);
        $booking->update(['payment_status' => 'paid']);

        // Generate PDF tiket
        $pdf = Pdf::loadView('bookings.ticket-pdf', compact('booking'));
        $pdf->getDomPDF()->set_option('isRemoteEnabled', true);

        $pdfPath = storage_path('app/public/tiket_' . $booking->id . '.pdf');
        $pdf->save($pdfPath);

        // Kirim ke WhatsApp via Fonnte
        $this->sendWhatsAppTicket($booking, $pdfPath);

        // Arahkan ke halaman sukses
        return redirect()->route('bookings.success')->with('booking_id', $booking->id);
    }

    /**
     * Halaman tiket live
     */
    public function showTicket($id)
    {
        $booking = Booking::with('flight')->findOrFail($id);
        return view('bookings.ticket-live', compact('booking'));
    }

    /**
     * Download PDF tiket
     */
    public function downloadPdf($id)
    {
        $booking = Booking::with('flight')->findOrFail($id);
        $pdf = Pdf::loadView('bookings.ticket-pdf', compact('booking'));
        $pdf->getDomPDF()->set_option('isRemoteEnabled', true);
        return $pdf->download('tiket_'.$booking->id.'.pdf');
    }

    /**
     * Riwayat pemesanan user
     */
    public function history()
    {
        $bookings = Booking::with('flight')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('bookings.history', compact('bookings'));
    }

    /**
     * Kirim tiket PDF ke WhatsApp via Fonnte
     */
    private function sendWhatsAppTicket(Booking $booking, string $pdfPath): void
    {
        $token  = 'Ca7uqCcYo8nkUcuw9Uvh'; // <- Ganti dengan token Fonnte kamu
        $target = preg_replace('/^0/', '62', $booking->whatsapp_number);
        $flight = $booking->flight;

        $message = "Assalamu’alaikum warahmatullahi wabarakatuh,\n"
    . "Halo Bapak/Ibu {$booking->passenger_name},\n\n"
    . "Terima kasih telah mempercayakan perjalanan Anda bersama kami.\n"
    . "Berikut adalah detail tiket pesawat Anda:\n\n"
    . "✈ Maskapai: {$booking->flight->airline}\n"
    . "🏙 Asal: {$booking->flight->origin}\n"
    . "🌇 Tujuan: {$booking->flight->destination}\n"
    . "🕒 Waktu Berangkat: " . date('d M Y H:i', strtotime($booking->flight->departure_time)) . "\n"
    . "🕓 Waktu Tiba: " . date('d M Y H:i', strtotime($booking->flight->arrival_time)) . "\n"
    . "💺 Nomor Kursi: {$booking->seat_number}\n\n"
    . "Tiket dalam format PDF telah dikirim bersama pesan ini.\n"
    . "Silakan diperiksa kembali sebelum keberangkatan Anda.\n\n"
    . "Terima kasih atas kepercayaannya.\n"
    . "Semoga perjalanan Anda menyenangkan dan penuh keberkahan. 🌤\n\n"
    . "Hormat kami,\nArifFlightZone\n\n";
    
        try {
            $filePath = storage_path('app/public/' . basename($pdfPath));

            if (!file_exists($filePath)) {
                \Log::error("File tiket tidak ditemukan: $filePath");
                return;
            }

            // Kirim PDF via Fonnte
            $response = Http::withHeaders([
                'Authorization' => $token,
            ])->attach(
                'file', file_get_contents($filePath), basename($filePath)
            )->asMultipart()->post('https://api.fonnte.com/send', [
                [
                    'name' => 'target',
                    'contents' => $target
                ],
                [
                    'name' => 'message',
                    'contents' => $message
                ],
            ]);

            if ($response->failed()) {
                \Log::error('Gagal kirim tiket ke WhatsApp: ' . $response->body());
            } else {
                \Log::info('Tiket berhasil dikirim ke ' . $target);
            }

        } catch (\Exception $e) {
            \Log::error('Error kirim WA: ' . $e->getMessage());
        }
    }
}
