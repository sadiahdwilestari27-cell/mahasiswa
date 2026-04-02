<?php
session_start();
if (isset($_SESSION['admin_login'])) {
    header("Location: dashboard_admin.php");
    exit;
}

// Deteksi file logo secara otomatis
$logo_path = '';
$logo_found = false;

$possible_logos = [
    'logokampus.png', 'logokampuss.png', 'logo.png', 'logo-admin.png',
    'logo-kampus.png', 'logo_umpn.png', 'umpn-logo.png', 'logoumpn.png',
    'logo-umpn.png', 'kampus-logo.png', 'logo-univ.png', 'logo-kampus.jpg',
    'logo-kampus.jpeg', 'foto-kampus.png', 'logo-umpn.jpg', 'logokampus.jpg'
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
<title>Login Admin - UMPN</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

<style>
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(40px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes glowPulse {
    0% { box-shadow: 0 0 0 0 rgba(34,197,94,0.4); }
    70% { box-shadow: 0 0 0 8px rgba(34,197,94,0); }
    100% { box-shadow: 0 0 0 0 rgba(34,197,94,0); }
}

@keyframes float {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
    100% { transform: translateY(0px); }
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', sans-serif;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #0a0c15 0%, #0f172a 50%, #1a1e2f 100%);
    position: relative;
    overflow: hidden;
}

body::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: radial-gradient(circle at 20% 50%, rgba(34,197,94,0.08) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(16,185,129,0.08) 0%, transparent 50%);
    pointer-events: none;
}

.bg-circle {
    position: absolute;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(34,197,94,0.1), transparent);
    animation: float 8s ease-in-out infinite;
}

.circle-1 { width: 400px; height: 400px; top: -150px; right: -150px; animation-delay: 0s; }
.circle-2 { width: 300px; height: 300px; bottom: -100px; left: -100px; animation-delay: 2s; }
.circle-3 { width: 200px; height: 200px; bottom: 30%; right: 20%; animation-delay: 4s; }

.login-container {
    width: 100%;
    max-width: 450px;
    margin: 20px;
    position: relative;
    z-index: 10;
    animation: fadeInUp 0.8s ease-out;
}

.login-card {
    background: linear-gradient(135deg, rgba(15,23,42,0.95), rgba(26,30,47,0.95));
    backdrop-filter: blur(15px);
    border-radius: 32px;
    padding: 40px 35px;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
    border: 1px solid rgba(34,197,94,0.3);
    transition: all 0.3s ease;
}

.login-card:hover {
    border-color: rgba(34,197,94,0.6);
    box-shadow: 0 30px 60px rgba(34,197,94,0.15);
}

.login-header {
    text-align: center;
    margin-bottom: 35px;
}

/* LOGO LINGKARAN BULAT FULL - UKURAN DIPERKECIL */
.logo-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    margin-bottom: 20px;
}

.logo-circle {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    background: linear-gradient(135deg, #22c55e, #10b981);
    padding: 3px;
    transition: all 0.3s ease;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    animation: glowPulse 2s infinite;
}

.logo-circle:hover {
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

/* GAMBAR FULL TIDAK TERPOTONG */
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
    font-size: 2.3rem;
}

.login-header h2 {
    font-size: 1.8rem;
    font-weight: 800;
    margin-bottom: 8px;
    background: linear-gradient(135deg, #22c55e, #10b981);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.login-header p {
    color: #94a3b8;
    font-size: 0.85rem;
}

.form-group {
    margin-bottom: 24px;
}

.input-wrapper {
    position: relative;
    display: flex;
    align-items: center;
}

.input-icon {
    position: absolute;
    left: 18px;
    color: #22c55e;
    font-size: 1.2rem;
    z-index: 2;
}

.form-control {
    width: 100%;
    padding: 14px 18px 14px 50px;
    font-size: 1rem;
    background: rgba(34,197,94,0.05);
    border: 2px solid rgba(34,197,94,0.2);
    border-radius: 16px;
    color: #f1f5f9;
    font-weight: 500;
    transition: all 0.3s ease;
}

.form-control:focus {
    outline: none;
    border-color: #22c55e;
    background: rgba(34,197,94,0.1);
    box-shadow: 0 0 0 4px rgba(34,197,94,0.1);
}

.form-control::placeholder {
    color: #64748b;
}

.password-toggle {
    position: absolute;
    right: 18px;
    background: transparent;
    border: none;
    color: #22c55e;
    cursor: pointer;
    font-size: 1.1rem;
    padding: 0;
    transition: all 0.3s ease;
    z-index: 2;
}

.password-toggle:hover {
    color: #4ade80;
    transform: scale(1.1);
}

.btn-login {
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, #22c55e, #10b981);
    border: none;
    border-radius: 40px;
    color: white;
    font-weight: 700;
    font-size: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    transition: all 0.3s ease;
    cursor: pointer;
    position: relative;
    overflow: hidden;
    margin-top: 10px;
}

.btn-login::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s ease;
}

.btn-login:hover::before {
    left: 100%;
}

.btn-login:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(34,197,94,0.4);
}

