<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['admin'])) {
    header("Location: auth/login_admin.php");
    exit();
}
$admin = $_SESSION['admin'];
$query = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$admin'");
$data_admin = mysqli_fetch_assoc($query);

if (!$data_admin) {
    die("Gagal ambil data admin dari database ❌");
}

// Ambil statistik dari database
$total_mahasiswa = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM calon_maba");
$total_mahasiswa = mysqli_fetch_assoc($total_mahasiswa)['total'];

$mahasiswa_baru = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM calon_maba WHERE DATE(tanggal_daftar) = CURDATE()");
$mahasiswa_baru = mysqli_fetch_assoc($mahasiswa_baru)['total'];

$mahasiswa_diterima = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM calon_maba WHERE status = 'diterima'");
$mahasiswa_diterima = mysqli_fetch_assoc($mahasiswa_diterima)['total'];

$mahasiswa_pending = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM calon_maba WHERE status = 'pending'");
$mahasiswa_pending = mysqli_fetch_assoc($mahasiswa_pending)['total'];

// Ambil 5 mahasiswa terbaru
$mahasiswa_terbaru = mysqli_query($koneksi, "SELECT * FROM calon_maba ORDER BY tanggal_daftar DESC LIMIT 5");
Date_default_timezone_set('Asia/Jakarta');
$last_update = date('d/m/Y H:i:s');
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin - Green Gradient</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

<style>
@keyframes gradientShift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

@keyframes float {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
    100% { transform: translateY(0px); }
}

@keyframes pulse {
    0% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.05); opacity: 0.9; }
    100% { transform: scale(1); opacity: 1; }
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes blink {
    0% { opacity: 1; }
    50% { opacity: 0.5; }
    100% { opacity: 1; }
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #0a0c15 0%, #0f172a 50%, #1a1e2f 100%);
    color: #f1f5f9;
    min-height: 100vh;
    position: relative;
    overflow-x: hidden;
}

body::before {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: radial-gradient(circle at 20% 50%, rgba(34,197,94,0.12) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(16,185,129,0.12) 0%, transparent 50%),
                radial-gradient(circle at 40% 20%, rgba(34,197,94,0.08) 0%, transparent 50%);
    pointer-events: none;
    z-index: 0;
}

