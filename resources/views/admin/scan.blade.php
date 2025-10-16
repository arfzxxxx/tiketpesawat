@extends('layouts.app')

@section('title','Scan QR Check-In')

@section('content')
<div class="container py-4">
    <h3 class="mb-3">📷 Scan QR Code Tiket Penumpang</h3>

    {{-- Kamera --}}
    <div class="card mb-3">
        <div class="card-body">
            <div id="reader" style="width: 480px; max-width: 100%; margin:auto;"></div>
            <div class="small text-muted mt-2 text-center">
                Tips: Pastikan pencahayaan cukup, QR memenuhi kotak, dan gerakkan perlahan.
            </div>
        </div>
    </div>

    {{-- Status + Hasil --}}
    <div class="card">
        <div class="card-header fw-semibold">Hasil</div>
        <div class="card-body">
            <div id="scan-info" class="text-muted">Arahkan kamera ke QR pada tiket.</div>
            <div id="scan-result" class="mt-3" style="display:none;"></div>
        </div>
    </div>
</div>

<meta name="csrf-token" content="{{ csrf_token() }}">

{{-- Tambahkan tag audio --}}
<audio id="successSound" src="{{ asset('sounds/berhasil.mp3') }}"></audio>

{{-- Library html5-qrcode --}}
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const resultEl = document.getElementById('scan-result');
    const infoEl   = document.getElementById('scan-info');
    const csrf     = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const successSound = document.getElementById('successSound');

    let isProcessing = false;
    let lastDecoded = '';
    let lastTs = 0;

    function showInfo(text, type = 'muted') {
        infoEl.className = type === 'error' ? 'text-danger'
                        : type === 'success' ? 'text-success'
                        : 'text-muted';
        infoEl.textContent = text;
    }

    function renderResult(data) {
        resultEl.style.display = 'block';
        resultEl.innerHTML = `
            <div class="row g-3">
              <div class="col-md-6">
                  <div class="border rounded p-3">
                    <div class="fw-semibold mb-2">Data Penumpang</div>
                    <div>Nama: <strong>${data.passenger_name}</strong></div>
                    <div>Email: ${data.passenger_email}</div>
                    <div>Telepon: ${data.passenger_phone}</div>
                    <div>Kursi: <strong>${data.seat_number}</strong></div>
                    <div>Kode Booking: <strong>${data.booking_code}</strong></div>
                    <div>Status Check-in: <span class="badge ${data.checkin_status==='checked_in'?'bg-success':'bg-secondary'}">${data.checkin_status}</span></div>
                    ${ data.checkin_at ? `<div>Waktu Check-in: ${data.checkin_at}</div>` : '' }
                  </div>
              </div>
              <div class="col-md-6">
                  <div class="border rounded p-3">
                    <div class="fw-semibold mb-2">Detail Penerbangan</div>
                    <div>Maskapai: <strong>${data.airline}</strong></div>
                    <div>Asal: ${data.origin}</div>
                    <div>Tujuan: ${data.destination}</div>
                    <div>Berangkat: ${data.departure_time}</div>
                    <div>Tiba: ${data.arrival_time}</div>
                  </div>
              </div>
            </div>
        `;
    }

    function extractBookingCode(decodedText) {
        try {
            const url = new URL(decodedText);
            const codeFromParam = url.searchParams.get('booking_code');
            if (codeFromParam) return codeFromParam;

            const tkt = decodedText.match(/TKT-[A-Z0-9]+/i);
            if (tkt) return tkt[0];
        } catch(e) {}

        if (/^TKT-[A-Z0-9]+$/i.test(decodedText)) return decodedText;
        return decodedText.trim();
    }

    function onScanSuccess(decodedText) {
        const now = Date.now();
        if (decodedText === lastDecoded && (now - lastTs) < 2000) return;
        lastDecoded = decodedText; lastTs = now;

        if (isProcessing) return;
        isProcessing = true;

        const bookingCode = extractBookingCode(decodedText);
        showInfo('Memverifikasi tiket ...');

        fetch("{{ route('admin.check') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrf
            },
            body: JSON.stringify({ booking_code: bookingCode })
        })
        .then(res => res.json().then(j => ({ok: res.ok, status: res.status, body: j})))
        .then(({ok, body}) => {
            if (!ok) {
                showInfo(body?.message || 'Terjadi kesalahan saat verifikasi.', 'error');
                isProcessing = false;
                return;
            }

            if (body.status === 'ok') {
                // 🔊 Play suara berhasil
                successSound.currentTime = 0;
                successSound.play().catch(err => console.warn('Autoplay blocked:', err));

                showInfo(body.message, 'success');
                renderResult(body.data);
            } else if (body.status === 'unpaid') {
                showInfo('Tiket belum dibayar. '+body.message, 'error');
                resultEl.style.display = 'block';
                resultEl.innerHTML = `
                    <div class="alert alert-warning">
                      Kode: <strong>${body.data.booking_code}</strong> — Penumpang: ${body.data.passenger}
                    </div>`;
            } else if (body.status === 'not_found') {
                showInfo(body.message, 'error');
            } else {
                showInfo('Status tidak dikenali.', 'error');
            }

            setTimeout(() => { isProcessing = false; }, 1000);
        })
        .catch(err => {
            console.error(err);
            showInfo('Gagal memproses. Periksa koneksi / izin kamera.', 'error');
            isProcessing = false;
        });
    }

    function onScanFailure(error) {}

    // Inisialisasi scanner
    const html5QrcodeScanner = new Html5QrcodeScanner("reader", {
        fps: 12,
        qrbox: { width: 260, height: 260 },
        rememberLastUsedCamera: true,
        showTorchButtonIfSupported: true,
        showZoomSliderIfSupported: true,
        experimentalFeatures: { useBarCodeDetectorIfSupported: true },
        formatsToSupport: [ Html5QrcodeSupportedFormats.QR_CODE ],
    }, false);

    html5QrcodeScanner.render(onScanSuccess, onScanFailure);
});
</script>
@endsection
