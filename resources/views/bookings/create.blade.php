<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkyJet - Form Pemesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #0066FF;
            --primary-light: #4D94FF;
            --secondary: #00C9B1;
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
            max-width: 800px;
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

        .brand-name {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary);
        }

        .page-title {
            font-weight: 600;
            font-size: 1.5rem;
            color: var(--dark);
        }

        /* Flight Info Card */
        .flight-info-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            border-left: 4px solid var(--primary);
        }

        .flight-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            flex-wrap: wrap;
        }

        .airline-name {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--dark);
        }

        .flight-price {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--primary);
        }

        .flight-route {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1rem;
        }

        .route-dot {
            width: 10px;
            height: 10px;
            background: var(--primary);
            border-radius: 50%;
        }

        .route-line {
            flex: 1;
            height: 2px;
            background: var(--light-gray);
            margin: 0 1rem;
            position: relative;
        }

        .route-line::after {
            content: '✈️';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 1rem;
            background: white;
            padding: 0 5px;
        }

        .route-info {
            text-align: center;
            flex: 1;
        }

        .city-name {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.3rem;
        }

        .time-display {
            font-size: 0.9rem;
            color: var(--gray);
        }

        /* Booking Form Card */
        .booking-form-card {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            border-left: 4px solid var(--secondary);
        }

        .form-title {
            font-weight: 600;
            margin-bottom: 1.5rem;
            font-size: 1.3rem;
            color: var(--dark);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            font-weight: 500;
            margin-bottom: 0.5rem;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-label i {
            color: var(--primary);
            width: 20px;
        }

        .form-control {
            background: white;
            border: 1px solid var(--light-gray);
            border-radius: 8px;
            color: var(--dark);
            padding: 0.8rem 1rem;
            transition: all 0.2s ease;
            font-size: 1rem;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(0, 102, 255, 0.1);
            color: var(--dark);
        }

        .form-control::placeholder {
            color: var(--gray);
        }

        .submit-btn {
            background: var(--primary);
            border: none;
            border-radius: 8px;
            padding: 1rem 2rem;
            font-weight: 600;
            color: white;
            transition: all 0.2s ease;
            width: 100%;
            font-size: 1rem;
            margin-top: 0.5rem;
        }

        .submit-btn:hover {
            background: #0052cc;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 102, 255, 0.2);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .submit-btn i {
            margin-right: 0.5rem;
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
            
            .flight-info-card,
            .booking-form-card {
                padding: 1.2rem;
            }
            
            .flight-header {
                flex-direction: column;
                gap: 0.8rem;
                text-align: center;
            }
            
            .flight-route {
                flex-direction: column;
                gap: 1rem;
            }
            
            .route-line {
                width: 2px;
                height: 40px;
                margin: 0.5rem 0;
            }
            
            .route-line::after {
                transform: translate(-50%, -50%) rotate(90deg);
            }
        }

        @media (max-width: 576px) {
            .booking-form-card {
                padding: 1.5rem 1rem;
            }
            
            .form-control {
                padding: 0.7rem 0.9rem;
            }
            
            .submit-btn {
                padding: 0.9rem 1.5rem;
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
            <h1 class="page-title">Form Pemesanan Tiket</h1>
        </div>

        <!-- Flight Information -->
        <div class="flight-info-card">
            <div class="flight-header">
                <div class="airline-name">{{ $flight->airline }}</div>
                <div class="flight-price">Rp {{ number_format($flight->price, 0, ',', '.') }}</div>
            </div>
            
            <div class="flight-route">
                <div class="route-info">
                    <div class="city-name">{{ $flight->origin }}</div>
                    <div class="time-display">{{ date('H:i', strtotime($flight->departure_time)) }}</div>
                </div>
                
                <div class="route-dot"></div>
                <div class="route-line"></div>
                <div class="route-dot"></div>
                
                <div class="route-info">
                    <div class="city-name">{{ $flight->destination }}</div>
                    <div class="time-display">{{ date('H:i', strtotime($flight->arrival_time)) }}</div>
                </div>
            </div>
        </div>

        <!-- Booking Form -->
        <div class="booking-form-card">
            <h3 class="form-title">Data Penumpang</h3>
            
            <form action="{{ route('bookings.store', $flight->id) }}" method="POST">
                @csrf

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-user"></i>
                        Nama Penumpang
                    </label>
                    <input type="text" name="passenger_name" class="form-control" placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-envelope"></i>
                        Email
                    </label>
                    <input type="email" name="passenger_email" class="form-control" placeholder="email@contoh.com" required>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-phone"></i>
                        Nomor Telepon
                    </label>
                    <input type="text" name="passenger_phone" class="form-control" placeholder="081234567890" required>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fab fa-whatsapp"></i>
                        Nomor WhatsApp
                    </label>
                    <input type="text" name="whatsapp_number" class="form-control" value="08" placeholder="08/62" required>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-chair"></i>
                        Nomor Kursi
                    </label>
                    <input type="text" name="seat_number" class="form-control" placeholder="Contoh: 12A" required>
                </div>

                <button type="submit" class="submit-btn">
                    <i class="fas fa-credit-card"></i>
                    Lanjut Pembayaran
                </button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Form validation enhancement
        document.addEventListener('DOMContentLoaded', function() {
            // WhatsApp number formatting
            const whatsappInput = document.querySelector('input[name="whatsapp_number"]');
            whatsappInput.addEventListener('input', function() {
                // Remove any non-digit characters
                this.value = this.value.replace(/\D/g, '');
                
                // Ensure it starts with 08
                if (!this.value.startsWith('08')) {
                    this.value = '08' + this.value.replace(/^08/, '');
                }
                
                // Limit to 13 characters
                if (this.value.length > 13) {
                    this.value = this.value.slice(0, 13);
                }
            });

            // Seat number formatting
            const seatInput = document.querySelector('input[name="seat_number"]');
            seatInput.addEventListener('input', function() {
                // Convert to uppercase and remove special characters
                this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
            });
        });
    </script>
</body>
</html>