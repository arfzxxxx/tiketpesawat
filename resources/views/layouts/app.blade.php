<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Tiket Pesawat' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        body {
            background: linear-gradient(120deg, #f0f9ff, #cbebff);
            font-family: "Poppins", sans-serif;
        }
        .navbar {
            background-color: #0d6efd !important;
        }
        .navbar-brand, .nav-link, .dropdown-item {
            color: white !important;
        }
        .card {
            border: none;
            border-radius: 15px;
        }
        .btn-primary {
            border-radius: 8px;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('flights.index') }}">✈️ Tiket Pesawat</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a></li>
                <li class="nav-item"><a href="{{ route('flights.index') }}" class="nav-link">Daftar Penerbangan</a></li>
                <li class="nav-item"><a href="{{ route('bookings.history') }}" class="nav-link">Riwayat</a></li>

            </ul>
        </div>
    </div>
</nav>

<main class="py-5">
    @yield('content')
</main>

<footer class="text-center py-3 bg-white border-top">
    <p class="text-muted small mb-0">© {{ date('Y') }} TiketPesawatApp by Kamu</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
