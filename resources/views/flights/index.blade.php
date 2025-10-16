<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkyJet - Cari Penerbangan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #0066FF;
            --primary-light: #4D94FF;
            --secondary: #00C9B1;
            --accent: #FF6B35;
            --success: #00D27F;
            --warning: #FFB224;
            --dark: #0F172A;
            --light: #F8FAFC;
            --gray: #64748B;
            --light-gray: #E2E8F0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1.5rem;
        }

        /* Header Section */
        .page-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .logo-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-bottom: 1rem;
        }

        .logo {
            width: 50px;
            height: 50px;
            background: var(--primary);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }

        .logo i {
            font-size: 1.3rem;
        }

        .brand-name {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary);
        }

        .page-title {
            font-weight: 600;
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            color: var(--dark);
        }

        /* Search Card */
        .search-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            margin-bottom: 2rem;
            border-left: 4px solid var(--primary);
        }

        .search-title {
            font-weight: 600;
            margin-bottom: 1.5rem;
            text-align: center;
            font-size: 1.3rem;
            color: var(--dark);
        }

        .search-form .row {
            align-items: end;
        }

        .form-select {
            background: white;
            border: 1px solid var(--light-gray);
            border-radius: 8px;
            color: var(--dark);
            padding: 0.75rem 1rem;
            transition: all 0.2s ease;
        }

        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(0, 102, 255, 0.1);
            color: var(--dark);
        }

        .form-select option {
            background: white;
            color: var(--dark);
        }

        .search-btn {
            background: var(--primary);
            border: none;
            border-radius: 8px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            color: white;
            transition: all 0.2s ease;
        }

        .search-btn:hover {
            background: #0052cc;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 102, 255, 0.2);
        }

        /* Results Card */
        .results-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            border-left: 4px solid var(--success);
        }

        /* Table Styling */
        .flight-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
        }

        .flight-table thead {
            background: rgba(0, 102, 255, 0.05);
        }

        .flight-table th {
            padding: 1rem;
            font-weight: 600;
            color: var(--gray);
            border-bottom: 1px solid var(--light-gray);
            text-align: center;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .flight-table tbody tr {
            transition: all 0.2s ease;
            border-bottom: 1px solid var(--light-gray);
        }

        .flight-table tbody tr:hover {
            background: rgba(0, 102, 255, 0.02);
        }

        .flight-table td {
            padding: 1rem;
            text-align: center;
            vertical-align: middle;
            color: var(--dark);
            border-bottom: 1px solid var(--light-gray);
        }

        .airline-cell {
            font-weight: 600;
            color: var(--dark);
        }

        .price-cell {
            font-weight: 700;
            color: var(--success);
            font-size: 1.1rem;
        }

        .book-btn {
            background: transparent;
            border: 2px solid var(--primary);
            border-radius: 8px;
            padding: 0.5rem 1.5rem;
            color: var(--primary);
            font-weight: 600;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-block;
        }

        .book-btn:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 102, 255, 0.2);
        }

        /* Alert Styling */
        .alert-warning {
            background: rgba(255, 178, 36, 0.1);
            border: 1px solid rgba(255, 178, 36, 0.3);
            border-radius: 12px;
            color: var(--dark);
            padding: 2rem;
            text-align: center;
            margin: 2rem 0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 1.5rem 1rem;
            }
            
            .logo-container {
                flex-direction: column;
                gap: 0.8rem;
            }
            
            .brand-name {
                font-size: 1.5rem;
            }
            
            .page-title {
                font-size: 1.3rem;
            }
            
            .search-card {
                padding: 1.5rem;
            }
            
            .results-card {
                padding: 1.5rem;
            }
            
            .flight-table {
                font-size: 0.9rem;
            }
            
            .flight-table th,
            .flight-table td {
                padding: 0.8rem 0.5rem;
            }
        }

        @media (max-width: 576px) {
            .search-form .row {
                gap: 1rem;
            }
            
            .search-form .col-md-4,
            .search-form .col-md-2 {
                width: 100%;
            }
            
            .book-btn {
                padding: 0.4rem 1rem;
                font-size: 0.9rem;
            }
            
            .flight-table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="page-header">
            <div class="logo-container">
                <div class="logo">
                    <i class="fas fa-plane"></i>
                </div>
                <div class="brand-name">SkyJet</div>
            </div>
            <h1 class="page-title">Cari Penerbangan</h1>
        </div>

        <!-- Search Card -->
        <div class="search-card">
            <h3 class="search-title">Cari Penerbangan</h3>
            <form method="GET" action="{{ route('flights.index') }}" class="search-form">
                <div class="row g-3 justify-content-center">
                    <div class="col-md-4">
                        <select name="origin" class="form-select">
                            <option value="">-- Pilih Asal --</option>
                            @foreach ($origins as $origin)
                                <option value="{{ $origin }}" {{ request('origin') == $origin ? 'selected' : '' }}>
                                    {{ $origin }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <select name="destination" class="form-select">
                            <option value="">-- Pilih Tujuan --</option>
                            @foreach ($destinations as $destination)
                                <option value="{{ $destination }}" {{ request('destination') == $destination ? 'selected' : '' }}>
                                    {{ $destination }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button class="btn search-btn w-100 fw-bold">
                            <i class="fas fa-search me-2"></i>Cari
                        </button>
                    </div>
                </div>
            </form>
        </div>

        @if($flights->isEmpty())
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle me-2"></i>
                Tidak ada penerbangan ditemukan
            </div>
        @else
        <!-- Results Card -->
        <div class="results-card">
            <div class="table-responsive">
                <table class="flight-table">
                    <thead>
                        <tr>
                            <th>Maskapai</th>
                            <th>Asal</th>
                            <th>Tujuan</th>
                            <th>Berangkat</th>
                            <th>Tiba</th>
                            <th>Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($flights as $flight)
                            <tr>
                                <td class="airline-cell">{{ $flight->airline }}</td>
                                <td>{{ $flight->origin }}</td>
                                <td>{{ $flight->destination }}</td>
                                <td>{{ date('H:i', strtotime($flight->departure_time)) }}</td>
                                <td>{{ date('H:i', strtotime($flight->arrival_time)) }}</td>
                                <td class="price-cell">Rp {{ number_format($flight->price, 0, ',', '.') }}</td>
                                <td>
                                    <a href="{{ route('bookings.create', $flight->id) }}" class="book-btn">
                                        <i class="fas fa-ticket-alt me-1"></i>Pesan
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>