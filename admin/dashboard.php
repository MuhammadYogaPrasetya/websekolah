<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        body {
            background-color: #ffffff;
            color: #000000;
            line-height: 1.6;
            min-height: 100vh;
        }

        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid #e5e5e5;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .nav {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            color: #171717;
            font-size: 1.1rem;
            font-weight: 600;
            letter-spacing: -0.025em;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: #525252;
            font-weight: 500;
            font-size: 0.95rem;
            transition: color 0.2s ease;
            position: relative;
        }

        .nav-links a:hover {
            color: #171717;
        }

        .logout-btn {
            background: #171717;
            color: #ffffff;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }

        .logout-btn:hover {
            background: #404040;
            transform: translateY(-1px);
        }

        /* Mobile Menu */
        .mobile-menu {
            display: none;
            background: none;
            border: none;
            color: #404040;
            font-size: 1.5rem;
            cursor: pointer;
        }

        .main {
            max-width: 1200px;
            margin: 0 auto;
            padding: 120px 2rem 3rem 2rem;
        }

        .welcome-section {
            text-align: center;
            margin-bottom: 60px;
        }

        .welcome-title {
            font-size: 32px;
            font-weight: 300;
            color: #000000;
            margin-bottom: 16px;
            letter-spacing: -0.02em;
        }

        .welcome-subtitle {
            font-size: 16px;
            color: #525252;
            font-weight: 400;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 24px;
            margin-bottom: 60px;
        }

        .stat-card {
            background: #ffffff;
            border: 1px solid #f0f0f0;
            padding: 32px 24px;
            text-align: center;
            transition: border-color 0.2s ease;
        }

        .stat-card:hover {
            border-color: #e0e0e0;
        }

        .stat-number {
            font-size: 32px;
            font-weight: 600;
            color: #000000;
            display: block;
            letter-spacing: -0.02em;
        }

        .stat-label {
            color: #666666;
            font-size: 14px;
            margin-top: 8px;
            font-weight: 400;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
        }

        .card {
            background: #ffffff;
            border: 1px solid #f0f0f0;
            padding: 40px;
            transition: all 0.2s ease;
            position: relative;
        }

        .card:hover {
            border-color: #e0e0e0;
            transform: translateY(-2px);
        }

        .card-icon {
            width: 48px;
            height: 48px;
            background: #f5f5f5;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 24px;
            font-size: 20px;
            color: #000000;
        }

        .card-title {
            font-size: 18px;
            font-weight: 500;
            color: #000000;
            margin-bottom: 12px;
            letter-spacing: -0.01em;
        }

        .card-description {
            color: #525252;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 24px;
            font-weight: 400;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            background: #000000;
            color: #ffffff;
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.2s ease;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            background: #333333;
            transform: translateY(-1px);
        }

        .btn-outline {
            background: transparent;
            color: #000000;
            border: 1px solid #e5e5e5;
        }

        .btn-outline:hover {
            background: #f5f5f5;
            border-color: #d0d0d0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .nav {
                padding: 0 1rem;
            }

            .nav-links {
                display: none;
                position: absolute;
                top: 70px;
                left: 0;
                right: 0;
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(20px);
                border-bottom: 1px solid #e5e5e5;
                flex-direction: column;
                gap: 1rem;
                padding: 1rem;
            }

            .nav-links.active {
                display: flex;
            }

            .mobile-menu {
                display: block;
            }

            .main {
                padding: 100px 1rem 2rem 1rem;
            }

            .welcome-title {
                font-size: 28px;
                margin-bottom: 12px;
            }

            .welcome-subtitle {
                font-size: 15px;
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .card {
                padding: 24px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 16px;
            }

            .stat-card {
                padding: 24px 16px;
            }
        }

        @media (max-width: 480px) {
            .nav {
                height: 60px;
            }

            .main {
                padding: 80px 1rem 2rem 1rem;
            }

            .welcome-title {
                font-size: 24px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .stat-number {
                font-size: 28px;
            }

            .nav-links {
                top: 60px;
            }
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card {
            animation: fadeInUp 0.6s ease forwards;
        }

        .card:nth-child(1) { animation-delay: 0.1s; }
        .card:nth-child(2) { animation-delay: 0.2s; }
        .card:nth-child(3) { animation-delay: 0.3s; }
    </style>
</head>
<body>
    <header class="header">
        <nav class="nav">
            <a href="dashboard.php" class="logo">
                <span>📊</span>
                <span>Dashboard Admin</span>
            </a>
            <div class="nav-links">
                <a href="berita_crud.php">Kelola Berita</a>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
            <button class="mobile-menu">☰</button>
        </nav>
    </header>

    <main class="main">
        <section class="welcome-section">
            <h1 class="welcome-title">Selamat Datang</h1>
            <p class="welcome-subtitle">
                Halo, <strong><?php echo htmlspecialchars($_SESSION['admin']); ?></strong>! 
                Kelola konten website sekolah dengan mudah.
            </p>
        </section>

        <div class="stats-grid">
            <?php
            include '../config/koneksi.php';
            $total_berita = mysqli_fetch_array(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM berita"))['total'];
            $berita_hari_ini = mysqli_fetch_array(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM berita WHERE DATE(tanggal) = CURDATE()"))['total'];
            ?>
            <div class="stat-card">
                <span class="stat-number"><?php echo $total_berita; ?></span>
                <span class="stat-label">Total Berita</span>
            </div>
            <div class="stat-card">
                <span class="stat-number"><?php echo $berita_hari_ini; ?></span>
                <span class="stat-label">Berita Hari Ini</span>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="card">
                <div class="card-icon">📰</div>
                <h3 class="card-title">Kelola Berita</h3>
                <p class="card-description">
                    Tambah, edit, dan hapus berita sekolah. Upload foto dan kelola konten dengan mudah.
                </p>
                <a href="berita_crud.php" class="btn">
                    <span>Kelola</span>
                    <span>→</span>
                </a>
            </div>

            <div class="card">
                <div class="card-icon">🔒</div>
                <h3 class="card-title">Keamanan</h3>
                <p class="card-description">
                    Pastikan untuk logout setelah selesai menggunakan dashboard untuk menjaga keamanan.
                </p>
                <a href="logout.php" class="btn btn-outline">
                    <span>Logout</span>
                    <span>🚪</span>
                </a>
            </div>
        </div>
    </main>

    <script>
        // Mobile menu toggle
        const mobileMenu = document.querySelector('.mobile-menu');
        const navLinks = document.querySelector('.nav-links');
        
        mobileMenu.addEventListener('click', () => {
            navLinks.classList.toggle('active');
        });

        // Header scroll effect
        window.addEventListener('scroll', () => {
            const header = document.querySelector('.header');
            if (window.scrollY > 50) {
                header.style.background = 'rgba(255, 255, 255, 0.95)';
                header.style.boxShadow = '0 1px 3px 0 rgb(0 0 0 / 0.1)';
            } else {
                header.style.background = 'rgba(255, 255, 255, 0.9)';
                header.style.boxShadow = 'none';
            }
        });

        // Smooth scroll untuk link internal
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</body>
</html>