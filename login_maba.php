<?php
// login_maba.php
session_start();
include "koneksi.php";

if (isset($_SESSION['maba'])) {
    header("Location: dashboard_maba.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);
    
    $query = mysqli_query($koneksi, "SELECT * FROM calon_maba WHERE username = '$username' OR email = '$username'");
    
    if (mysqli_num_rows($query) == 1) {
        $user = mysqli_fetch_assoc($query);
        
        if (password_verify($password, $user['password_hash'])) {
            $_SESSION['maba'] = $user['username'];
            $_SESSION['id_maba'] = $user['id_maba'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['email'] = $user['email'];
            
            // UPDATE last_login langsung (setelah kolom dibuat)
            mysqli_query($koneksi, "UPDATE calon_maba SET last_login = NOW() WHERE username = '{$user['username']}'");
            
            header("Location: dashboard_maba.php");
            exit();
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username/Email tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Mahasiswa - UMPN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #0f172a;
            --primary-dark: #0a0c15;
            --secondary-color: #14532d;
            --accent-color: #22c55e;
            --accent-dark: #16a34a;
            --accent-light: #4ade80;
            --text-light: #f1f5f9;
            --text-gray: #94a3b8;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0a0c15 0%, #0f172a 50%, #1a1e2f 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 20% 50%, rgba(34,197,94,0.08) 0%, transparent 50%),
                        radial-gradient(circle at 80% 80%, rgba(16,185,129,0.08) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }
        
        .login-container {
            max-width: 450px;
            width: 100%;
            position: relative;
            z-index: 1;
        }
        
        .login-card {
            background: linear-gradient(135deg, rgba(15,23,42,0.95), rgba(26,30,47,0.95));
            backdrop-filter: blur(10px);
            border-radius: 28px;
            padding: 3rem;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.4);
            text-align: center;
            border: 1px solid rgba(34,197,94,0.3);
            transition: all 0.3s ease;
        }
        
        .login-card:hover {
            border-color: rgba(34,197,94,0.5);
            box-shadow: 0 30px 60px rgba(34,197,94,0.1);
        }
        
        .login-logo {
            margin-bottom: 2rem;
        }
        
        .login-logo img {
            max-width: 120px;
            height: auto;
            filter: drop-shadow(0 5px 15px rgba(34,197,94,0.2));
        }
        
        .login-title {
            font-weight: 900;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, #22c55e, #10b981);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        .login-subtitle {
            color: var(--text-gray);
            margin-bottom: 2rem;
            font-size: 0.9rem;
        }
        
        .form-control {
            border-radius: 12px;
            padding: 0.875rem 1rem;
            border: 1px solid rgba(34,197,94,0.3);
            background: rgba(34,197,94,0.08);
            color: #f1f5f9;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: #22c55e;
            box-shadow: 0 0 0 3px rgba(34,197,94,0.2);
            background: rgba(34,197,94,0.15);
            color: #f1f5f9;
        }
        
        .form-control::placeholder {
            color: #64748b;
        }
        
        .btn-login {
            background: linear-gradient(135deg, #22c55e, #10b981);
            color: white;
            font-weight: 700;
            padding: 1rem;
            border-radius: 40px;
            border: none;
            width: 100%;
            transition: all 0.3s ease;
            font-size: 1.1rem;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(34,197,94,0.4);
            background: linear-gradient(135deg, #16a34a, #15803d);
        }
        
        .alert {
            border-radius: 12px;
            border: none;
            background: rgba(239,68,68,0.15);
            color: #f87171;
            margin-bottom: 1.5rem;
        }
        
        .alert i {
            color: #f87171;
        }
        
        .forgot-password {
            color: #22c55e;
            text-decoration: none;
            font-size: 0.85rem;
        }
        
        .forgot-password:hover {
            text-decoration: underline;
            color: #4ade80;
        }
        
        .register-link {
            margin-top: 1.5rem;
            color: var(--text-gray);
        }
        
        .register-link a {
            color: #22c55e;
            font-weight: 600;
            text-decoration: none;
        }
        
        .register-link a:hover {
            text-decoration: underline;
            color: #4ade80;
        }
        
        .form-group {
            position: relative;
            margin-bottom: 1.2rem;
        }
        
        .form-group .form-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #22c55e;
            z-index: 2;
        }
        
        .form-group .form-control {
            padding-left: 45px;
            width: 100%;
        }
        
        .password-toggle-btn {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #22c55e;
            cursor: pointer;
            z-index: 2;
            padding: 5px;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }
        
        .form-group.password-group .form-control {
            padding-right: 45px;
        }
        
        .password-toggle-btn:hover {
            color: #4ade80;
            background: rgba(34,197,94,0.2);
            border-radius: 6px;
        }
        
        .back-home {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #22c55e;
            text-decoration: none;
            font-weight: 500;
            margin-top: 20px;
            padding: 10px 20px;
            border-radius: 40px;
            background: rgba(34,197,94,0.1);
            border: 1px solid rgba(34,197,94,0.3);
            transition: all 0.3s ease;
        }
        
        .back-home:hover {
            background: rgba(34,197,94,0.2);
            transform: translateY(-2px);
            color: #4ade80;
            border-color: #22c55e;
        }
        
        .text-white {
            color: var(--text-gray) !important;
        }
        
        /* Responsive */
        @media (max-width: 500px) {
            .login-card {
                padding: 2rem;
            }
            
            .login-title {
                font-size: 1.5rem;
            }
        }
        
        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #0f172a;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #22c55e, #10b981);
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-logo">
                <img src="logokampuss.png" alt="Logo Kampus" onerror="this.src='https://via.placeholder.com/120x120/14532d/ffffff?text=UMPN'">
            </div>
            <h1 class="login-title">Login Mahasiswa</h1>
            <p class="login-subtitle">Masuk ke sistem tes online UMPN</p>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i><?= $error ?>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <form action="" method="POST" id="loginForm">
                <div class="form-group">
                    <i class="bi bi-person form-icon"></i>
                    <input type="text" class="form-control" name="username" required placeholder="Username atau Email" value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
                </div>
                <div class="form-group password-group">
                    <i class="bi bi-lock form-icon"></i>
                    <input type="password" class="form-control" name="password" id="password" required placeholder="Password">
                    <button type="button" class="password-toggle-btn" id="togglePassword"><i class="bi bi-eye"></i></button>
                </div>
                <button type="submit" class="btn-login mb-3"><i class="bi bi-box-arrow-in-right me-2"></i>Masuk</button>
                <div class="register-link">
                    Belum punya akun? <a href="Pendaftaran_User.php">Daftar Sekarang</a>
                </div>
                <div class="text-center mt-4">
                    <a href="dashboard_utama.php" class="back-home"><i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda</a>
                </div>
            </form>
        </div>
        <div class="text-center mt-4">
            <small class="text-white">&copy; <?= date('Y') ?> Universitas Mitra Pendidikan Nusantara</small>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeIcon = togglePassword.querySelector('i');
        
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            eyeIcon.className = type === 'text' ? 'bi bi-eye-slash' : 'bi bi-eye';
            togglePassword.setAttribute('title', type === 'text' ? 'Sembunyikan password' : 'Tampilkan password');
            passwordInput.focus();
        });
        
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const username = document.querySelector('input[name="username"]').value.trim();
            const password = document.querySelector('input[name="password"]').value.trim();
            if (!username || !password) {
                e.preventDefault();
                alert('Harap isi username dan password!');
                return false;
            }
            return true;
        });
        
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelector('input[name="username"]').focus();
            togglePassword.setAttribute('title', 'Tampilkan password');
        });
    </script>
</body>
</html>