@extends('layouts.app')

@section('title', 'Scan QR Tiket (Simple)')

@section('content')
<div class="container py-4">

    <h3 class="mb-3">📸 Scan QR Tiket</h3>
    <p class="text-muted">Arahkan kamera ke QR pada tiket. Kamera akan menyala otomatis.</p>

    {{-- Area kamera --}}
    <div id="reader" style="max-width:640px"></div>

    {{-- Hasil --}}
    <div id="resultBox" class="card mt-4 d-none">
        <div class="card-header fw-semibold">Hasil Pembacaan</div>
        <div class="card-body">
            <div id="alertBox" class="alert d-none" role="alert"></div>

            <div id="dataBox" class="row g-3 d-none">
                <div class="col-md-6">
                    <div class="border rounded p-3 h-100">
                        <h6 class="fw-bold mb-2">Data Penumpang</h6>
                        <div>Nama: <span id="b_name"></span></div>
                        <div>Email: <span id="b_email"></span></div>
                        <div>Telepon: <span id="b_phone"></span></div>
                        <div>WhatsApp: <span id="b_wa"></span></div>
                        <div>Kursi: <span id="b_seat"></span></div>
                        <div>Status Bayar: <span id="b_pay"></span></div>
                        <div>Status Check-in: <span id="b_checkin"></span></div>
                        <div>Waktu Check-in: <span id="b_checkin_at"></span></div>
                        <div class="mt-2">Kode Booking: <span id="b_code" class="fw-bold"></span></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="border rounded p-3 h-100">
                        <h6 class="fw-bold mb-2">Detail Penerbangan</h6>
                        <div>Maskapai: <span id="f_airline"></span></div>
                        <div>Asal: <span id="f_origin"></span></div>
                        <div>Tujuan: <span id="f_dest"></span></div>
                        <div>Berangkat: <span id="f_dep"></span></div>
                        <div>Tiba: <span id="f_arr"></span></div>
                        <div>Harga: Rp <span id="f_price"></span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
{{-- 1) cdn html5-qrcode --}}
<script src="https://unpkg.com/html5-qrcode@2.3.10/html5-qrcode.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const readerId = "reader";
    const alertBox = document.getElementById('alertBox');
    const resultBox = document.getElementById('resultBox');
    const dataBox   = document.getElementById('dataBox');

    function showAlert(type, message) {
        alertBox.className = 'alert alert-' + type;
        alertBox.textContent = message;
        alertBox.classList.remove('d-none');
        resultBox.classList.remove('d-none');
    }
    function clearAlert() {
        alertBox.className = 'alert d-none';
        alertBox.textContent = '';
    }
    function showData(d) {
        // isi data
        document.getElementById('b_name').textContent       = d.booking.passenger_name;
        document.getElementById('b_email').textContent      = d.booking.passenger_email;
        document.getElementById('b_phone').textContent      = d.booking.passenger_phone;
        document.getElementById('b_wa').textContent         = d.booking.whatsapp_number;
        document.getElementById('b_seat').textContent       = d.booking.seat_number;
        document.getElementById('b_pay').textContent        = d.booking.payment_status;
        document.getElementById('b_checkin').textContent    = d.booking.checkin_status;
        document.getElementById('b_checkin_at').textContent = d.booking.checkin_at ?? '-';
        document.getElementById('b_code').textContent       = d.booking.booking_code;

        document.getElementById('f_airline').textContent    = d.booking.flight.airline;
        document.getElementById('f_origin').textContent     = d.booking.flight.origin;
        document.getElementById('f_dest').textContent       = d.booking.flight.destination;
        document.getElementById('f_dep').textContent        = d.booking.flight.departure_time;
        document.getElementById('f_arr').textContent        = d.booking.flight.arrival_time;
        document.getElementById('f_price').textContent      = d.booking.flight.price;

        resultBox.classList.remove('d-none');
        dataBox.classList.remove('d-none');
    }

    // 2) init scanner (kamera otomatis environment/back kalau ada)
    const html5QrCode = new Html5Qrcode(readerId);
    const config = { fps: 10, qrbox: 300 };

    function onSuccess(decodedText, decodedResult) {
        // hentikan sementara agar tidak baca berkali-kali
        html5QrCode.pause(true);
        clearAlert();
        showAlert('info', 'Membaca QR: ' + decodedText + ' …');

        fetch("{{ route('admin.check') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ code: decodedText })
        })
        .then(r => r.json())
        .then(d => {
            if (d.status === 'success') {
                clearAlert();
                showAlert('success', 'Berhasil! Data tiket ditemukan & ditampilkan di bawah.');
                showData(d);
            } else {
                showAlert('danger', d.message || 'Gagal memproses QR.');
            }
        })
        .catch(e => {
            console.error(e);
            showAlert('danger', 'Terjadi error saat memproses QR.');
        })
        .finally(() => {
            // lanjutkan kamera lagi supaya bisa scan tiket lain
            html5QrCode.resume();
        });
    }

    function onFail(err) {
        // kosongkan log agar gak noisy
        // console.warn(err);
    }

    // Coba pakai kamera belakang (environment) dulu
    Html5Qrcode.getCameras().then(devices => {
        if (devices && devices.length) {
            const backCam = devices.find(d => /back|rear|environment/i.test(d.label));
            const camId = backCam ? backCam.id : devices[0].id;

            html5QrCode.start(
                { deviceId: { exact: camId } },
                config,
                onSuccess,
                onFail
            ).catch(err => {
                console.error('start error', err);
                showAlert('danger', 'Gagal menyalakan kamera. Periksa izin kamera di browser/OS.');
            });
        } else {
            showAlert('warning', 'Tidak ada kamera terdeteksi.');
        }
    }).catch(err => {
        console.error('getCameras error', err);
        showAlert('danger', 'Gagal akses kamera. Izin kamera mungkin diblokir.');
    });
});
</script>
@endpush
