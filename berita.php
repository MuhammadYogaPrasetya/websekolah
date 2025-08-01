<?php include 'config/koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Berita Sekolah</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
            color: #000000;
            text-align: center;
            letter-spacing: -0.02em;
        }

        .berita-item {
            background-color: #ffffff;
            border: 1px solid #f0f0f0;
            padding: 40px;
            margin-bottom: 60px;
            box-shadow: none;
            overflow: hidden;
            transition: border-color 0.2s ease;
        }

        .berita-item:hover {
            border-color: #e0e0e0;
        }

        .berita-item h3 {
            margin-bottom: 24px;
            color: #000000;
            font-size: 20px;
            font-weight: 500;
            line-height: 1.4;
            letter-spacing: -0.01em;
        }

        .berita-foto {
            width: 100%;
            max-width: 100%;
            height: auto;
            margin-bottom: 24px;
            box-shadow: none;
            cursor: pointer;
            transition: opacity 0.2s ease;
        
        }

        .berita-foto:hover {
            opacity: 0.8;
            transform: none;
        }

        .berita-item p {
            margin-bottom: 24px;
            line-height: 1.6;
            font-size: 16px;
            text-align: justify;
            color: #333333;
            font-weight: 400;
        }

        .berita-item small {
            color: #666666;
            font-size: 13px;
            display: block;
            margin-top: 24px;
            padding-top: 16px;
            border-top: 1px solid #f0f0f0;
            font-weight: 400;
        }

        .no-berita {
            text-align: center;
            padding: 80px 20px;
            color: #666666;
            font-size: 16px;
            font-weight: 300;
        }

        /* Modal untuk zoom foto */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.95);
            cursor: pointer;
        }

        .modal-content {
            margin: auto;
            display: block;
            max-width: 90%;
            max-height: 90%;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            filter: grayscale(100%);
        }

        .close {
            position: absolute;
            top: 30px;
            right: 40px;
            color: #ffffff;
            font-size: 28px;
            font-weight: 300;
            cursor: pointer;
            transition: color 0.2s ease;
        }

        .close:hover {
            color: #cccccc;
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

            .berita-item {
                padding: 24px;
                margin-bottom: 40px;
            }

            .berita-item h3 {
                font-size: 18px;
            }

            .berita-item p {
                font-size: 15px;
            }

            .berita-foto {
                margin-bottom: 16px;
            }

            .modal-content {
                max-width: 95%;
                max-height: 85%;
            }

            .close {
                top: 20px;
                right: 20px;
                font-size: 24px;
            }
        }

        @media (max-width: 480px) {
            .nav {
                height: 60px;
            }

            .container {
                padding: 80px 15px 40px 15px;
            }

            .berita-item {
                padding: 20px;
                margin-bottom: 32px;
            }

            h1 {
                font-size: 24px;
                margin-bottom: 32px;
            }

            .berita-item h3 {
                font-size: 17px;
                margin-bottom: 16px;
            }

            .berita-item p {
                font-size: 14px;
                margin-bottom: 16px;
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
                <span class="logo-text">BERITA</span>
            </a>
            <div class="nav-links">
                <a href="index.php">Beranda</a>
                <a href="profil.php">Profil</a>
                <a href="berita.php" class="active">Berita</a>
                <a href="kontak.php">Kontak</a>
                <a href="admin/login.php" class="login-btn">Login</a>
            </div>
            <button class="mobile-menu">☰</button>
        </nav>
    </div>

    <div class="container">
        <h1>Berita Sekolah</h1>
        <?php
        $query = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY tanggal DESC");
        
        if (mysqli_num_rows($query) > 0) {
            while ($data = mysqli_fetch_array($query)) {
                echo "<div class='berita-item'>";
                echo "<h3>" . htmlspecialchars($data['judul']) . "</h3>";
                
                // Tampilkan foto jika ada
                if (!empty($data['foto']) && file_exists('uploads/berita/' . $data['foto'])) {
                    echo "<img src='uploads/berita/" . htmlspecialchars($data['foto']) . "' alt='Foto berita' class='berita-foto' onclick='openModal(this.src)'>";
                }
                
                echo "<p>" . nl2br(htmlspecialchars($data['isi'])) . "</p>";
                echo "<small>📅 Diposting pada: " . date('d F Y', strtotime($data['tanggal'])) . "</small>";
                echo "</div>";
            }
        } else {
            echo "<div class='no-berita'>Belum ada berita yang dipublikasikan.</div>";
        }
        ?>
    </div>

    <!-- Modal untuk zoom foto -->
    <div id="imageModal" class="modal" onclick="closeModal()">
        <span class="close" onclick="closeModal()">&times;</span>
        <img class="modal-content" id="modalImage">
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

        function openModal(src) {
            document.getElementById('imageModal').style.display = 'block';
            document.getElementById('modalImage').src = src;
            document.body.style.overflow = 'hidden'; // Mencegah scroll
        }

        function closeModal() {
            document.getElementById('imageModal').style.display = 'none';
            document.body.style.overflow = 'auto'; // Mengaktifkan scroll kembali
        }

        // Tutup modal jika menekan tombol ESC
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeModal();
            }
        });
    </script>

</body>
</html>