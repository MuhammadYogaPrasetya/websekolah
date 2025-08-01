<?php
session_start();
include '../config/koneksi.php';

$error = '';
if (isset($_POST['login'])) {
    $user = mysqli_real_escape_string($koneksi, $_POST['username']);
    $pass = mysqli_real_escape_string($koneksi, $_POST['password']);

    $cek = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$user' AND password='$pass'");
    if (mysqli_num_rows($cek) > 0) {
        $_SESSION['admin'] = htmlspecialchars($user);
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Login gagal! Username atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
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
            display: flex;
            flex-direction: column;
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

        .main-content {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 120px 20px 40px 20px;
            min-height: 100vh;
        }

        .login-box {
            background-color: #ffffff;
            border: 1px solid #f0f0f0;
            padding: 60px 40px;
            width: 100%;
            max-width: 400px;
            transition: border-color 0.2s ease;
        }

        .login-box:hover {
            border-color: #e0e0e0;
        }

        .login-box h2 {
            margin-bottom: 40px;
            text-align: center;
            color: #000000;
            font-size: 24px;
            font-weight: 300;
            letter-spacing: -0.02em;
        }

        .login-box input {
            width: 100%;
            padding: 16px 0;
            margin-bottom: 24px;
            border: none;
            border-bottom: 1px solid #e5e5e5;
            background: transparent;
            font-size: 15px;
            color: #000000;
            transition: border-color 0.2s ease;
            outline: none;
        }

        .login-box input:focus {
            border-bottom-color: #000000;
        }

        .login-box input::placeholder {
            color: #666666;
            font-weight: 400;
        }

        .login-box button {
            width: 100%;
            padding: 16px;
            background-color: #000000;
            color: #ffffff;
            border: none;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 15px;
            margin-top: 16px;
        }

        .login-box button:hover {
            background-color: #333333;
            transform: translateY(-1px);
        }

        .error {
            background: #f5f5f5;
            color: #333333;
            padding: 16px;
            margin-bottom: 24px;
            font-size: 14px;
            text-align: center;
            border: 1px solid #e5e5e5;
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

            .main-content {
                padding: 100px 16px 40px 16px;
            }

            .login-box {
                padding: 40px 24px;
            }

            .login-box h2 {
                font-size: 20px;
                margin-bottom: 32px;
            }
        }

        @media (max-width: 480px) {
            .nav {
                height: 60px;
            }

            .main-content {
                padding: 80px 16px 40px 16px;
            }

            .login-box {
                padding: 32px 20px;
            }

            .login-box h2 {
                font-size: 18px;
                margin-bottom: 24px;
            }

            .login-box input {
                padding: 12px 0;
                margin-bottom: 20px;
                font-size: 14px;
            }

            .login-box button {
                padding: 14px;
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
            <a href="../index.php" class="logo">
                <img src="../img/logo3.png" alt="Logo Sekolah">
                <span class="logo-text">SMKN 64</span>
            </a>
            <div class="nav-links">
                <a href="../index.php">Beranda</a>
                <a href="../profil.php">Profil</a>
                <a href="../berita.php">Berita</a>
                <a href="../kontak.php">Kontak</a>
                <a href="#" class="login-btn active">Login</a>
            </div>
            <button class="mobile-menu">☰</button>
        </nav>
    </div>

    <div class="main-content">
        <div class="login-box">
            <h2>Login Admin</h2>
            <?php if ($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            <form method="post">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button name="login">Login</button>
            </form>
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