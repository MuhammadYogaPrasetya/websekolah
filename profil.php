<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Sekolah - SMKN 64 Jakarta</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --white: #ffffff;
            --gray-50: #fafafa;
            --gray-100: #f5f5f5;
            --gray-200: #e5e5e5;
            --gray-300: #d4d4d4;
            --gray-400: #a3a3a3;
            --gray-500: #737373;
            --gray-600: #525252;
            --gray-700: #404040;
            --gray-800: #262626;
            --gray-900: #171717;
            --black: #000000;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--gray-50);
            color: var(--gray-900);
            line-height: 1.6;
        }

        /* Header */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--gray-200);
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
        }

        .logo img {
            height: 32px;
            margin-right: 4px;
        }

        .logo-text {
            font-weight: 600;
            font-size: 1.1rem;
            letter-spacing: -0.025em;
            color: #171717;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--gray-600);
            font-weight: 500;
            font-size: 0.95rem;
            transition: color 0.2s ease;
            position: relative;
        }

        .nav-links a:hover {
            color: var(--gray-900);
        }

        .nav-links a.active {
            color: var(--gray-900);
        }

        .nav-links a.active::after {
            content: '';
            position: absolute;
            bottom: -1.5rem;
            left: 0;
            right: 0;
            height: 2px;
            background: var(--gray-900);
        }

        .login-btn {
            background: var(--gray-900);
            color: var(--white);
            padding: 0.5rem 1rem;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }

        .login-btn:hover {
            background: var(--gray-700);
            transform: translateY(-1px);
        }

        /* Main Content */
        .main {
            margin-top: 70px;
            min-height: calc(100vh - 70px);
            padding: 4rem 2rem;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        .page-header {
            text-align: center;
            margin-bottom: 4rem;
        }

        .page-title {
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: 1rem;
            letter-spacing: -0.025em;
        }

        .page-subtitle {
            font-size: 1.1rem;
            color: var(--gray-600);
            font-weight: 400;
        }

        .content-grid {
            display: grid;
            gap: 2rem;
        }

        .section-card {
            background: var(--white);
            border-radius: 12px;
            padding: 2rem;
            border: 1px solid var(--gray-200);
            transition: all 0.3s ease;
        }

        .section-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .section-icon {
            width: 48px;
            height: 48px;
            background: var(--gray-100);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
        }

        .section-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--gray-900);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .section-content {
            color: var(--gray-700);
            font-size: 1rem;
            line-height: 1.7;
        }

        .section-content p {
            margin-bottom: 1rem;
        }

        .section-content p:last-child {
            margin-bottom: 0;
        }

        .mission-list {
            list-style: none;
            padding: 0;
        }

        .mission-list li {
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--gray-200);
            position: relative;
            padding-left: 2rem;
        }

        .mission-list li:last-child {
            border-bottom: none;
        }

        .mission-list li::before {
            content: '→';
            position: absolute;
            left: 0;
            color: var(--gray-400);
            font-weight: 600;
        }

        .highlight {
            background: var(--gray-100);
            padding: 0.125rem 0.25rem;
            border-radius: 4px;
            font-weight: 500;
        }

        .address-card {
            background: var(--gray-900);
            color: var(--white);
            border: none;
        }

        .address-card .section-icon {
            background: rgba(255, 255, 255, 0.1);
            color: var(--white);
        }

        .address-card .section-title {
            color: var(--white);
        }

        .address-card .section-content {
            color: rgba(255, 255, 255, 0.9);
        }

        /* Mobile Menu */
        .mobile-menu {
            display: none;
            background: none;
            border: none;
            color: var(--gray-700);
            font-size: 1.5rem;
            cursor: pointer;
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

        .section-card {
            animation: fadeInUp 0.6s ease forwards;
        }

        .section-card:nth-child(1) { animation-delay: 0.1s; }
        .section-card:nth-child(2) { animation-delay: 0.2s; }
        .section-card:nth-child(3) { animation-delay: 0.3s; }
        .section-card:nth-child(4) { animation-delay: 0.4s; }

        /* Responsive */
        @media (max-width: 768px) {
            .nav {
                padding: 0 1rem;
            }

            .nav-links {
                display: none;
            }

            .mobile-menu {
                display: block;
            }

            .main {
                margin-top: 60px;
                padding: 2rem 1rem;
            }

            .nav {
                height: 60px;
            }

            .section-card {
                padding: 1.5rem;
            }

            .page-header {
                margin-bottom: 2rem;
            }
        }

        @media (max-width: 480px) {
            .section-card {
                padding: 1.25rem;
            }

            .section-icon {
                width: 40px;
                height: 40px;
                font-size: 1.25rem;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <nav class="nav">
            <a href="index.php" class="logo">
                <img src="img/logo3.png" alt="Logo Sekolah">
                <span class="logo-text">PROFIL</span>
            </a>
            <div class="nav-links">
                <a href="index.php">Beranda</a>
                <a href="profil.php" class="active">Profil</a>
                <a href="berita.php">Berita</a>
                <a href="kontak.php">Kontak</a>
                <a href="admin/login.php" class="login-btn">Login</a>
            </div>
            <button class="mobile-menu">☰</button>
        </nav>
    </header>

    <main class="main">
        <div class="container">
            <div class="page-header">
                <h1 class="page-title">Profil Sekolah</h1>
                <p class="page-subtitle">Mengenal lebih dekat SMKN 64 Jakarta</p>
            </div>

            <div class="content-grid">
                <div class="section-card">
                    <div class="section-icon">🎯</div>
                    <h2 class="section-title">Visi Sekolah</h2>
                    <div class="section-content">
                        <p>Menjadi sekolah unggulan dalam bidang <span class="highlight">teknologi dan karakter</span> yang berlandaskan nilai-nilai luhur budaya bangsa.</p>
                    </div>
                </div>

                <div class="section-card">
                    <div class="section-icon">🚀</div>
                    <h2 class="section-title">Misi Sekolah</h2>
                    <div class="section-content">
                        <ul class="mission-list">
                            <li>Memberikan pendidikan berkualitas dan berorientasi pada teknologi</li>
                            <li>Mengembangkan potensi siswa secara optimal dalam bidang akademik dan non-akademik</li>
                            <li>Membentuk karakter siswa yang mandiri, kreatif, dan beretika</li>
                        </ul>
                    </div>
                </div>

                <div class="section-card">
                    <div class="section-icon">💡</div>
                    <h2 class="section-title">Nilai & Motto</h2>
                    <div class="section-content">
                        <p>Dengan motto <span class="highlight">"Respect Each Other"</span>, kami membangun lingkungan pembelajaran yang saling menghormati, mendukung, dan menghargai keberagaman.</p>
                        <p>Setiap siswa didorong untuk mengembangkan potensi terbaiknya sambil tetap menjaga harmonisasi dengan sesama.</p>
                    </div>
                </div>

                <div class="section-card address-card">
                    <div class="section-icon">📍</div>
                    <h2 class="section-title">Alamat Sekolah</h2>
                    <div class="section-content">
                        <p>Jl. Mpok Nori No.79, RT.9/RW.3, Bambu Apus</p>
                        <p>Kec. Cipayung, Kota Jakarta Timur</p>
                        <p>DKI Jakarta 13890</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Mobile menu toggle
        const mobileMenu = document.querySelector('.mobile-menu');
        const navLinks = document.querySelector('.nav-links');
        
        mobileMenu.addEventListener('click', () => {
            navLinks.style.display = navLinks.style.display === 'flex' ? 'none' : 'flex';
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

        // Smooth scroll for internal links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>