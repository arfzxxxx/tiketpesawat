<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkyJet - Pembayaran Tiket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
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
            --gradient-primary: linear-gradient(135deg, #0066FF 0%, #00C9B1 100%);
            --gradient-secondary: linear-gradient(135deg, #FF6B35 0%, #FFB224 100%);
            --gradient-success: linear-gradient(135deg, #00D27F 0%, #00C9B1 100%);
            --gradient-bg: linear-gradient(135deg, #0F172A 0%, #1E293B 50%, #334155 100%);
            --gradient-card: linear-gradient(135deg, rgba(255,255,255,0.08) 0%, rgba(255,255,255,0.03) 100%);
            --shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
            --shadow-lg: 0 20px 40px rgba(0, 0, 0, 0.15);
            --glow-blue: 0 0 30px rgba(0, 102, 255, 0.3);
            --glow-green: 0 0 30px rgba(0, 201, 177, 0.3);
            --glow-success: 0 0 30px rgba(0, 210, 127, 0.4);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--gradient-bg);
            background-attachment: fixed;
            min-height: 100vh;
            color: white;
            overflow-x: hidden;
            position: relative;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 80%, rgba(0, 102, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(0, 201, 177, 0.1) 0%, transparent 50%);
            z-index: -1;
            animation: backgroundShift 20s ease-in-out infinite;
        }

        .container {
            max-width: 700px;
            margin: 0 auto;
            padding: 2rem 1.5rem;
            position: relative;
            z-index: 1;
        }

        /* Header Section */
        .page-header {
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
            opacity: 0;
            transform: translateY(30px);
            animation: smoothFadeUp 1.2s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
        }

        .logo-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-bottom: 1.5rem;
        }

        .logo {
            width: 60px;
            height: 60px;
            background: var(--gradient-primary);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--glow-blue);
            position: relative;
            overflow: hidden;
            opacity: 0;
            transform: scale(0.8) rotate(-180deg);
            animation: logoEntrance 1s cubic-bezier(0.34, 1.56, 0.64, 1) 0.3s forwards;
        }

        .logo::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.3), transparent);
            animation: logoShine 3s ease-in-out infinite;
        }

        .logo i {
            font-size: 1.5rem;
            color: white;
            z-index: 2;
        }

        .brand-name {
            font-size: 2.2rem;
            font-weight: 800;
            background: linear-gradient(135deg, #FFFFFF, #B3D9FF);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            opacity: 0;
            transform: translateX(-30px);
            animation: smoothFadeRight 1s cubic-bezier(0.25, 0.46, 0.45, 0.94) 0.5s forwards;
        }

        .page-title {
            font-weight: 700;
            font-size: 2.2rem;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #FFFFFF, #B3D9FF);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            opacity: 0;
            transform: translateY(20px);
            animation: smoothFadeUp 1s cubic-bezier(0.25, 0.46, 0.45, 0.94) 0.7s forwards;
        }

        /* Payment Card */
        .payment-card {
            background: var(--gradient-card);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            padding: 3rem;
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
            opacity: 0;
            transform: translateY(40px);
            animation: smoothFadeUp 1s cubic-bezier(0.25, 0.46, 0.45, 0.94) 0.9s forwards;
        }

        .payment-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--gradient-success);
            transform: scaleX(0);
            transform-origin: left;
            animation: lineExpand 1.2s cubic-bezier(0.23, 1, 0.32, 1) 1s forwards;
        }

        .payment-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .payment-icon {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            display: inline-block;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .payment-title {
            font-weight: 700;
            font-size: 1.8rem;
            background: linear-gradient(135deg, #FFFFFF, #4D94FF);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        /* Booking Details */
        .booking-details {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2.5rem;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .detail-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.8rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .detail-item:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-weight: 600;
            color: rgba(255, 255, 255, 0.8);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .detail-label i {
            color: var(--primary-light);
            width: 20px;
        }

        .detail-value {
            font-weight: 600;
            color: white;
        }

        .price-value {
            font-size: 1.3rem;
            font-weight: 800;
            background: linear-gradient(135deg, #00D27F, #00C9B1);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        /* Flight Route Visualization */
        .flight-route {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 2rem 0;
            padding: 1.5rem;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 12px;
            position: relative;
        }

        .route-dot {
            width: 14px;
            height: 14px;
            background: var(--primary);
            border-radius: 50%;
            position: relative;
            z-index: 2;
        }

        .route-dot.origin {
            background: var(--success);
        }

        .route-dot.destination {
            background: var(--accent);
        }

        .route-line {
            flex: 1;
            height: 3px;
            background: linear-gradient(90deg, var(--success), var(--accent));
            margin: 0 1rem;
            position: relative;
        }

        .route-line::after {
            content: '✈️';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 1.4rem;
            background: var(--dark);
            padding: 0 0.5rem;
        }

        .route-info {
            text-align: center;
            flex: 1;
        }

        .city-name {
            font-size: 1.2rem;
            font-weight: 700;
            color: white;
            margin-bottom: 0.5rem;
        }

        .time-display {
            font-size: 1rem;
            color: rgba(255, 255, 255, 0.7);
        }

        /* Payment Form */
        .payment-form {
            margin-top: 2rem;
        }

        .simulation-alert {
            background: rgba(0, 210, 127, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(0, 210, 127, 0.3);
            border-radius: 16px;
            padding: 1.5rem;
            text-align: center;
            margin-bottom: 2rem;
            color: rgba(255, 255, 255, 0.9);
        }

        .simulation-alert i {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            display: block;
            color: var(--success);
        }

        .payment-btn {
            background: var(--gradient-success);
            border: none;
            border-radius: 14px;
            padding: 1.2rem 2rem;
            font-weight: 700;
            color: white;
            transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
            box-shadow: 0 12px 30px rgba(0, 210, 127, 0.3);
            position: relative;
            overflow: hidden;
            width: 100%;
            font-size: 1.2rem;
        }

        .payment-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 18px 40px rgba(0, 210, 127, 0.4), var(--glow-success);
        }

        .payment-btn:active {
            transform: translateY(-1px);
        }

        .payment-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.6s ease;
        }

        .payment-btn:hover::before {
            left: 100%;
        }

        .payment-btn i {
            margin-right: 0.8rem;
        }

        /* Floating elements */
        .floating-elements {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
        }

        .floating-element {
            position: absolute;
            font-size: 3rem;
            opacity: 0.03;
            z-index: 0;
            animation: smoothFloat 8s ease-in-out infinite;
        }

        .plane-1 {
            top: 15%;
            right: 8%;
            animation-delay: 0s;
        }

        .plane-2 {
            bottom: 20%;
            left: 6%;
            animation-delay: 2s;
        }

        .cloud {
            position: absolute;
            font-size: 2.5rem;
            opacity: 0.02;
            animation: smoothFloat 12s ease-in-out infinite;
        }

        .cloud-1 {
            top: 25%;
            left: 5%;
            animation-delay: 1s;
        }

        .cloud-2 {
            bottom: 30%;
            right: 5%;
            animation-delay: 3s;
        }

        /* Keyframes */
        @keyframes smoothFadeUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes smoothFadeRight {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes logoEntrance {
            to {
                opacity: 1;
                transform: scale(1) rotate(0deg);
            }
        }

        @keyframes backgroundShift {
            0%, 100% { transform: scale(1) rotate(0deg); }
            50% { transform: scale(1.02) rotate(0.5deg); }
        }

        @keyframes logoShine {
            0% { transform: translateX(-100%) rotate(45deg); }
            100% { transform: translateX(100%) rotate(45deg); }
        }

        @keyframes smoothFloat {
            0%, 100% { 
                transform: translateY(0px) translateX(0px) rotate(0deg); 
            }
            33% { 
                transform: translateY(-15px) translateX(8px) rotate(2deg); 
            }
            66% { 
                transform: translateY(-8px) translateX(4px) rotate(-1deg); 
            }
        }

        @keyframes lineExpand {
            to {
                transform: scaleX(1);
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 1.5rem 1rem;
            }
            
            .logo-container {
                flex-direction: column;
                gap: 1rem;
            }
            
            .brand-name {
                font-size: 1.8rem;
            }
            
            .page-title {
                font-size: 1.6rem;
            }
            
            .payment-card {
                padding: 2rem 1.5rem;
            }
            
            .booking-details {
                padding: 1.5rem;
            }
            
            .detail-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.3rem;
            }
            
            .flight-route {
                flex-direction: column;
                gap: 1rem;
            }
            
            .route-line {
                width: 3px;
                height: 60px;
                margin: 0.5rem 0;
            }
            
            .route-line::after {
                left: 50%;
                top: 50%;
                transform: translate(-50%, -50%) rotate(90deg);
            }
        }

        @media (max-width: 576px) {
            .payment-card {
                padding: 1.5rem 1rem;
            }
            
            .payment-btn {
                padding: 1rem 1.5rem;
                font-size: 1.1rem;
            }
            
            .simulation-alert {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Floating Elements -->
    <div class="floating-elements">
        <i class="fas fa-plane floating-element plane-1"></i>
        <i class="fas fa-plane floating-element plane-2"></i>
        <i class="fas fa-cloud cloud cloud-1"></i>
        <i class="fas fa-cloud cloud cloud-2"></i>
    </div>

    <div class="container">
        <!-- Header -->
        <div class="page-header">
            <div class="logo-container">
                <div class="logo">
                    <i class="fas fa-plane"></i>
                </div>
                <div class="brand-name">SkyJet</div>
            </div>
            <h1 class="page-title">Pembayaran Tiket</h1>
        </div>

        <!-- Payment Card -->
        <div class="payment-card">
            <div class="payment-header">
                <div class="payment-icon">
                    <i class="fas fa-credit-card"></i>
                </div>
                <h2 class="payment-title">💳 Pembayaran Tiket Pesawat</h2>
            </div>

            <!-- Booking Details -->
            <div class="booking-details">
                <div class="detail-item">
                    <span class="detail-label">
                        <i class="fas fa-user"></i>
                        Nama Penumpang
                    </span>
                    <span class="detail-value">{{ $booking->passenger_name }}</span>
                </div>
                
                <div class="detail-item">
                    <span class="detail-label">
                        <i class="fas fa-plane"></i>
                        Maskapai
                    </span>
                    <span class="detail-value">{{ $booking->flight->airline }}</span>
                </div>
                
                <div class="detail-item">
                    <span class="detail-label">
                        <i class="fas fa-chair"></i>
                        Nomor Kursi
                    </span>
                    <span class="detail-value">{{ $booking->seat_number }}</span>
                </div>

                <!-- Flight Route -->
                <div class="flight-route">
                    <div class="route-info">
                        <div class="city-name">{{ $booking->flight->origin }}</div>
                        <div class="time-display">{{ date('H:i', strtotime($booking->flight->departure_time)) }}</div>
                    </div>
                    
                    <div class="route-dot origin"></div>
                    <div class="route-line"></div>
                    <div class="route-dot destination"></div>
                    
                    <div class="route-info">
                        <div class="city-name">{{ $booking->flight->destination }}</div>
                        <div class="time-display">{{ date('H:i', strtotime($booking->flight->arrival_time)) }}</div>
                    </div>
                </div>

                <div class="detail-item">
                    <span class="detail-label">
                        <i class="fas fa-tag"></i>
                        Total Pembayaran
                    </span>
                    <span class="detail-value price-value">Rp {{ number_format($booking->flight->price, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Payment Form -->
            <div class="payment-form">
                <form method="POST" action="{{ route('bookings.processPayment', $booking->id) }}">
                    @csrf
                    
                    <div class="simulation-alert">
                        <i class="fas fa-info-circle"></i>
                        <strong>Simulasi Pembayaran</strong><br>
                        Ini hanya simulasi pembayaran. Klik tombol di bawah untuk menyelesaikan transaksi.
                    </div>
                    
                    <button type="submit" class="payment-btn">
                        <i class="fas fa-lock"></i>
                        💰 Bayar Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Enhanced payment page interactions
        document.addEventListener('DOMContentLoaded', function() {
            // Add loading state to payment button
            const paymentBtn = document.querySelector('.payment-btn');
            const form = document.querySelector('form');
            
            form.addEventListener('submit', function(e) {
                // Add loading animation
                paymentBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses Pembayaran...';
                paymentBtn.disabled = true;
                
                // Simulate processing delay
                setTimeout(() => {
                    paymentBtn.innerHTML = '<i class="fas fa-check"></i> Pembayaran Berhasil!';
                    paymentBtn.style.background = 'var(--gradient-success)';
                }, 2000);
            });

            // Add parallax effect for floating elements
            window.addEventListener('scroll', function() {
                const scrolled = window.scrollY;
                const speed = 0.3;
                const floatingElements = document.querySelectorAll('.floating-element, .cloud');
                
                floatingElements.forEach(element => {
                    const elementSpeed = speed * (1 + Math.random() * 0.5);
                    const yPos = -(scrolled * elementSpeed);
                    element.style.transform = `translateY(${yPos}px) ${element.style.transform.split(' ').slice(1).join(' ')}`;
                });
            });

            // Add pulse animation to payment button
            setInterval(() => {
                paymentBtn.classList.add('animate__animated', 'animate__pulse');
                setTimeout(() => {
                    paymentBtn.classList.remove('animate__animated', 'animate__pulse');
                }, 1000);
            }, 3000);
        });
    </script>
</body>
</html>