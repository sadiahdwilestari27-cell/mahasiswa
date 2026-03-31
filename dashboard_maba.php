<?php
// dashboard_maba.php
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

if (!$maba) {
    session_destroy();
    header("Location: login_maba.php");
    exit();
}

$id_maba = $maba['id_maba'];

// ===== STATUS PEMBAYARAN & DAFTAR ULANG =====
$qBayar = mysqli_query($koneksi,"
SELECT status_daftar_ulang, bukti_transfer 
FROM calon_maba
WHERE id_maba='$id_maba'
");
$bayar = mysqli_fetch_assoc($qBayar);

// Ambil last_login
$last_login = $maba['last_login'] ?? 'Belum pernah login';

// ===== CEK HASIL TES TERBARU =====
$query_hasil = mysqli_query($koneksi,"
SELECT id_hasil, nilai, status_lulus, tanggal_tes 
FROM hasil_tes 
WHERE id_maba='$id_maba' 
ORDER BY tanggal_tes DESC LIMIT 1
");
$hasil_tes = mysqli_fetch_assoc($query_hasil);

// ===== TENTUKAN STATUS KELULUSAN =====
$is_lulus = false;
$nilai_tes = null;
$sudah_tes = false;

if ($hasil_tes) {
    $sudah_tes = true;
    $nilai_tes = $hasil_tes['nilai'];
    $status = strtolower($hasil_tes['status_lulus'] ?? '');
    if ($status == 'lulus' || $nilai_tes >= 80) {
        $is_lulus = true;
    }
}

// ===== CEK APAKAH DATA SUDAH LENGKAP =====
$wajib = ['foto','ijazah_pdf','kartu_keluarga','akte_kelahiran','kartu_pelajar_ktp'];
$data_lengkap = true;
foreach ($wajib as $r) {
    if (empty($maba[$r])) { 
        $data_lengkap = false; 
        break;
    }
}

// ===== STATUS DAFTAR ULANG =====
$status_daftar_ulang = $bayar['status_daftar_ulang'] ?? null;

// ===== TOMBOL AKTIF =====
$tes_aktif = ($data_lengkap && !$sudah_tes);
$pembayaran_aktif = ($sudah_tes && $is_lulus);
$daftar_ulang_aktif = ($status_daftar_ulang == 'diterima');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Mahasiswa - Universitas Mitra Pendidikan Nusantara</title>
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
            background: linear-gradient(135deg, #0a0c15 0%, #0f172a 50%, #1a1e2f 100%);
            font-family: 'Inter', sans-serif;
            color: #f1f5f9;
            min-height: 100vh;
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
            font-size: 1.3rem;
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
        
        .user-menu {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-info {
            color: white;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, #22c55e, #10b981);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            color: white;
        }
        
        .btn-logout {
            background: rgba(34,197,94,0.15);
            color: #22c55e;
            border: 1px solid rgba(34,197,94,0.3);
            padding: 0.5rem 1.5rem;
            border-radius: 40px;
            text-decoration: none;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-logout:hover {
            background: rgba(34,197,94,0.25);
            transform: translateY(-2px);
            color: #4ade80;
            border-color: #22c55e;
        }
        
        .main-content {
            padding: 2rem;
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }
        
        .welcome-card {
            background: linear-gradient(135deg, #0f172a, #1a1e2f);
            color: white;
            border-radius: 28px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(34,197,94,0.3);
        }
        
        .welcome-card h1 {
            background: linear-gradient(135deg, #22c55e, #10b981);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .card {
            border-radius: 20px;
            border: 1px solid rgba(34,197,94,0.2);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
            height: 100%;
            background: linear-gradient(135deg, rgba(15,23,42,0.85), rgba(26,30,47,0.85));
            backdrop-filter: blur(10px);
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(34,197,94,0.15);
            border-color: rgba(34,197,94,0.4);
        }
        
        .card-body {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }
        
        .card-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            display: inline-block;
        }
        
        .card-title {
            font-size: 0.85rem;
            color: #22c55e;
            margin-bottom: 0.5rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .card-text {
            font-size: 1.1rem;
            font-weight: 600;
            color: #f1f5f9;
            margin-bottom: 0;
        }
        
        .card-status {
            display: inline-block;
            padding: 0.35rem 1rem;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-top: 0.25rem;
            width: auto;
            max-width: 100%;
        }
        
        .status-pending, 
        .status-menunggu,
        .status-belum-upload {
            background: rgba(245,158,11,0.2);
            color: #fbbf24;
            border: 1px solid rgba(245,158,11,0.3);
        }
        
        .status-ditolak {
            background: rgba(239,68,68,0.2);
            color: #f87171;
            border: 1px solid rgba(239,68,68,0.3);
        }
        
        .status-diterima {
            background: rgba(34,197,94,0.2);
            color: #4ade80;
            border: 1px solid rgba(34,197,94,0.3);
        }
        
        .status-lengkap {
            background: rgba(34,197,94,0.2);
            color: #4ade80;
            border: 1px solid rgba(34,197,94,0.3);
        }
        
        .status-lulus {
            background: rgba(34,197,94,0.2);
            color: #4ade80;
            border: 1px solid rgba(34,197,94,0.3);
        }
        
        .action-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .btn-action, 
        .btn-action-disabled {
            flex: 0 0 auto;
            width: calc((100% / 6) - (1rem * 5 / 6));
            min-width: 140px;
            padding: 0.75rem 0.5rem;
            border-radius: 40px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            box-sizing: border-box;
            text-align: center;
            font-size: 0.9rem;
        }
        
        /* WARNA SAMA UNTUK SEMUA TOMBOL AKTIF */
        .btn-action {
            background: linear-gradient(135deg, #22c55e, #10b981);
            color: white;
            border: none;
        }
        
        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(34,197,94,0.4);
            color: white;
        }
        
        .btn-action-disabled {
            background: rgba(34,197,94,0.1);
            color: #64748b;
            border: 2px solid rgba(34,197,94,0.2);
            cursor: not-allowed;
            pointer-events: none;
            opacity: 0.6;
        }
        
        .info-section {
            background: linear-gradient(135deg, rgba(15,23,42,0.85), rgba(26,30,47,0.85));
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            margin-bottom: 2rem;
            border: 1px solid rgba(34,197,94,0.2);
        }
        
        .info-section h4 {
            color: #22c55e !important;
        }
        
        .info-item {
            padding: 1rem 0;
            border-bottom: 1px solid rgba(34,197,94,0.2);
        }
        
        .info-item:last-child {
            border-bottom: none;
        }
        
        .info-label {
            font-weight: 600;
            color: #22c55e;
            margin-bottom: 0.25rem;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }
        
        .info-value {
            color: #cbd5e1;
        }
        
        .alert {
            border-radius: 16px;
            border: none;
        }
        
        .alert-danger {
            background: rgba(239,68,68,0.15);
            color: #f87171;
            border: 1px solid rgba(239,68,68,0.3);
        }
        
        .alert-success {
            background: rgba(34,197,94,0.15);
            color: #4ade80;
            border: 1px solid rgba(34,197,94,0.3);
        }
        
        .alert-warning {
            background: rgba(245,158,11,0.15);
            color: #fbbf24;
            border: 1px solid rgba(245,158,11,0.3);
        }
        
        .alert-info {
            background: rgba(34,197,94,0.1);
            color: #4ade80;
            border: 1px solid rgba(34,197,94,0.2);
        }
        
        .badge {
            padding: 0.35rem 0.8rem;
            border-radius: 30px;
            font-weight: 600;
        }
        
        .badge.bg-success {
            background: rgba(34,197,94,0.2) !important;
            color: #4ade80 !important;
            border: 1px solid rgba(34,197,94,0.3);
        }
        
        .badge.bg-warning {
            background: rgba(245,158,11,0.2) !important;
            color: #fbbf24 !important;
            border: 1px solid rgba(245,158,11,0.3);
        }
        
        .badge.bg-danger {
            background: rgba(239,68,68,0.2) !important;
            color: #f87171 !important;
            border: 1px solid rgba(239,68,68,0.3);
        }
        
        @media (max-width: 1100px) {
            .btn-action, .btn-action-disabled {
                width: calc((100% / 4) - (1rem * 3 / 4));
            }
        }
        
        @media (max-width: 992px) {
            .dashboard-cards {
                grid-template-columns: repeat(2, 1fr);
            }
            .btn-action, .btn-action-disabled {
                width: calc((100% / 3) - (1rem * 2 / 3));
            }
        }
        
        @media (max-width: 768px) {
            .btn-action, .btn-action-disabled {
                width: calc((100% / 2) - (1rem * 1 / 2));
            }
        }
        
        @media (max-width: 576px) {
            .dashboard-cards {
                grid-template-columns: 1fr;
            }
            .btn-action, .btn-action-disabled {
                width: 100%;
            }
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
    </style>
</head>
<body>
   <!-- Navbar -->
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand" href="dashboard_maba.php">
            <i class="bi bi-mortarboard me-2"></i>Universitas Mitra Pendidikan Nusantara
        </a>
        
        <div class="user-menu">
            <div class="user-info">
                <div class="user-avatar">
                    <?php 
                    if(!empty($maba['foto']) && file_exists("uploads/foto/" . $maba['foto'])): 
                    ?>
                        <img src="uploads/foto/<?= htmlspecialchars($maba['foto']) ?>?t=<?= time() ?>" 
                             style="width: 36px; height: 36px; border-radius: 50%; object-fit: cover;">
                    <?php else: ?>
                        <i class="bi bi-person"></i>
                    <?php endif; ?>
                </div>
                <div>
                    <div class="fw-semibold" style="color: #f1f5f9;"><?= htmlspecialchars($maba['nama']) ?></div>
                    <small style="color: #94a3b8;">ID: PMB<?= str_pad($maba['id_maba'], 5, '0', STR_PAD_LEFT) ?></small>
                </div>
            </div>
            <a href="logout_maba.php" class="btn-logout">
                <i class="bi bi-box-arrow-right me-1"></i>Logout
            </a>
        </div>
    </div>
</nav>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Welcome Card -->
        <div class="welcome-card">
            <h1 class="mb-3">Selamat Datang, <?= htmlspecialchars($maba['nama']) ?>! </h1>
            <p class="mb-0" style="color: #94a3b8;">Anda login sebagai calon mahasiswa Universitas Mitra Pendidikan Nusantara</p>
        </div>
        
        <!-- 4 STATUS CARDS -->
        <div class="dashboard-cards">
            <!-- Card 1: Status Pendaftaran -->
            <div class="card">
                <div class="card-body">
                    <div class="card-icon text-primary">
                        <i class="bi bi-file-earmark-text" style="color: #22c55e;"></i>
                    </div>
                    <h5 class="card-title">Status Pendaftaran</h5>
                    <span class="card-status status-<?= $maba['status'] ?? 'pending' ?>">
                        <?= strtoupper($maba['status'] ?? 'PENDING') ?>
                    </span>
                </div>
            </div>
            
            <!-- Card 2: Program Studi -->
            <div class="card">
                <div class="card-body">
                    <div class="card-icon text-success">
                        <i class="bi bi-book" style="color: #22c55e;"></i>
                    </div>
                    <h5 class="card-title">Program Studi</h5>
                    <p class="card-text"><?= htmlspecialchars($maba['jurusan'] ?? 'Belum memilih') ?></p>
                </div>
            </div>
            
            <!-- Card 3: Hasil Tes -->
            <div class="card">
                <div class="card-body">
                    <div class="card-icon text-warning">
                        <i class="bi bi-graph-up" style="color: #22c55e;"></i>
                    </div>
                    <h5 class="card-title">Hasil Tes</h5>
                    <?php if(!$sudah_tes): ?>
                        <span class="card-status status-belum-upload">BELUM TES</span>
                    <?php elseif($is_lulus): ?>
                        <span class="card-status status-lulus">LULUS (<?= $nilai_tes ?>)</span>
                    <?php else: ?>
                        <span class="card-status status-ditolak">TIDAK LULUS (<?= $nilai_tes ?>)</span>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Card 4: Kelengkapan Data -->
            <div class="card">
                <div class="card-body">
                    <div class="card-icon text-info">
                        <i class="bi bi-folder-check" style="color: #22c55e;"></i>
                    </div>
                    <h5 class="card-title">Kelengkapan Data</h5>
                    <?php if($data_lengkap): ?>
                        <span class="card-status status-lengkap">LENGKAP</span>
                    <?php else: ?>
                        <span class="card-status status-belum-upload">BELUM LENGKAP</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- ACTION BUTTONS - 6 KOTAK DENGAN WARNA SAMA -->
        <div class="action-buttons">
            <!-- 1. Ganti Password -->
            <a href="ganti_password.php" class="btn-action">
                <i class="bi bi-key"></i> Ganti Password
            </a>

            <!-- 2. Lengkapi Data -->
            <a href="lengkapi_data.php" class="btn-action">
                <i class="bi bi-person-lines-fill"></i> Lengkapi Data
            </a>
            
            <!-- 3. Ikuti Tes Online -->
            <?php if ($tes_aktif): ?>
                <a href="tes_online.php" class="btn-action">
                    <i class="bi bi-pencil-square"></i> Ikuti Tes Online
                </a>
            <?php else: ?>
                <span class="btn-action-disabled">
                    <i class="bi bi-pencil-square"></i> Ikuti Tes Online
                </span>
            <?php endif; ?>
            
            <!-- 4. Lihat Hasil Tes -->
            <a href="hasil_tes_maba.php" class="btn-action">
                <i class="bi bi-graph-up"></i> Lihat Hasil Tes
            </a>
            
            <!-- 5. PEMBAYARAN - WARNA SAMA SEPERTI TOMBOL LAINNYA -->
            <?php if($pembayaran_aktif): ?>
                <a href="pembayaran.php" class="btn-action">
                    <i class="bi bi-cash-coin"></i> Pembayaran
                </a>
            <?php else: ?>
                <span class="btn-action-disabled">
                    <i class="bi bi-cash-coin"></i> Pembayaran
                </span>
            <?php endif; ?>
            
            <!-- 6. DAFTAR ULANG - WARNA SAMA SEPERTI TOMBOL LAINNYA -->
            <?php if($pembayaran_aktif): ?>
                <a href="daftarulang_maba.php" class="btn-action">
                    <i class="bi bi-journal-check"></i> Daftar Ulang
                </a>
            <?php else: ?>
                <span class="btn-action-disabled">
                    <i class="bi bi-journal-check"></i> Daftar Ulang
                </span>
            <?php endif; ?>
        </div>
        
        <!-- Information Section -->
        <div class="info-section">
            <h4 class="mb-4">
                <i class="bi bi-info-circle me-2"></i>Informasi Mahasiswa
            </h4>

            <div class="row">
                <div class="col-md-6">
                    <div class="info-item">
                        <div class="info-label">Nama Lengkap</div>
                        <div class="info-value"><?= htmlspecialchars($maba['nama'] ?? '-') ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Kewarganegaraan</div>
                        <div class="info-value"><?= htmlspecialchars($maba['kewarganegaraan'] ?? '-') ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">NIK</div>
                        <div class="info-value"><?= htmlspecialchars($maba['nik'] ?? '-') ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Jenis Kelamin</div>
                        <div class="info-value"><?= isset($maba['jenis_kelamin']) ? ($maba['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan') : '-' ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Tempat Lahir</div>
                        <div class="info-value"><?= htmlspecialchars($maba['tempat_lahir'] ?? '-') ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Tanggal Lahir</div>
                        <div class="info-value"><?= htmlspecialchars($maba['tanggal_lahir'] ?? '-') ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Agama</div>
                        <div class="info-value"><?= htmlspecialchars($maba['agama'] ?? '-') ?></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-item">
                        <div class="info-label">Alamat Lengkap</div>
                        <div class="info-value"><?= htmlspecialchars($maba['alamat'] ?? '-') ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Asal Sekolah</div>
                        <div class="info-value"><?= htmlspecialchars($maba['asal_sekolah'] ?? '-') ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Program Studi</div>
                        <div class="info-value"><?= htmlspecialchars($maba['jurusan'] ?? '-') ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Email</div>
                        <div class="info-value"><?= htmlspecialchars($maba['email'] ?? '-') ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Username</div>
                        <div class="info-value"><?= htmlspecialchars($maba['username'] ?? '-') ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Status Pendaftaran</div>
                        <div class="info-value">
                            <span class="badge bg-<?= ($maba['status']=='diterima'?'success':($maba['status']=='ditolak'?'danger':'warning')) ?>">
                                <?= strtoupper($maba['status'] ?? 'pending') ?>
                            </span>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Tanggal Daftar</div>
                        <div class="info-value"><?= isset($maba['tanggal_daftar']) ? date('d F Y', strtotime($maba['tanggal_daftar'])) : '-' ?></div>
                    </div>
                </div>
            </div>
        </div>
    
        <!-- Status Alerts -->
        <?php if (!$data_lengkap): ?>
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <strong>Perhatian!</strong> Data Anda belum lengkap. Silakan lengkapi data terlebih dahulu untuk dapat mengikuti tes online.
                <a href="lengkapi_data.php" class="alert-link" style="color: #fbbf24;">Lengkapi Data</a>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php elseif($sudah_tes && !$is_lulus): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-x-circle me-2"></i>
                <strong>Maaf, Anda tidak lulus seleksi!</strong> Nilai Anda: <?= $nilai_tes ?>. Minimal nilai kelulusan adalah 80.
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php elseif($sudah_tes && $is_lulus): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-trophy me-2"></i>
                <strong>Selamat! Anda LULUS seleksi!</strong> Nilai Anda: <?= $nilai_tes ?>. Silakan lanjutkan ke tahap pembayaran dan daftar ulang.
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        <?php if (($maba['status'] ?? 'pending') == 'ditolak'): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-x-circle me-2"></i>
                <strong>Maaf, Anda DITOLAK</strong> - Silakan coba lagi di periode pendaftaran berikutnya.
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
</body>
</html>