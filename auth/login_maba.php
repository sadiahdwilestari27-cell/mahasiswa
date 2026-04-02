<?php
// login_maba.php
session_start();
include "koneksi.php";

// Aktifkan error reporting untuk debugging (hapus setelah selesai)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Cek jika sudah login
if (isset($_SESSION['maba'])) {
    header("Location: dashboard_maba.php");
    exit();
}

// Proses login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password']; // Jangan escape password karena akan diverifikasi
    
    // Cek koneksi database
    if (!$koneksi) {
        die("Koneksi database gagal: " . mysqli_connect_error());
    }
    
    // Gunakan prepared statement untuk keamanan
    $query = "SELECT * FROM calon_maba WHERE username = ? OR email = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "ss", $username, $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        
        // Debug: cek apakah password_hash ada
        if (!isset($user['password_hash'])) {
            $error = "Error: Kolom password_hash tidak ditemukan di database!";
        } 
        // Verifikasi password
        elseif (password_verify($password, $user['password_hash'])) {
            $_SESSION['maba'] = $user['username'];
            $_SESSION['id_maba'] = $user['id_maba'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['email'] = $user['email'];
            
            // Update last_login
            $update_query = "UPDATE calon_maba SET last_login = NOW() WHERE id_maba = ?";
            $update_stmt = mysqli_prepare($koneksi, $update_query);
            mysqli_stmt_bind_param($update_stmt, "i", $user['id_maba']);
            mysqli_stmt_execute($update_stmt);
            
            // Redirect ke dashboard
            header("Location: dashboard_maba.php");
            exit();
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username/Email tidak ditemukan!";
    }
    mysqli_stmt_close($stmt);
}

// Deteksi file logo secara otomatis
$logo_path = '';
$logo_found = false;

$possible_logos = [
    'logokampuss.png', 'logokampus.png', 'logo.png', 'logo-kampus.png',
    'logo_umpn.png', 'umpn-logo.png', 'logoumpn.png', 'logo-umpn.png',
    'kampus-logo.png', 'logo-univ.png', 'logo-kampus.jpg', 'logo-kampus.jpeg',
    'foto-kampus.png', 'logo-umpn.jpg', 'logokampus.jpg', 'logokampuss.jpg'
];

foreach ($possible_logos as $logo_file) {
    if (file_exists($logo_file)) {
        $logo_path = $logo_file;
        $logo_found = true;
        break;
    }
}