/* SIDEBAR */
.sidebar {
    background: linear-gradient(180deg, #0a0c15 0%, #0f172a 70%, #1a1e2f 100%) !important;
    backdrop-filter: blur(10px);
    border-right: 1px solid rgba(34,197,94,0.2);
    position: fixed;
    z-index: 100;
}

.sidebar .nav-link {
    color: #94a3b8 !important;
    transition: all 0.3s ease;
    margin: 5px 0;
    border-radius: 12px;
}

.sidebar .nav-link:hover {
    color: #22c55e !important;
    transform: translateX(5px);
    background: rgba(34,197,94,0.1);
}

.sidebar .nav-link.active {
    background: linear-gradient(90deg, rgba(34,197,94,0.2), rgba(34,197,94,0.05)) !important;
    color: #22c55e !important;
    border-left: 3px solid #22c55e;
}

.content {
    margin-left: 280px;
    padding: 30px 35px 50px;
    position: relative;
    z-index: 1;
    animation: slideIn 0.6s ease-out;
}

/* TOPBAR */
.topbar {
    background: linear-gradient(135deg, rgba(15,23,42,0.95), rgba(26,30,47,0.95));
    backdrop-filter: blur(20px);
    border-radius: 28px;
    padding: 20px 30px;
    margin-bottom: 35px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border: 1px solid rgba(34,197,94,0.3);
    box-shadow: 0 15px 35px rgba(0,0,0,0.3);
    transition: all 0.3s ease;
}

.topbar:hover {
    border-color: rgba(34,197,94,0.6);
    transform: translateY(-2px);
}

.welcome h4 {
    margin: 0;
    font-weight: 800;
    background: linear-gradient(135deg, #22c55e, #10b981, #059669);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    font-size: 1.5rem;
}

.welcome p {
    margin: 5px 0 0;
    font-size: 0.85rem;
    color: #94a3b8;
}

.date-badge {
    background: linear-gradient(135deg, rgba(34,197,94,0.2), rgba(16,185,129,0.1));
    padding: 8px 20px;
    border-radius: 40px;
    border: 1px solid rgba(34,197,94,0.4);
    color: #22c55e;
    font-weight: 500;
}

/* STATS CARDS */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 25px;
    margin-bottom: 35px;
}

.stat-card {
    background: linear-gradient(135deg, rgba(15,23,42,0.85), rgba(26,30,47,0.85));
    backdrop-filter: blur(10px);
    border-radius: 28px;
    padding: 22px;
    border: 1px solid rgba(34,197,94,0.2);
    transition: all 0.4s ease;
    cursor: pointer;
    position: relative;
    overflow: hidden;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #22c55e, #10b981, #059669);
    transform: scaleX(0);
    transition: transform 0.4s ease;
}

.stat-card:hover::before {
    transform: scaleX(1);
}

.stat-card:hover {
    transform: translateY(-8px);
    border-color: rgba(34,197,94,0.5);
    box-shadow: 0 20px 35px -10px rgba(34,197,94,0.3);
}

.stat-icon {
    width: 55px;
    height: 55px;
    background: linear-gradient(135deg, rgba(34,197,94,0.2), rgba(16,185,129,0.1));
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 18px;
    font-size: 1.8rem;
    color: #22c55e;
    transition: all 0.3s;
}

.stat-card:hover .stat-icon {
    transform: scale(1.1);
    background: linear-gradient(135deg, rgba(34,197,94,0.3), rgba(16,185,129,0.2));
}

.stat-number {
    font-size: 2.3rem;
    font-weight: 800;
    background: linear-gradient(135deg, #ffffff, #22c55e);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    line-height: 1;
    margin-bottom: 8px;
}

.stat-title {
    font-weight: 600;
    color: #dae1cb;
    margin-bottom: 5px;
    font-size: 1rem;
}

.stat-desc {
    color: #64748b;
    font-size: 0.75rem;
}

/* WELCOME CARD */
.welcome-card {
    background: linear-gradient(135deg, #0f172a, #1a1e2f);
    border-radius: 28px;
    padding: 0;
    margin-bottom: 35px;
    border: 1px solid rgba(34,197,94,0.3);
    overflow: hidden;
    transition: all 0.3s;
}

.welcome-card:hover {
    transform: translateY(-3px);
    border-color: rgba(34,197,94,0.5);
    box-shadow: 0 15px 35px rgba(34,197,94,0.15);
}

.welcome-card-inner {
    background: linear-gradient(135deg, rgba(34,197,94,0.05), transparent);
    padding: 28px;
}

.welcome-card h3 {
    font-weight: 800;
    background: linear-gradient(135deg, #22c55e, #10b981);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    margin-bottom: 10px;
}

.badge-group .badge {
    padding: 8px 16px;
    border-radius: 30px;
    font-weight: 500;
}

.badge-total {
    background: linear-gradient(135deg, #22c55e, #10b981);
    color: white;
}

/* TABLE - PERBAIKAN AGAR TEKS TERBACA */
.table-section {
    margin-top: 35px;
}

.table-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.table-header h3 {
    font-weight: 700;
    background: linear-gradient(135deg, #22c55e, #10b981);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    margin: 0;
    font-size: 1.3rem;
}

.table-container {
    background: linear-gradient(135deg, rgba(15,23,42,0.95), rgba(26,30,47,0.95));
    backdrop-filter: blur(10px);
    border-radius: 24px;
    overflow: hidden;
    border: 1px solid rgba(34,197,94,0.3);
    transition: all 0.3s;
}

.table {
    margin-bottom: 0;
    color: #e2e8f0;
}

.table thead th {
    background: linear-gradient(180deg, rgba(34,197,94,0.15), rgba(34,197,94,0.08));
    color: #22c55e;
    font-weight: 600;
    padding: 15px 20px;
    border-bottom: 1px solid rgba(34,197,94,0.3);
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.table tbody td {
    padding: 15px 20px;
    vertical-align: middle;
    border-bottom: 1px solid rgba(255,255,255,0.08);
    color: #e2e8f0;
    font-size: 0.9rem;
}

.table tbody tr:hover {
    background: linear-gradient(90deg, rgba(34,197,94,0.15), rgba(34,197,94,0.05));
}

.table tbody tr:hover td {
    color: white;
}

.table tbody .fw-semibold {
    color: #f1f5f9;
    font-weight: 600;
}

.user-avatar {
    width: 45px;
    height: 45px;
    background: linear-gradient(135deg, #22c55e, #10b981);
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 700;
    font-size: 1rem;
    transition: all 0.3s;
    flex-shrink: 0;
}

.user-avatar:hover {
    transform: scale(1.05);
    box-shadow: 0 5px 15px rgba(34,197,94,0.3);
}

/* STATUS BADGES */
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 14px;
    border-radius: 30px;
    font-size: 0.75rem;
    font-weight: 600;
}

.status-diterima {
    background: linear-gradient(135deg, rgba(34,197,94,0.25), rgba(16,185,129,0.15));
    color: #4ade80;
    border: 1px solid rgba(34,197,94,0.4);
}

.status-pending {
    background: linear-gradient(135deg, rgba(245,158,11,0.25), rgba(245,158,11,0.15));
    color: #fbbf24;
    border: 1px solid rgba(245,158,11,0.4);
}

.status-ditolak {
    background: linear-gradient(135deg, rgba(239,68,68,0.25), rgba(239,68,68,0.15));
    color: #f87171;
    border: 1px solid rgba(239,68,68,0.4);
}

.status-badge i {
    font-size: 0.7rem;
}

/* QUICK ACTIONS */
.quick-actions {
    margin-top: 35px;
}

.actions-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-top: 20px;
}

.action-btn {
    background: linear-gradient(135deg, rgba(15,23,42,0.85), rgba(26,30,47,0.85));
    backdrop-filter: blur(10px);
    border: 1px solid rgba(34,197,94,0.2);
    border-radius: 20px;
    padding: 25px 20px;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    text-decoration: none;
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
}

.action-btn::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #22c55e, #10b981, #059669);
    transform: scaleX(0);
    transition: transform 0.4s ease;
}

.action-btn:hover::after {
    transform: scaleX(1);
}

.action-btn:hover {
    transform: translateY(-5px);
    border-color: rgba(34,197,94,0.5);
    box-shadow: 0 15px 30px rgba(34,197,94,0.2);
}

.action-btn i {
    font-size: 2.2rem;
    background: linear-gradient(135deg, #22c55e, #10b981);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    margin-bottom: 12px;
    transition: all 0.3s;
}

.action-btn:hover i {
    transform: scale(1.1);
}

.action-btn span {
    font-weight: 600;
    font-size: 0.9rem;
    color: #e2e8f0;
}

.action-btn small {
    font-size: 0.7rem;
    color: #64748b;
}

/* INFO CARD - DIPERBAIKI LEBIH MENARIK */
.info-card {
    background: linear-gradient(135deg, #0f172a, #1a1e2f);
    border-radius: 24px;
    padding: 0;
    margin-top: 35px;
    border: 1px solid rgba(34,197,94,0.3);
    overflow: hidden;
    transition: all 0.3s;
}

.info-card:hover {
    border-color: rgba(34,197,94,0.6);
    transform: translateY(-3px);
    box-shadow: 0 15px 30px rgba(34,197,94,0.15);
}

.info-card-inner {
    padding: 25px 30px;
    background: linear-gradient(135deg, rgba(34,197,94,0.05), transparent);
}

.info-stats {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
}

.info-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 10px 20px;
    background: rgba(255,255,255,0.03);
    border-radius: 16px;
    transition: all 0.3s;
}

.info-item:hover {
    background: rgba(34,197,94,0.1);
    transform: translateX(5px);
}

.info-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, rgba(34,197,94,0.2), rgba(16,185,129,0.1));
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: #22c55e;
}

.info-content h4 {
    margin: 0;
    font-size: 0.8rem;
    color: #94a3b8;
    font-weight: 500;
    letter-spacing: 0.5px;
}

.info-content p {
    margin: 5px 0 0;
    font-size: 0.9rem;
    font-weight: 600;
    color: #f1f5f9;
}

.status-dot {
    width: 10px;
    height: 10px;
    background: #22c55e;
    border-radius: 50%;
    animation: blink 1.5s infinite;
}

/* RESPONSIVE */
@media (max-width: 1200px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .actions-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 992px) {
    .content {
        margin-left: 0;
        padding: 20px;
    }
    
    .info-stats {
        flex-direction: column;
        align-items: stretch;
    }
    
    .info-item {
        justify-content: center;
    }
}

@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .actions-grid {
        grid-template-columns: 1fr;
    }
    
    .topbar {
        flex-direction: column;
        text-align: center;
        gap: 10px;
    }
    
    .table-header {
        flex-direction: column;
        gap: 10px;
        text-align: center;
    }
}

/* SCROLLBAR */
::-webkit-scrollbar {
    width: 8px;
    height: 8px;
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

<?php include 'components/sidebar.php'; ?>

<div class="content">

<!-- TOPBAR -->
<div class="topbar">
    <div class="welcome">
        <h4>✨ Selamat Datang, <?= htmlspecialchars($data_admin['username']) ?>!</h4>
        <p>Dashboard Admin - Universitas Mitra Pendidikan Nusantara</p>
    </div>
    <div class="date-badge">
        <i class="bi bi-calendar3 me-2"></i> <?= date('d F Y') ?>
    </div>
</div>

<!-- WELCOME CARD -->
<div class="welcome-card">
    <div class="welcome-card-inner">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h3>🌿 Dashboard Admin Aktif</h3>
                <p class="mb-3" style="color: #94a3b8;">
                    Selamat datang di Panel Admin PMB. Kelola pendaftaran mahasiswa baru dengan mudah dan efisien.
                </p>
                <div class="badge-group d-flex gap-2 flex-wrap">
                    <span class="badge badge-total">📊 Total: <?= $total_mahasiswa ?> Mahasiswa</span>
                    <span class="badge bg-success">✅ Diterima: <?= $mahasiswa_diterima ?></span>
                    <span class="badge bg-warning text-dark">⏳ Pending: <?= $mahasiswa_pending ?></span>
                </div>
            </div>
            <div class="col-md-4 text-center">
                <div class="p-3">
                    <i class="bi bi-shield-check" style="font-size: 4rem; color: #22c55e;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- STATS CARDS -->
<div class="stats-grid">
    <div class="stat-card" onclick="location.href='kelola_maba.php'">
        <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
        <div class="stat-number"><?= $total_mahasiswa ?></div>
        <div class="stat-title">Total Mahasiswa</div>
        <div class="stat-desc">Seluruh calon mahasiswa terdaftar</div>
    </div>
    
    <div class="stat-card" onclick="location.href='kelola_maba.php?status=diterima'">
        <div class="stat-icon"><i class="bi bi-check-circle-fill"></i></div>
        <div class="stat-number"><?= $mahasiswa_diterima ?></div>
        <div class="stat-title">Diterima</div>
        <div class="stat-desc">Telah lolos seleksi</div>
    </div>
    
    <div class="stat-card" onclick="location.href='kelola_maba.php?status=pending'">
        <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
        <div class="stat-number"><?= $mahasiswa_pending ?></div>
        <div class="stat-title">Pending</div>
        <div class="stat-desc">Menunggu verifikasi</div>
    </div>
    
    <div class="stat-card" onclick="location.href='kelola_maba.php?status=ditolak'">
        <div class="stat-icon"><i class="bi bi-x-circle-fill"></i></div>
        <div class="stat-number">
            <?php 
                $ditolak = $total_mahasiswa - $mahasiswa_diterima - $mahasiswa_pending;
                echo $ditolak > 0 ? $ditolak : 0;
            ?>
        </div>
        <div class="stat-title">Ditolak</div>
        <div class="stat-desc">Tidak memenuhi syarat</div>
    </div>
</div>

<!-- MAHASISWA TERBARU - PERBAIKAN TEKS TERBACA -->
<div class="table-section">
    <div class="table-header">
        <h3><i class="bi bi-person-plus me-2"></i> Mahasiswa Terbaru</h3>
        <a href="kelola_maba.php" class="btn btn-sm" style="background: linear-gradient(135deg, #22c55e, #10b981); color: white; border-radius: 30px; padding: 8px 20px; transition: all 0.3s;">Lihat Semua →</a>
    </div>
    
    <div class="table-container">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 30%">Nama</th>
                        <th style="width: 25%">Email</th>
                        <th style="width: 20%">Jurusan</th>
                        <th style="width: 15%">Tanggal Daftar</th>
                        <th style="width: 10%">Status</th>
                    </thead>
                <tbody>
                    <?php if(mysqli_num_rows($mahasiswa_terbaru) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($mahasiswa_terbaru)): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="user-avatar">
                                        <?= strtoupper(substr($row['nama'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <div class="fw-semibold" style="color: #000000;"><?= htmlspecialchars($row['nama']) ?></div>
                                        <small style="color: #000000;">@<?= htmlspecialchars($row['username']) ?></small>
                                    </div>
                                </div>
                            </td>
                            <td style="color: #000000;"><?= htmlspecialchars($row['email']) ?></td>
                            <td style="color: #000000;"><?= htmlspecialchars($row['jurusan'] ?? 'Belum pilih') ?></td>
                            <td style="color: #000000;"><?= date('d/m/Y', strtotime($row['tanggal_daftar'])) ?></td>
                            <td>
                                <?php if($row['status'] == 'diterima'): ?>
                                    <span class="status-badge status-diterima"><i class="bi bi-check-circle-fill"></i> DITERIMA</span>
                                <?php elseif($row['status'] == 'pending'): ?>
                                    <span class="status-badge status-pending"><i class="bi bi-clock-fill"></i> PENDING</span>
                                <?php else: ?>
                                    <span class="status-badge status-ditolak"><i class="bi bi-x-circle-fill"></i> DITOLAK</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-5" style="color: #94a3b8;">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                Belum ada data mahasiswa
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- QUICK ACTIONS -->
<div class="quick-actions">
    <div class="table-header">
        <h3><i class="bi bi-lightning-charge-fill me-2"></i> Aksi Cepat</h3>
    </div>
    
    <div class="actions-grid">
        <a href="kelola_maba.php" class="action-btn">
            <i class="bi bi-people"></i>
            <span>Kelola Mahasiswa</span>
            <small>Lihat & edit data</small>
        </a>
        <a href="daftar_ulang.php" class="action-btn">
            <i class="bi bi-check2-circle"></i>
            <span>Verifikasi Data</span>
            <small>Validasi daftar ulang</small>
        </a>
        <a href="hasil_tes.php" class="action-btn">
            <i class="bi bi-clipboard-data"></i>
            <span>Input Hasil Tes</span>
            <small>Kelola nilai tes</small>
        </a>
    </div>
</div>

<!-- INFO CARD - DIPERBAIKI LEBIH MENARIK -->
<div class="info-card">
    <div class="info-card-inner">
        <div class="info-stats">
            <div class="info-item">
                <div class="info-icon">
                    <i class="bi bi-info-circle-fill"></i>
                </div>
                <div class="info-content">
                    <h4>INFORMASI SISTEM</h4>
                    <p>Sistem berjalan normal | Keamanan terjamin</p>
                </div>
            </div>
            
            <div class="info-item">
                <div class="info-icon">
                    <i class="bi bi-clock-fill"></i>
                </div>
                <div class="info-content">
                    <h4>UPDATE TERAKHIR</h4>
                    <p><?= $last_update ?></p>
                </div>
            </div>
            
            <div class="info-item">
                <div class="info-icon">
                    <i class="bi bi-database"></i>
                </div>
                <div class="info-content">
                    <h4>DATA STORAGE</h4>
                    <p><?= $total_mahasiswa ?> Records</p>
                </div>
            </div>
        </div>
    </div>
</div>

</div>
</body>
</html>