.btn-back {
    width: 100%;
    padding: 12px;
    background: transparent;
    border: 2px solid rgba(34,197,94,0.3);
    border-radius: 40px;
    color: #22c55e;
    font-weight: 600;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    text-decoration: none;
    transition: all 0.3s ease;
    margin-top: 15px;
}

.btn-back:hover {
    background: rgba(34,197,94,0.1);
    border-color: #22c55e;
    transform: translateY(-2px);
    color: #22c55e;
}

.error-alert {
    background: rgba(239,68,68,0.15);
    border: 1px solid rgba(239,68,68,0.3);
    border-radius: 16px;
    padding: 12px 16px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    color: #f87171;
    font-size: 0.85rem;
    animation: fadeInUp 0.3s ease;
}

#loginTransition {
    position: fixed;
    inset: 0;
    background: linear-gradient(135deg, #14532d, #1b5e20);
    z-index: 9999;
    clip-path: circle(0% at 50% 100%);
    transition: 0.8s ease-in-out;
}

#loginTransition.active {
    clip-path: circle(150% at 50% 100%);
}

@media (max-width: 500px) {
    .login-card { padding: 30px 25px; }
    .login-header h2 { font-size: 1.5rem; }
    .logo-circle { width: 80px; height: 80px; }
    .logo-fallback i { font-size: 2rem; }
    .form-control { padding: 12px 16px 12px 45px; font-size: 0.9rem; }
}
</style>
</head>

<body>

<div class="bg-circle circle-1"></div>
<div class="bg-circle circle-2"></div>
<div class="bg-circle circle-3"></div>

<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <div class="logo-wrapper">
                <div class="logo-circle">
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
            <h2>Welcome Back, Admin!</h2>
            <p>Masuk ke dashboard administrator UMPN</p>
        </div>

        <?php if (isset($_GET['error'])): ?>
            <div class="error-alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span>Username atau password salah. Silakan coba lagi.</span>
            </div>
        <?php endif; ?>

        <form action="proses_login_admin.php" method="POST" id="loginForm">
            <div class="form-group">
                <div class="input-wrapper">
                    <i class="bi bi-person-fill input-icon"></i>
                    <input type="text" name="username" class="form-control" placeholder="Username Admin" required autofocus>
                </div>
            </div>

            <div class="form-group">
                <div class="input-wrapper">
                    <i class="bi bi-lock-fill input-icon"></i>
                    <input type="password" name="password" class="form-control" id="password" placeholder="Password" required>
                    <button type="button" class="password-toggle" id="togglePassword">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <button type="button" class="btn-login" onclick="loginAdmin()">
                <i class="bi bi-box-arrow-in-right"></i>
                LOGIN
            </button>

            <a href="dashboard_utama.php" class="btn-back">
                <i class="bi bi-arrow-left"></i>
                Kembali ke Beranda
            </a>
        </form>
    </div>
</div>

<div id="loginTransition"></div>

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

function loginAdmin(){
    const username = document.querySelector('input[name="username"]').value.trim();
    const password = document.querySelector('input[name="password"]').value.trim();
    
    if (!username || !password) {
        const alertDiv = document.createElement('div');
        alertDiv.className = 'error-alert';
        alertDiv.innerHTML = '<i class="bi bi-exclamation-triangle-fill"></i><span>Harap isi username dan password!</span>';
        const form = document.getElementById('loginForm');
        const existingAlert = document.querySelector('.error-alert');
        if (existingAlert) existingAlert.remove();
        form.insertBefore(alertDiv, form.firstChild);
        setTimeout(() => alertDiv.remove(), 3000);
        return;
    }
    
    document.getElementById('loginTransition').classList.add('active');
    setTimeout(() => {
        document.getElementById('loginForm').submit();
    }, 800);
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Enter') loginAdmin();
});

document.addEventListener('DOMContentLoaded', function() {
    document.querySelector('input[name="username"]').focus();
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
</script>

</body>
</html>