if (!$logo_found && file_exists('assets/images/logokampus.png')) {
    $logo_path = 'assets/images/logokampus.png';
    $logo_found = true;
} elseif (!$logo_found && file_exists('img/logo.png')) {
    $logo_path = 'img/logo.png';
    $logo_found = true;
} elseif (!$logo_found && file_exists('images/logo.png')) {
    $logo_path = 'images/logo.png';
    $logo_found = true;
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
            --accent-color: #22c55e;
            --accent-dark: #16a34a;
            --text-gray: #94a3b8;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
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
            transform: translateY(-5px);
        }
        
        .login-logo {
            margin-bottom: 1.5rem;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .logo-wrapper {
            width: 95px;
            height: 95px;
            border-radius: 50%;
            background: linear-gradient(135deg, #22c55e, #10b981);
            padding: 3px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }
        
        .logo-wrapper:hover {
            transform: scale(1.05);
            box-shadow: 0 0 20px rgba(34,197,94,0.6);
        }
        
        .logo-inner {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            overflow: hidden;
            background: #0f172a;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .logo-inner img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: transform 0.3s ease;
        }
        
        .logo-inner img:hover {
            transform: scale(1.02);
        }
        
        .logo-fallback {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #22c55e, #10b981);
            border-radius: 50%;
            color: white;
        }
        
        .logo-fallback i {
            font-size: 2.5rem;
        }
        
        .login-title {
            font-weight: 900;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, #22c55e, #10b981);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            font-size: 1.8rem;
        }
        
        .login-subtitle {
            color: var(--text-gray);
            margin-bottom: 2rem;
            font-size: 0.85rem;
        }
        
        /* PERBAIKAN UTAMA - Mengatur warna teks input */
        .form-control {
            border-radius: 12px;
            padding: 0.8rem 1rem;
            border: 1px solid rgba(34,197,94,0.3);
            background: rgba(34,197,94,0.08);
            color: #f1f5f9 !important; /* Warna teks menjadi putih */
            transition: all 0.3s ease;
        }
        
        /* Warna teks saat typing */
        .form-control:focus {
            border-color: #22c55e;
            box-shadow: 0 0 0 3px rgba(34,197,94,0.2);
            background: rgba(34,197,94,0.15);
            color: #ffffff !important;
            outline: none;
        }
        
        /* Warna teks placeholder */
        .form-control::placeholder {
            color: #64748b;
            opacity: 1;
        }
        
        /* Untuk autocomplete - PERBAIKAN PENTING */
        .form-control:-webkit-autofill,
        .form-control:-webkit-autofill:hover,
        .form-control:-webkit-autofill:focus,
        .form-control:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 30px rgba(34,197,94,0.15) inset !important;
            -webkit-text-fill-color: #ffffff !important;
            caret-color: #22c55e;
            transition: background-color 5000s ease-in-out 0s;
        }
        
        /* Warna teks saat disabled/readonly */
        .form-control:disabled,
        .form-control[readonly] {
            background: rgba(34,197,94,0.05);
            color: #94a3b8;
        }
        
        .btn-login {
            background: linear-gradient(135deg, #22c55e, #10b981);
            color: white;
            font-weight: 700;
            padding: 0.9rem;
            border-radius: 40px;
            border: none;
            width: 100%;
            transition: all 0.3s ease;
            font-size: 1rem;
            cursor: pointer;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(34,197,94,0.4);
        }
        
        .alert {
            border-radius: 12px;
            border: none;
            background: rgba(239,68,68,0.15);
            color: #f87171;
            margin-bottom: 1.5rem;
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
            border-radius: 6px;
        }
        
        .password-toggle-btn:hover {
            color: #4ade80;
            background: rgba(34,197,94,0.2);
        }
        
        .form-group.password-group .form-control {
            padding-right: 45px;
        }
        
        .back-home {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #22c55e;
            text-decoration: none;
            font-weight: 500;
            margin-top: 20px;
            padding: 8px 18px;
            border-radius: 40px;
            background: rgba(34,197,94,0.1);
            border: 1px solid rgba(34,197,94,0.3);
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }
        
        .back-home:hover {
            background: rgba(34,197,94,0.2);
            transform: translateY(-2px);
            color: #4ade80;
        }
        
        .text-white {
            color: var(--text-gray) !important;
        }
        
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
        
        .login-card {
            animation: fadeInUp 0.6s ease-out;
        }
        
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(34,197,94,0.4); }
            70% { box-shadow: 0 0 0 8px rgba(34,197,94,0); }
            100% { box-shadow: 0 0 0 0 rgba(34,197,94,0); }
        }
        
        .logo-wrapper {
            animation: pulse 2s infinite;
        }
        
        @media (max-width: 500px) {
            .login-card { padding: 2rem; }
            .login-title { font-size: 1.5rem; }
            .logo-wrapper { width: 85px; height: 85px; }
            .logo-fallback i { font-size: 2.2rem; }
        }
        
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
        
        /* Tambahan untuk selection/highlight */
        ::selection {
            background: #22c55e;
            color: white;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-logo">
                <div class="logo-wrapper">
                    <div class="logo-inner">
                        <?php if ($logo_found && !empty($logo_path)): ?>
                            <img src="<?= htmlspecialchars($logo_path) ?>" 
                                 alt="Logo Universitas Mitra Pendidikan Nusantara"
                                 onerror="this.style.display='none'; this.parentElement.innerHTML='<div class=\'logo-fallback\'><i class=\'bi bi-mortarboard-fill\'></i></div>'">
                        <?php else: ?>
                            <div class="logo-fallback">
                                <i class="bi bi-mortarboard-fill"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <h1 class="login-title">Login Mahasiswa</h1>
            <p class="login-subtitle">Masuk ke sistem tes online UMPN</p>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <form action="" method="POST" id="loginForm">
                <div class="form-group">
                    <i class="bi bi-person form-icon"></i>
                    <input type="text" class="form-control" name="username" id="username" required placeholder="Username atau Email" value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
                </div>
                <div class="form-group password-group">
                    <i class="bi bi-lock form-icon"></i>
                    <input type="password" class="form-control" name="password" id="password" required placeholder="Password">
                    <button type="button" class="password-toggle-btn" id="togglePassword">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                <button type="submit" class="btn-login mb-3">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
                </button>
                <div class="register-link">
                    Belum punya akun? <a href="Pendaftaran_User.php">Daftar Sekarang</a>
                </div>
                <div class="text-center mt-4">
                    <a href="dashboard_utama.php" class="back-home">
                        <i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda
                    </a>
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
        if (togglePassword && passwordInput) {
            const eyeIcon = togglePassword.querySelector('i');
            togglePassword.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                eyeIcon.className = type === 'text' ? 'bi bi-eye-slash' : 'bi bi-eye';
                passwordInput.focus();
            });
        }
        
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const username = document.querySelector('input[name="username"]').value.trim();
            const password = document.querySelector('input[name="password"]').value.trim();
            if (!username || !password) {
                e.preventDefault();
                const errorDiv = document.createElement('div');
                errorDiv.className = 'alert alert-danger alert-dismissible fade show';
                errorDiv.innerHTML = '<i class="bi bi-exclamation-triangle me-2"></i>Harap isi username dan password!<button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>';
                const form = document.getElementById('loginForm');
                const existingAlert = form.previousElementSibling;
                if (existingAlert && existingAlert.classList.contains('alert')) existingAlert.remove();
                form.parentNode.insertBefore(errorDiv, form);
                setTimeout(() => errorDiv.remove(), 3000);
                return false;
            }
            return true;
        });
        
        document.addEventListener('DOMContentLoaded', function() {
            const usernameInput = document.querySelector('input[name="username"]');
            if (usernameInput) usernameInput.focus();
        });
        
        const logoImg = document.querySelector('.logo-inner img');
        if (logoImg) {
            logoImg.addEventListener('error', function() {
                const innerDiv = this.parentElement;
                if (innerDiv) {
                    innerDiv.innerHTML = '<div class="logo-fallback"><i class="bi bi-mortarboard-fill"></i></div>';
                }
            });
        }
        
        // Tambahan: Fix untuk autocomplete di browser
        if (document.querySelector('.form-control')) {
            const inputs = document.querySelectorAll('.form-control');
            inputs.forEach(input => {
                input.addEventListener('animationstart', function(e) {
                    if (e.animationName === 'onAutoFillStart') {
                        this.style.color = '#ffffff';
                    }
                });
            });
        }
    </script>
</body>
</html>