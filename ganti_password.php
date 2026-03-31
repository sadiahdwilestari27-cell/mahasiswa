<?php
// ganti_password.php
session_start();
include "koneksi.php";

// Cek jika belum login
if (!isset($_SESSION['maba'])) {
    header("Location: login_maba.php");
    exit();
}

$username = $_SESSION['maba'];
$query = mysqli_query($koneksi, "SELECT * FROM calon_maba WHERE username = '$username'");
$maba = mysqli_fetch_assoc($query);

$error = '';
$success = '';

// Proses ganti password
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $password_lama = $_POST['password_lama'];
    $password_baru = $_POST['password_baru'];
    $konfirmasi_password = $_POST['konfirmasi_password'];
    
    // Validasi input
    if (empty($password_lama) || empty($password_baru) || empty($konfirmasi_password)) {
        $error = "Semua field harus diisi!";
    } elseif ($password_baru != $konfirmasi_password) {
        $error = "Password baru dan konfirmasi password tidak cocok!";
    } elseif (strlen($password_baru) < 6) {
        $error = "Password baru minimal 6 karakter!";
    } else {
        // Verifikasi password lama
        if (password_verify($password_lama, $maba['password_hash'])) {
            // Hash password baru
            $password_hash_baru = password_hash($password_baru, PASSWORD_DEFAULT);
            
            // Update password di database
            $update_query = "UPDATE calon_maba SET password_hash = '$password_hash_baru' WHERE username = '$username'";
            
            if (mysqli_query($koneksi, $update_query)) {
                $success = "Password berhasil diubah!";
                
                // Update data user
                $query = mysqli_query($koneksi, "SELECT * FROM calon_maba WHERE username = '$username'");
                $maba = mysqli_fetch_assoc($query);
            } else {
                $error = "Gagal mengubah password: " . mysqli_error($koneksi);
            }
        } else {
            $error = "Password lama salah!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ganti Password - Universitas Mitra Pendidikan Nusantara</title>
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
        
        .navbar {
            background: linear-gradient(135deg, #0a0c15, #0f172a);
            padding: 1rem 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            border-bottom: 1px solid rgba(34,197,94,0.2);
            position: relative;
            z-index: 100;
        }
        
        .navbar-brand {
            font-weight: 800;
            color: white !important;
            font-size: 1.1rem;
            background: linear-gradient(135deg, #22c55e, #10b981);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        .navbar-brand i {
            background: none;
            -webkit-background-clip: unset;
            background-clip: unset;
            color: #22c55e;
        }
        
        .navbar .text-white {
            color: #f1f5f9 !important;
        }
        
        .main-content {
            max-width: 600px;
            margin: 2rem auto;
            padding: 0 1rem;
            position: relative;
            z-index: 1;
        }
        
        .password-card {
            background: linear-gradient(135deg, rgba(15,23,42,0.95), rgba(26,30,47,0.95));
            backdrop-filter: blur(10px);
            border-radius: 28px;
            padding: 2.5rem;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(34,197,94,0.3);
            transition: all 0.3s ease;
        }
        
        .password-card:hover {
            border-color: rgba(34,197,94,0.5);
            box-shadow: 0 30px 60px rgba(34,197,94,0.1);
        }
        
        .password-title {
            color: #22c55e;
            font-weight: 800;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(34,197,94,0.2);
        }
        
        .form-label {
            font-weight: 600;
            color: #22c55e;
            margin-bottom: 0.5rem;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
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
        
        .btn-primary {
            background: linear-gradient(135deg, #22c55e, #10b981);
            border: none;
            padding: 0.875rem 2rem;
            border-radius: 40px;
            font-weight: 700;
            transition: all 0.3s ease;
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(34,197,94,0.4);
            background: linear-gradient(135deg, #16a34a, #15803d);
        }
        
        .btn-secondary {
            border-radius: 40px;
            padding: 0.875rem 2rem;
            background: transparent;
            border: 2px solid rgba(34,197,94,0.4);
            color: #22c55e;
            transition: all 0.3s ease;
        }
        
        .btn-secondary:hover {
            background: rgba(34,197,94,0.1);
            color: #4ade80;
            border-color: #22c55e;
            transform: translateY(-2px);
        }
        
        .input-group {
            position: relative;
        }
        
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #22c55e;
            background: none;
            border: none;
            z-index: 10;
        }
        
        .password-toggle:hover {
            color: #4ade80;
        }
        
        .alert {
            border-radius: 12px;
            border: none;
        }
        
        .alert-success {
            background: rgba(34,197,94,0.15);
            color: #4ade80;
            border: 1px solid rgba(34,197,94,0.3);
        }
        
        .alert-danger {
            background: rgba(239,68,68,0.15);
            color: #f87171;
            border: 1px solid rgba(239,68,68,0.3);
        }
        
        .password-strength {
            height: 5px;
            background: rgba(34,197,94,0.2);
            border-radius: 5px;
            margin-top: 5px;
            overflow: hidden;
        }
        
        .strength-meter {
            height: 100%;
            width: 0%;
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        
        .strength-weak {
            background: #ef4444;
        }
        
        .strength-medium {
            background: #f59e0b;
        }
        
        .strength-strong {
            background: #22c55e;
        }
        
        .password-rules {
            background: rgba(34,197,94,0.08);
            border-radius: 12px;
            padding: 1rem;
            margin-top: 1rem;
            font-size: 0.85rem;
            border: 1px solid rgba(34,197,94,0.2);
        }
        
        .password-rules p {
            color: #22c55e;
        }
        
        .password-rules ul {
            margin-bottom: 0;
            padding-left: 1.2rem;
        }
        
        .password-rules li {
            margin-bottom: 0.25rem;
            color: #94a3b8;
        }
        
        .rule-valid {
            color: #4ade80 !important;
        }
        
        .rule-invalid {
            color: #94a3b8 !important;
        }
        
        .text-success {
            color: #4ade80 !important;
        }
        
        .text-danger {
            color: #f87171 !important;
        }
        
        /* Responsive */
        @media (max-width: 576px) {
            .password-card {
                padding: 1.5rem;
            }
            
            .btn-primary, .btn-secondary {
                padding: 0.75rem 1rem;
                font-size: 0.9rem;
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
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard_maba.php">
                <i class="bi bi-arrow-left me-2"></i>Kembali ke Dashboard
            </a>
            <div class="text-white">
                <i class="bi bi-person-circle me-2"></i><?= htmlspecialchars($maba['nama']) ?>
            </div>
        </div>
    </nav>
    
    <!-- Main Content -->
    <div class="main-content">
        <div class="password-card">
            <h2 class="password-title">
                <i class="bi bi-key me-2"></i>Ganti Password
            </h2>
            
            <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i><?= $success ?>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i><?= $error ?>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <form method="POST" id="passwordForm">
                <div class="mb-4">
                    <label class="form-label">Password Lama</label>
                    <div class="input-group">
                        <input type="password" class="form-control" name="password_lama" id="password_lama" required>
                        <button type="button" class="password-toggle" data-target="password_lama">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="form-label">Password Baru</label>
                    <div class="input-group">
                        <input type="password" class="form-control" name="password_baru" id="password_baru" required>
                        <button type="button" class="password-toggle" data-target="password_baru">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <div class="password-strength">
                        <div class="strength-meter" id="strengthMeter"></div>
                    </div>
                    <div class="password-rules">
                        <p class="mb-2"><strong>Ketentuan Password:</strong></p>
                        <ul>
                            <li id="rule-length" class="rule-invalid">Minimal 6 karakter</li>
                            <li id="rule-uppercase" class="rule-invalid">Mengandung huruf besar (A-Z)</li>
                            <li id="rule-lowercase" class="rule-invalid">Mengandung huruf kecil (a-z)</li>
                            <li id="rule-number" class="rule-invalid">Mengandung angka (0-9)</li>
                        </ul>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="form-label">Konfirmasi Password Baru</label>
                    <div class="input-group">
                        <input type="password" class="form-control" name="konfirmasi_password" id="konfirmasi_password" required>
                        <button type="button" class="password-toggle" data-target="konfirmasi_password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <div class="mt-2" id="passwordMatch"></div>
                </div>
                
                <div class="d-flex gap-3 mt-4">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-check-circle me-2"></i>Simpan Password Baru
                    </button>
                    <a href="dashboard_maba.php" class="btn btn-secondary">
                        <i class="bi bi-x-circle me-2"></i>Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle show/hide password
        document.querySelectorAll('.password-toggle').forEach(button => {
            button.addEventListener('click', function() {
                const targetId = this.getAttribute('data-target');
                const input = document.getElementById(targetId);
                const icon = this.querySelector('i');
                
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.className = 'bi bi-eye-slash';
                } else {
                    input.type = 'password';
                    icon.className = 'bi bi-eye';
                }
            });
        });
        
        // Password strength checker
        const passwordInput = document.getElementById('password_baru');
        const strengthMeter = document.getElementById('strengthMeter');
        const rules = {
            length: document.getElementById('rule-length'),
            uppercase: document.getElementById('rule-uppercase'),
            lowercase: document.getElementById('rule-lowercase'),
            number: document.getElementById('rule-number')
        };
        
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let strength = 0;
            
            // Check password rules
            const hasLength = password.length >= 6;
            const hasUppercase = /[A-Z]/.test(password);
            const hasLowercase = /[a-z]/.test(password);
            const hasNumber = /[0-9]/.test(password);
            
            // Update rule indicators
            updateRule(rules.length, hasLength);
            updateRule(rules.uppercase, hasUppercase);
            updateRule(rules.lowercase, hasLowercase);
            updateRule(rules.number, hasNumber);
            
            // Calculate strength
            if (hasLength) strength += 25;
            if (hasUppercase) strength += 25;
            if (hasLowercase) strength += 25;
            if (hasNumber) strength += 25;
            
            // Update strength meter
            strengthMeter.style.width = strength + '%';
            
            // Update strength meter color
            if (strength < 50) {
                strengthMeter.className = 'strength-meter strength-weak';
            } else if (strength < 75) {
                strengthMeter.className = 'strength-meter strength-medium';
            } else {
                strengthMeter.className = 'strength-meter strength-strong';
            }
        });
        
        function updateRule(element, isValid) {
            if (isValid) {
                element.classList.remove('rule-invalid');
                element.classList.add('rule-valid');
            } else {
                element.classList.remove('rule-valid');
                element.classList.add('rule-invalid');
            }
        }
        
        // Password confirmation check
        const confirmInput = document.getElementById('konfirmasi_password');
        const passwordMatch = document.getElementById('passwordMatch');
        
        confirmInput.addEventListener('input', function() {
            const password = passwordInput.value;
            const confirm = this.value;
            
            if (confirm === '') {
                passwordMatch.innerHTML = '';
                return;
            }
            
            if (password === confirm) {
                passwordMatch.innerHTML = '<span class="text-success"><i class="bi bi-check-circle me-1"></i>Password cocok</span>';
            } else {
                passwordMatch.innerHTML = '<span class="text-danger"><i class="bi bi-x-circle me-1"></i>Password tidak cocok</span>';
            }
        });
        
        // Form validation
        document.getElementById('passwordForm').addEventListener('submit', function(e) {
            const passwordLama = document.getElementById('password_lama').value;
            const passwordBaru = document.getElementById('password_baru').value;
            const konfirmasi = document.getElementById('konfirmasi_password').value;
            
            if (!passwordLama || !passwordBaru || !konfirmasi) {
                e.preventDefault();
                alert('Semua field harus diisi!');
                return false;
            }
            
            if (passwordBaru.length < 6) {
                e.preventDefault();
                alert('Password baru minimal 6 karakter!');
                return false;
            }
            
            if (passwordBaru !== konfirmasi) {
                e.preventDefault();
                alert('Password baru dan konfirmasi password tidak cocok!');
                return false;
            }
            
            if (passwordBaru === passwordLama) {
                e.preventDefault();
                alert('Password baru harus berbeda dengan password lama!');
                return false;
            }
            
            return true;
        });
    </script>
</body>
</html>