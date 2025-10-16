<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkyJet - Flight Dashboard</title>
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

        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem 1.5rem;
        }

        /* Header */
        .dashboard-header {
            text-align: center;
            margin-bottom: 3rem;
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
            background: var(--primary);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }

        .logo i {
            font-size: 1.5rem;
        }

        .brand-name {
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--primary);
        }

        .dashboard-header h2 {
            font-weight: 600;
            font-size: 1.8rem;
            margin-bottom: 1rem;
            color: var(--dark);
        }

        .tagline {
            font-size: 1rem;
            color: var(--gray);
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.6;
        }

        /* Stats Cards */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .stats-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            border-left: 4px solid var(--primary);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }

        .stats-card:nth-child(2) {
            border-left-color: var(--success);
        }

        .stats-card:nth-child(3) {
            border-left-color: var(--warning);
        }

        .card-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            background: rgba(0, 102, 255, 0.1);
            color: var(--primary);
        }

        .stats-card:nth-child(2) .card-icon {
            background: rgba(0, 210, 127, 0.1);
            color: var(--success);
        }

        .stats-card:nth-child(3) .card-icon {
            background: rgba(255, 178, 36, 0.1);
            color: var(--warning);
        }

        .card-icon i {
            font-size: 1.5rem;
        }

        .stats-card h5 {
            font-weight: 600;
            margin-bottom: 1rem;
            font-size: 1rem;
            color: var(--gray);
        }

        .stats-card .number {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 1rem 0;
            color: var(--dark);
        }

        .stats-card p {
            color: var(--gray);
            font-size: 0.9rem;
        }

        /* Quick Actions */
        .quick-actions {
            background: white;
            border-radius: 16px;
            padding: 2.5rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            border-left: 4px solid var(--primary);
            margin-bottom: 2rem;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            text-align: center;
            margin-bottom: 2rem;
            color: var(--dark);
        }

        .action-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .action-card {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
            transition: all 0.2s ease;
            border: 1px solid var(--light-gray);
            text-decoration: none;
            color: var(--dark);
        }

        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            border-color: var(--primary);
            color: var(--dark);
            text-decoration: none;
        }

        .action-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            background: var(--primary);
            color: white;
        }

        .action-card:nth-child(2) .action-icon {
            background: var(--success);
        }

        .action-card:nth-child(3) .action-icon {
            background: var(--accent);
        }

        .action-icon i {
            font-size: 1.5rem;
        }

        .action-card h4 {
            font-weight: 600;
            margin-bottom: 1rem;
            font-size: 1.2rem;
        }

        .action-card p {
            color: var(--gray);
            font-size: 0.9rem;
            line-height: 1.5;
        }

        /* Footer */
        .dashboard-footer {
            text-align: center;
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid var(--light-gray);
            color: var(--gray);
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .stats-container {
                grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            }
        }

        @media (max-width: 992px) {
            .action-grid {
                grid-template-columns: 1fr;
                max-width: 400px;
                margin: 0 auto;
            }
            
            .brand-name {
                font-size: 1.8rem;
            }
            
            .dashboard-header h2 {
                font-size: 1.5rem;
            }
        }

        @media (max-width: 768px) {
            .dashboard-container {
                padding: 1.5rem 1rem;
            }
            
            .logo-container {
                flex-direction: column;
                gap: 1rem;
            }
            
            .brand-name {
                font-size: 1.6rem;
            }
            
            .dashboard-header h2 {
                font-size: 1.3rem;
            }
            
            .stats-card {
                padding: 1.5rem;
            }
            
            .stats-card .number {
                font-size: 2rem;
            }
            
            .quick-actions {
                padding: 2rem 1.5rem;
            }
        }

        @media (max-width: 576px) {
            .brand-name {
                font-size: 1.4rem;
            }
            
            .dashboard-header h2 {
                font-size: 1.2rem;
            }
            
            .stats-card {
                padding: 1.5rem 1rem;
            }
            
            .stats-card .number {
                font-size: 1.8rem;
            }
            
            .quick-actions {
                padding: 1.5rem 1rem;
            }
            
            .section-title {
                font-size: 1.3rem;
            }
            
            .action-card {
                padding: 1.5rem 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Header -->
        <div class="dashboard-header">
            <div class="logo-container">
                <div class="logo">
                    <i class="fas fa-plane"></i>
                </div>
                <div class="brand-name">SkyJet</div>
            </div>
            <h2>Flight Dashboard</h2>
            <p class="tagline">Monitor and manage your flight operations with our advanced dashboard system</p>
        </div>

        <!-- Stats Cards -->
        <div class="stats-container">
            <div class="stats-card">
                <div class="card-icon">
                    <i class="fas fa-plane-departure"></i>
                </div>
                <h5>Total Penerbangan</h5>
                <div class="number">{{ $totalFlights }}</div>
                <p>Active flight schedules and routes</p>
            </div>

            <div class="stats-card">
                <div class="card-icon">
                    <i class="fas fa-ticket-alt"></i>
                </div>
                <h5>Total Pemesanan</h5>
                <div class="number">{{ $totalBookings }}</div>
                <p>All flight tickets booked by customers</p>
            </div>

            <div class="stats-card">
                <div class="card-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h5>Tiket Lunas</h5>
                <div class="number">{{ $paidBookings }}</div>
                <p>Successfully processed payments</p>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <h3 class="section-title">Quick Actions</h3>
            <div class="action-grid">
                <a href="{{ route('flights.index') }}" class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-plane"></i>
                    </div>
                    <h4>View Flights</h4>
                    <p>Browse all available flights and schedules with real-time updates</p>
                </a>
                <a href="{{ route('bookings.history') }}" class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-history"></i>
                    </div>
                    <h4>Booking History</h4>
                    <p>Check your previous bookings, status, and travel history</p>
                </a>
                <a href="{{ route('bookings.success') }}" class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-check-double"></i>
                    </div>
                    <h4>Success Page</h4>
                    <p>View confirmed bookings and successful transactions</p>
                </a>
            </div>
        </div>

        <!-- Footer -->
        <div class="dashboard-footer">
            <p>&copy; 2025 arf Airlines. All rights reserved. | Premium Flight Experience</p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>