<?php
// daftar_success.php
session_start();

if (!isset($_SESSION['daftar_success']) || !$_SESSION['daftar_success']) {
    header("Location: Pendaftaran_User.php");
    exit();
}

$data = $_SESSION['daftar_data'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pendaftaran Berhasil - Universitas Mitra Pendidikan Nusantara</title>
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
            --success-color: #22c55e;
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
        
        .success-container {
            max-width: 700px;
            width: 100%;
            position: relative;
            z-index: 1;
        }
        
        .success-card {
            background: linear-gradient(135deg, rgba(15,23,42,0.95), rgba(26,30,47,0.95));
            backdrop-filter: blur(10px);
            border-radius: 28px;
            padding: 3rem;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.4);
            text-align: center;
            border: 1px solid rgba(34,197,94,0.3);
            transition: all 0.3s ease;
        }
        
        .success-card:hover {
            border-color: rgba(34,197,94,0.5);
            box-shadow: 0 30px 60px rgba(34,197,94,0.1);
        }
        
        .success-icon {
            font-size: 5rem;
            color: var(--success-color);
            margin-bottom: 1.5rem;
            animation: bounce 1s ease infinite alternate;
            filter: drop-shadow(0 5px 15px rgba(34,197,94,0.3));
        }
        
        @keyframes bounce {
            from { transform: translateY(0); }
            to { transform: translateY(-10px); }
        }
        
        .success-title {
            font-weight: 900;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #22c55e, #10b981);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        .success-subtitle {
            color: var(--text-gray);
            margin-bottom: 2rem;
            font-size: 1.1rem;
        }
        
        .info-card {
            background: rgba(34,197,94,0.08);
            border-radius: 20px;
            padding: 2rem;
            margin: 2rem 0;
            text-align: left;
            border-left: 5px solid #22c55e;
            border: 1px solid rgba(34,197,94,0.2);
        }
        
        .info-card h5 {
            color: #22c55e !important;
        }
        
        .info-item {
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(34,197,94,0.2);
        }
        
        .info-item:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }
        
        .info-label {
            font-weight: 600;
            color: #22c55e;
            display: block;
            margin-bottom: 0.25rem;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }
        
        .info-value {
            color: var(--text-light);
            font-size: 1.1rem;
            font-weight: 500;
        }
        
        .password-box {
            background: linear-gradient(135deg, #14532d, #1b5e20);
            color: white;
            padding: 1rem;
            border-radius: 12px;
            font-family: monospace;
            font-size: 1.2rem;
            letter-spacing: 2px;
            margin: 1rem 0;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 1px solid rgba(34,197,94,0.5);
        }
        
        .password-box:hover {
            background: linear-gradient(135deg, #1b5e20, #14532d);
            transform: scale(1.02);
            box-shadow: 0 5px 15px rgba(34,197,94,0.3);
        }
        
        .alert-warning {
            background: rgba(245,158,11,0.15);
            border-color: rgba(245,158,11,0.3);
            color: #fbbf24;
            border-radius: 16px;
        }
        
        .alert-warning i {
            color: #fbbf24;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #22c55e, #10b981);
            border: none;
            padding: 0.875rem 2rem;
            border-radius: 40px;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(34,197,94,0.4);
            background: linear-gradient(135deg, #16a34a, #15803d);
        }
        
        .btn-outline-primary {
            border: 2px solid rgba(34,197,94,0.4);
            color: #22c55e;
            padding: 0.875rem 2rem;
            border-radius: 40px;
            font-weight: 600;
            background: transparent;
            transition: all 0.3s ease;
        }
        
        .btn-outline-primary:hover {
            background: rgba(34,197,94,0.1);
            color: #4ade80;
            border-color: #22c55e;
            transform: translateY(-2px);
        }
        
        .step-guide {
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid rgba(34,197,94,0.2);
        }
        
        .step-guide h6 {
            color: #22c55e !important;
        }
        
        .step-item {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .step-number {
            background: linear-gradient(135deg, #22c55e, #10b981);
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            margin-right: 1rem;
            font-size: 0.85rem;
        }
        
        .step-item span {
            color: var(--text-gray);
        }
        
        .text-muted {
            color: var(--text-gray) !important;
        }
        
        .text-center.text-muted.mt-4 small {
            color: #64748b !important;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .success-card {
                padding: 2rem;
            }
            
            .info-card {
                padding: 1.5rem;
            }
            
            .password-box {
                font-size: 1rem;
                padding: 0.75rem;
            }
            
            .btn-primary, .btn-outline-primary {
                padding: 0.75rem 1.5rem;
                font-size: 1rem;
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
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #10b981, #059669);
        }
    </style>
</head>
<body>
    <div class="success-container">
        <div class="success-card">
            <i class="bi bi-check-circle-fill success-icon"></i>
            <h1 class="success-title">Pendaftaran Berhasil!</h1>
            <p class="success-subtitle">Selamat, Anda telah terdaftar sebagai calon mahasiswa Universitas Mitra Pendidikan Nusantara</p>
            
            <div class="info-card">
                <h5 class="mb-4" style="color: #22c55e;">
                    <i class="bi bi-person-badge me-2"></i>Informasi Pendaftaran Anda
                </h5>
                
                <div class="info-item">
                    <span class="info-label">ID Test</span>
                    <span class="info-value"><?= str_pad($data['id_maba'], 5, '0', STR_PAD_LEFT) ?></span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Nama Lengkap</span>
                    <span class="info-value"><?= htmlspecialchars($data['nama']) ?></span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Email</span>
                    <span class="info-value"><?= htmlspecialchars($data['email']) ?></span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">NIK</span>
                    <span class="info-value"><?= htmlspecialchars($data['nik']) ?></span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Username untuk Login</span>
                    <span class="info-value"><?= htmlspecialchars($data['username']) ?></span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Password Sementara</span>
                    <div class="password-box">
                        <?= htmlspecialchars($data['password']) ?>
                    </div>
                </div>
                
                <div class="alert alert-warning mt-3">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-exclamation-triangle-fill me-3 fs-4"></i>
                        <div>
                            <strong class="d-block mb-1">Catat dan Simpan Password Anda!</strong>
                            <span>Password ini digunakan untuk login ke sistem tes online. Password tidak dapat diambil kembali.</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <p class="text-muted mb-4">
                <i class="bi bi-info-circle me-2"></i>
                Tim admin kami akan menghubungi Anda melalui email untuk informasi selanjutnya.
            </p>
            
            <div class="step-guide">
                <h6 class="mb-3" style="color: #22c55e;">
                    <i class="bi bi-list-ol me-2"></i>Langkah Selanjutnya
                </h6>
                
                <div class="step-item">
                    <div class="step-number">1</div>
                    <span>Login ke sistem dengan username dan password di atas</span>
                </div>
                <div class="step-item">
                    <div class="step-number">2</div>
                    <span>Ikuti tes online sesuai jadwal yang diberikan</span>
                </div>
                <div class="step-item">
                    <div class="step-number">3</div>
                    <span>Tunggu pengumuman hasil seleksi melalui email</span>
                </div>
            </div>
            
            <div class="d-grid gap-3 mt-4">
                <a href="login_maba.php" class="btn btn-primary">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Login ke Sistem Tes Online
                </a>
                <a href="dashboard_utama.php" class="btn btn-outline-primary">
                    <i class="bi bi-house me-2"></i>Kembali ke Beranda
                </a>
            </div>
        </div>
        
        <div class="text-center text-muted mt-4">
            <small>
                <i class="bi bi-headset me-1"></i>
                Butuh bantuan? Hubungi panitia PMB: (021) 1234-5678 | pmb@ucn.ac.id
            </small>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-copy password ke clipboard saat diklik
        const passwordBox = document.querySelector('.password-box');
        if (passwordBox) {
            passwordBox.addEventListener('click', function() {
                const password = this.textContent.trim();
                
                // Copy ke clipboard
                navigator.clipboard.writeText(password).then(function() {
                    const originalText = this.textContent;
                    const originalBg = this.style.background;
                    this.textContent = '✓ Tersalin ke clipboard!';
                    this.style.background = '#22c55e';
                    
                    setTimeout(() => {
                        this.textContent = originalText;
                        this.style.background = originalBg;
                    }, 2000);
                }.bind(this)).catch(function() {
                    alert('Gagal menyalin password. Silakan salin manual.');
                });
            });
        }
        
        // Cetak halaman jika diinginkan
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey && e.key === 'p') {
                e.preventDefault();
                if (confirm('Cetak informasi pendaftaran?')) {
                    window.print();
                }
            }
        });
    </script>
    
    <?php
    // Clear session data setelah ditampilkan
    unset($_SESSION['daftar_success']);
    unset($_SESSION['daftar_data']);
    ?>
</body>
</html>