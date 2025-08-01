<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak Sekolah</title>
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
        }

        .navbar {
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
            color: #525252;
            font-weight: 500;
            font-size: 0.95rem;
            transition: color 0.2s ease;
            position: relative;
        }

        .nav-links a:hover {
            color: #171717;
        }

        .nav-links a.active::after {
            content: '';
            position: absolute;
            bottom: -1.5rem;
            left: 0;
            right: 0;
            height: 2px;
            background: #171717;
        }

        .login-btn {
            background: #171717;
            color: #ffffff;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }

        .login-btn:hover {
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

        .container {
            padding: 120px 30px 80px 30px;
            max-width: 800px;
            margin: auto;
        }

        h1 {
            font-size: 32px;
            font-weight: 300;
            margin-bottom: 60px;
            text-align: center;
            letter-spacing: -0.02em;
            color: #000000;
        }

        .kontak-box {
            background-color: #ffffff;
            border: 1px solid #f0f0f0;
            padding: 40px;
            transition: border-color 0.2s ease;
        }

        .kontak-box:hover {
            border-color: #e0e0e0;
        }

        .kontak-item {
            margin-bottom: 32px;
            padding-bottom: 24px;
            border-bottom: 1px solid #f0f0f0;
        }

        .kontak-item:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }

        .kontak-item h3 {
            color: #000000;
            margin-bottom: 8px;
            font-size: 16px;
            font-weight: 500;
            letter-spacing: -0.01em;
        }

        .kontak-item p, .kontak-item a {
            margin: 0;
            color: #333333;
            font-size: 15px;
            word-break: break-word;
            font-weight: 400;
        }

        .kontak-item a {
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .kontak-item a:hover {
            color: #000000;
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

            h1 {
                font-size: 28px;
                margin-bottom: 40px;
            }

            .container {
                padding: 100px 20px 60px 20px;
            }

            .kontak-box {
                padding: 24px;
            }

            .kontak-item {
                margin-bottom: 24px;
                padding-bottom: 16px;
            }
        }

        @media (max-width: 480px) {
            .nav {
                height: 60px;
            }

            .container {
                padding: 80px 15px 40px 15px;
            }

            .kontak-box {
                padding: 20px;
            }

            h1 {
                font-size: 24px;
                margin-bottom: 32px;
            }

            .kontak-item h3 {
                font-size: 15px;
            }

            .kontak-item p, .kontak-item a {
                font-size: 14px;
            }

            .nav-links {
                top: 60px;
            }
        }
    </style>
</head>
<body>

    <div class="navbar">
        <nav class="nav">
            <a href="index.php" class="logo">
                <img src="img/logo3.png" alt="Logo Sekolah">
                <span class="logo-text">SMKN 64 JAKARTA</span>
            </a>
            <div class="nav-links">
                <a href="index.php">Beranda</a>
                <a href="profil.php">Profil</a>
                <a href="berita.php">Berita</a>
                <a href="kontak.php" class="active">Kontak</a>
                <a href="admin/login.php" class="login-btn">Login</a>
            </div>
            <button class="mobile-menu">☰</button>
        </nav>
    </div>

    <div class="container">
        <h1>Kontak Sosial Sekolah</h1>
        <div class="kontak-box">
            
            <div class="kontak-item">
                <h3>Email</h3>
                <p>info@smkn64-jkt.sch.id</p>
            </div>
            <div class="kontak-item">
                <h3>Telepon</h3>
                <p>0897 8891 895 (Coach Hilal)</p>
            </div>
            <div class="kontak-item">
                <h3>Instagram</h3>
                <p><a href="https://www.instagram.com/smkn64jakarta" target="_blank">@smkn64jakarta</a></p>
            </div>
            <div class="kontak-item">
                <h3>Facebook</h3>
                <p><a href="https://facebook.com/smkn64jakarta" target="_blank">facebook.com/smkn64jakarta</a></p>
            </div>
            <div class="kontak-item">
                <h3>YouTube</h3>
                <p><a href="https://youtube.com/smkn64jakarta" target="_blank">youtube.com/smkn64jakarta</a></p>
            </div>
        </div>
    </div>

    <script>
        // Mobile menu toggle
        const mobileMenu = document.querySelector('.mobile-menu');
        const navLinks = document.querySelector('.nav-links');
        
        mobileMenu.addEventListener('click', () => {
            navLinks.classList.toggle('active');
        });

        // Header scroll effect
        window.addEventListener('scroll', () => {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.background = 'rgba(255, 255, 255, 0.95)';
                navbar.style.boxShadow = '0 1px 3px 0 rgb(0 0 0 / 0.1)';
            } else {
                navbar.style.background = 'rgba(255, 255, 255, 0.9)';
                navbar.style.boxShadow = 'none';
            }
        });
    </script>

</body>
</html>