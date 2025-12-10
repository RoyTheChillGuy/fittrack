<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitTrack - Fitness & Progress Tracker</title>

    <!-- Bootstrap CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font/css/materialdesignicons.min.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="{{asset('assets/favicon.ico')}}"/>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #ff6b35;
            --primary-light: #ff8c42;
            --secondary: #00d4ff;
            --dark: #0f1419;
            --dark-card: #1a1f2e;
            --text-primary: #ffffff;
            --text-secondary: #b0b8c1;
            --accent: #00d4ff;
        }

        body {
            background: linear-gradient(135deg, #0f1419 0%, #1a1f2e 100%);
            color: var(--text-primary);
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* <CHANGE> Added smooth scroll behavior */
        html {
            scroll-behavior: smooth;
        }

        /* NAVBAR */
        nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            background: rgba(15, 20, 25, 0.8);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0, 212, 255, 0.1);
            transition: all 0.3s ease;
        }

        nav.scrolled {
            background: rgba(15, 20, 25, 0.95);
        }

        .navbar-brand {
            font-family: 'Poppins', sans-serif;
            font-size: 1.8rem !important;
            font-weight: 800 !important;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: fadeInDown 0.8s ease;
        }

        .nav-buttons a {
            transition: all 0.3s ease;
            border-radius: 50px;
            font-weight: 600;
        }

        .navbar-logo {
            height: 45px;
            width: 45px;
            margin-right: 10px;
            transition: transform 0.3s ease;
            border-radius: 50%;
        }
        .navbar-logo:hover {
            transform: scale(1.1);
        }

        .btn-outline-light {
            border: 2px solid var(--secondary);
            color: var(--secondary) !important;
        }

        .btn-outline-light:hover {
            background: var(--secondary);
            color: var(--dark) !important;
            transform: translateY(-2px);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%) !important;
            border: none !important;
            color: white !important;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(255, 107, 53, 0.3);
        }

        /* HERO SECTION */
        .hero {
            padding: 180px 0 120px;
            position: relative;
            overflow: hidden;
            margin-top: 60px;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(255, 107, 53, 0.15) 0%, transparent 70%);
            border-radius: 50%;
            animation: float 8s ease-in-out infinite;
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: -20%;
            left: -10%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(0, 212, 255, 0.1) 0%, transparent 70%);
            border-radius: 50%;
            animation: float 10s ease-in-out infinite reverse;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            animation: fadeInUp 1s ease 0.2s both;
        }

        .hero-title {
            font-family: 'Poppins', sans-serif;
            font-size: clamp(2.5rem, 8vw, 4.5rem);
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 20px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 50%, var(--primary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            background-size: 200% auto;
            animation: shimmer 3s linear infinite;
        }

        .hero-subtitle {
            font-size: 1.2rem;
            color: var(--text-secondary);
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .hero-cta {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            animation: fadeInUp 1s ease 0.4s both;
        }

        .cta-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            border: none;
            padding: 16px 40px;
            border-radius: 50px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(255, 107, 53, 0.2);
            color: white;
            font-size: 1.1rem;
        }

        .cta-primary:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 50px rgba(255, 107, 53, 0.4);
        }

        /* FEATURES SECTION */
        .features-section {
            padding: 100px 0;
            position: relative;
            z-index: 1;
        }

        .section-title {
            font-family: 'Poppins', sans-serif;
            font-size: 2.8rem;
            font-weight: 800;
            margin-bottom: 60px;
            text-align: center;
            animation: fadeInUp 1s ease;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }

        .feature-card {
            background: linear-gradient(135deg, rgba(26, 31, 46, 0.8) 0%, rgba(26, 31, 46, 0.4) 100%);
            border: 1px solid rgba(0, 212, 255, 0.2);
            padding: 40px 30px;
            border-radius: 20px;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            cursor: pointer;
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(10px);
            animation: fadeInUp 1s ease both;
        }

        .feature-card:nth-child(1) { animation-delay: 0.1s; }
        .feature-card:nth-child(2) { animation-delay: 0.2s; }
        .feature-card:nth-child(3) { animation-delay: 0.3s; }
        .feature-card:nth-child(4) { animation-delay: 0.4s; }
        .feature-card:nth-child(5) { animation-delay: 0.5s; }
        .feature-card:nth-child(6) { animation-delay: 0.6s; }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 107, 53, 0.2), transparent);
            transition: left 0.5s ease;
        }

        .feature-card:hover::before {
            left: 100%;
        }

        .feature-card:hover {
            transform: translateY(-15px);
            border-color: var(--primary);
            background: linear-gradient(135deg, rgba(26, 31, 46, 1) 0%, rgba(26, 31, 46, 0.6) 100%);
            box-shadow: 0 25px 50px rgba(255, 107, 53, 0.2);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            font-size: 2rem;
            color: white;
            box-shadow: 0 10px 30px rgba(255, 107, 53, 0.3);
        }

        .feature-card h4 {
            font-family: 'Poppins', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 12px;
            color: var(--text-primary);
        }

        .feature-card p {
            color: var(--text-secondary);
            line-height: 1.6;
            margin: 0;
        }

        /* STATS SECTION */
        .stats-section {
            padding: 80px 0;
            background: linear-gradient(135deg, rgba(255, 107, 53, 0.1) 0%, rgba(0, 212, 255, 0.05) 100%);
            border-radius: 30px;
            margin: 50px 0;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
            text-align: center;
        }

        .stat-item h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 2.8rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 10px;
        }

        .stat-item p {
            color: var(--text-secondary);
            font-weight: 600;
        }

        /* FOOTER */
        footer {
            background: linear-gradient(180deg, rgba(26, 31, 46, 0.5) 0%, rgba(15, 20, 25, 1) 100%);
            padding: 50px 0 30px;
            margin-top: 80px;
            border-top: 1px solid rgba(0, 212, 255, 0.1);
            text-align: center;
        }

        footer p {
            color: var(--text-secondary);
            margin: 0;
            font-weight: 500;
        }

        /* ANIMATIONS */
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px) translateX(0px);
            }
            50% {
                transform: translateY(-30px) translateX(20px);
            }
        }

        @keyframes shimmer {
            0% {
                background-position: -200% center;
            }
            100% {
                background-position: 200% center;
            }
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .hero {
                padding: 120px 0 80px;
            }

            .features-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .hero-cta {
                justify-content: center;
            }

            .cta-primary {
                padding: 14px 32px;
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand fs-3 fw-bold d-flex align-items-center" href="#">
                <img src="{{ asset('assets/Logo.png') }}" alt="FitTrack Logo" class="navbar-logo">
                FitTrack
            </a>

            <div class="nav-buttons ms-auto">
                <a href="{{ route('login') }}" class="btn btn-outline-light me-2">Login</a>
                <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">Level Up Your Fitness Journey</h1>
                <p class="hero-subtitle">
                    Kelola workout, buat jadwal latihan, lacak progress, dan capai tubuh impianmu. Semua dalam satu aplikasi yang powerful dan mudah digunakan.
                </p>

                <div class="hero-cta">
                    <button class="cta-primary">Mulai Sekarang</button>
                    {{-- <button style="background: transparent; border: 2px solid var(--secondary); color: var(--secondary); padding: 14px 32px; border-radius: 50px; font-weight: 700; cursor: pointer; transition: all 0.3s ease; font-size: 1.1rem;">
                        Pelajari Lebih Lanjut →
                    </button> --}}
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURES SECTION -->
    <section class="features-section">
        <div class="container">
            <h2 class="section-title">Fitur Unggulan</h2>

            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="mdi mdi-dumbbell"></i>
                    </div>
                    <h4>Workout Manager</h4>
                    <p>Tambah, edit, dan kelola daftar latihanmu dengan mudah. Atur set, rep, dan berat untuk setiap exercise.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="mdi mdi-calendar-check"></i>
                    </div>
                    <h4>Workout Schedule</h4>
                    <p>Buat jadwal latihan harian sesuai kebutuhanmu. Dapatkan reminder otomatis untuk setiap sesi.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="mdi mdi-chart-line"></i>
                    </div>
                    <h4>Progress Tracking</h4>
                    <p>Pantau berat badan, kalori terbakar, dan progress mingguan dengan visualisasi grafik yang jelas.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="mdi mdi-scale-bathroom"></i>
                    </div>
                    <h4>BMI Calculator</h4>
                    <p>Hitung BMI dengan mudah dan lihat status kesehatanmu. Dapatkan rekomendasi target berat ideal.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="mdi mdi-account-circle"></i>
                    </div>
                    <h4>User Profile</h4>
                    <p>Edit profil, ganti password, dan kelola akunmu dengan mudah. Sinkronisasi data di semua perangkat.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="mdi mdi-bell-ring"></i>
                    </div>
                    <h4>Smart Reminders</h4>
                    <p>Notifikasi jadwal latihan agar kamu tidak melewatkannya. Jangan pernah skip workout lagi!</p>
                </div>
            </div>
        </div>
    </section>

    <!-- STATS SECTION -->
    <section class="features-section">
        <div class="container">
            <div class="stats-section">
                <div class="stats-grid">
                    <div class="stat-item">
                        <h3>50K+</h3>
                        <p>Active Users</p>
                    </div>
                    <div class="stat-item">
                        <h3>1M+</h3>
                        <p>Workouts Tracked</p>
                    </div>
                    <div class="stat-item">
                        <h3>95%</h3>
                        <p>User Satisfaction</p>
                    </div>
                    <div class="stat-item">
                        <h3>4.9★</h3>
                        <p>App Rating</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="container">
            <p>© 2025 FitTrack — Stay Fit, Stay Healthy 💪 | Raih tubuh impianmu bersama kami</p>
        </div>
    </footer>

    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('nav');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // CTA buttons functionality
        document.querySelectorAll('.cta-primary, [style*="background: transparent"]').forEach(btn => {
            btn.addEventListener('click', function() {
                return window.location.href = '/login';
            });
        });
    </script>

</body>
</html>