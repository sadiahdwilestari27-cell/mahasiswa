<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['id_maba'])){
    header("Location: login_maba.php");
    exit;
}

$id_maba = intval($_SESSION['id_maba']);

// ===== CEK KAPAN BISA LIHAT HASIL (3 DETIK SAJA) =====
$query_waktu = "SELECT 
    tanggal_tes,
    DATE_ADD(tanggal_tes, INTERVAL 3 SECOND) as waktu_buka
    FROM hasil_tes 
    WHERE id_maba = $id_maba 
    ORDER BY tanggal_tes DESC 
    LIMIT 1";
$waktu_result = mysqli_query($koneksi, $query_waktu);
$waktu = mysqli_fetch_assoc($waktu_result);

// JIKA ADA DATA TES
if($waktu) {
    $waktu_buka = strtotime($waktu['waktu_buka']); // +3 detik dari waktu tes
    $waktu_sekarang = time();
    
    // Hitung sisa waktu sampai bisa lihat hasil
    $sisa_detik = $waktu_buka - $waktu_sekarang;
    
    // JIKA BELUM WAKTUNYA (masih dalam masa tunggu 3 detik)
    if($sisa_detik > 0) {
        $tanggal_tes = date('d/m/Y H:i:s', strtotime($waktu['tanggal_tes']));
        $tanggal_buka = date('d/m/Y H:i:s', $waktu_buka);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Hasil Tes Terkunci</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', sans-serif;
    min-height: 100vh;
    background: linear-gradient(135deg, #0a0c15 0%, #0f172a 50%, #1a1e2f 100%);
    display: flex;
    justify-content: center;
    align-items: center;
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

.popup-card {
    background: linear-gradient(135deg, rgba(15,23,42,0.95), rgba(26,30,47,0.95));
    backdrop-filter: blur(10px);
    border-radius: 28px;
    padding: 40px 36px;
    width: 500px;
    max-width: 95%;
    box-shadow: 0 30px 80px rgba(0, 0, 0, 0.4);
    text-align: center;
    animation: fadeIn 0.5s ease;
    border: 1px solid rgba(34,197,94,0.3);
    position: relative;
    z-index: 1;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: scale(0.95);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

.popup-card h4 {
    font-weight: 800;
    background: linear-gradient(135deg, #22c55e, #10b981);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    margin-bottom: 15px;
    font-size: 24px;
}

.popup-card p {
    font-size: 14px;
    color: #94a3b8;
    margin-bottom: 20px;
}

.popup-icon {
    font-size: 70px;
    margin-bottom: 15px;
    color: #f59e0b;
}

.info-tes {
    background: rgba(34,197,94,0.08);
    border-radius: 20px;
    padding: 15px;
    margin: 20px 0;
    text-align: left;
    border: 1px solid rgba(34,197,94,0.2);
}

.info-tes-item {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    border-bottom: 1px dashed rgba(34,197,94,0.2);
}

.info-tes-item:last-child {
    border-bottom: none;
}

.info-tes-label {
    color: #94a3b8;
    font-size: 13px;
}

.info-tes-value {
    font-weight: 700;
    color: #22c55e;
    font-size: 14px;
}

.timer-box {
    background: linear-gradient(135deg, #14532d, #1b5e20);
    color: white;
    padding: 25px 20px;
    border-radius: 24px;
    margin: 20px 0;
    animation: pulse 1s infinite;
    border: 1px solid rgba(34,197,94,0.5);
}

@keyframes pulse {
    0% {
        transform: scale(1);
        box-shadow: 0 5px 20px rgba(34,197,94,0.2);
    }
    50% {
        transform: scale(1.02);
        box-shadow: 0 8px 30px rgba(34,197,94,0.4);
    }
    100% {
        transform: scale(1);
        box-shadow: 0 5px 20px rgba(34,197,94,0.2);
    }
}

.timer-display {
    font-size: 48px;
    font-weight: 800;
    letter-spacing: 5px;
    font-family: 'Courier New', monospace;
}

.timer-text {
    font-size: 13px;
    opacity: 0.9;
    margin-top: 8px;
}

.timer-label {
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 10px;
}

.btn-dashboard-outline {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    background: rgba(34,197,94,0.15);
    color: #22c55e;
    border: 1px solid rgba(34,197,94,0.3);
    border-radius: 40px;
    padding: 14px 26px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    width: 100%;
    transition: all 0.2s ease;
    margin-top: 10px;
}

.btn-dashboard-outline:hover {
    background: rgba(34,197,94,0.25);
    color: #4ade80;
    transform: translateY(-2px);
    border-color: #22c55e;
}

.alert-warning-custom {
    background: rgba(245,158,11,0.15);
    color: #fbbf24;
    border-radius: 16px;
    padding: 12px;
    margin-top: 15px;
    font-size: 13px;
    display: flex;
    align-items: center;
    gap: 8px;
    border: 1px solid rgba(245,158,11,0.3);
}

.loading-spinner {
    display: inline-block;
    width: 20px;
    height: 20px;
    border: 2px solid rgba(34,197,94,0.3);
    border-radius: 50%;
    border-top-color: #22c55e;
    animation: spin 0.8s linear infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}
</style>
</head>
<body>

<div class="popup-card">
    <div class="popup-icon">
        <i class="bi bi-hourglass-split"></i>
    </div>
    <h4>Memproses Hasil Tes</h4>
    <p>Hasil tes sedang diproses, mohon tunggu <strong><?= $sisa_detik ?> detik</strong></p>
    
    <div class="info-tes">
        <div class="info-tes-item">
            <span class="info-tes-label">Waktu Mengerjakan Tes</span>
            <span class="info-tes-value"><?= $tanggal_tes ?> WIB</span>
        </div>
        <div class="info-tes-item">
            <span class="info-tes-label">Hasil Akan Ditampilkan</span>
            <span class="info-tes-value"><?= $tanggal_buka ?> WIB</span>
        </div>
    </div>
    
    <div class="timer-box">
        <div class="timer-label">⏳ Menampilkan hasil dalam:</div>
        <div class="timer-display" id="timerDisplay">
            <?= sprintf("%02d", $sisa_detik) ?>
        </div>
        <div class="timer-text">detik tersisa</div>
    </div>
    
    <div class="alert-warning-custom">
        <i class="bi bi-info-circle-fill"></i> 
        Sistem akan otomatis menampilkan hasil setelah <?= $sisa_detik ?> detik.
    </div>
    
    <a href="dashboard_maba.php" class="btn-dashboard-outline">
        <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
    </a>
</div>

<script>
let countdownSeconds = <?= $sisa_detik ?>;
const timerDisplay = document.getElementById('timerDisplay');

function updateTimer() {
    if (countdownSeconds <= 0) {
        clearInterval(timerInterval);
        timerDisplay.innerHTML = '<div class="loading-spinner"></div>';
        document.querySelector('.timer-label').innerHTML = '🔄 Memuat hasil...';
        setTimeout(() => {
            window.location.reload();
        }, 500);
        return;
    }
    
    timerDisplay.textContent = countdownSeconds.toString().padStart(2, '0');
    countdownSeconds--;
}

const timerInterval = setInterval(updateTimer, 1000);
updateTimer();
</script>

</body>
</html>
<?php
exit;
    }
}

// ===== JIKA SUDAH BISA LIHAT HASIL (LEWAT 3 DETIK) =====
$query = "
SELECT 
  c.nama,
  c.email,
  c.jurusan,
  h.nilai,
  h.jumlah_benar,
  h.jumlah_salah,
  h.total_soal,
  h.durasi_detik,
  h.tanggal_tes,
  h.status_lulus
FROM calon_maba c
LEFT JOIN hasil_tes h ON c.id_maba = h.id_maba
WHERE c.id_maba = $id_maba
ORDER BY h.tanggal_tes DESC
LIMIT 1
";

$data = mysqli_query($koneksi, $query);
$row = mysqli_fetch_assoc($data);

/* ===== JIKA BELUM ADA HASIL TES ===== */
if(!$row || $row['nilai'] === null){
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Hasil Tes</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', sans-serif;
    min-height: 100vh;
    background: linear-gradient(135deg, #0a0c15 0%, #0f172a 50%, #1a1e2f 100%);
    display: flex;
    justify-content: center;
    align-items: center;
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

.popup-card {
    background: linear-gradient(135deg, rgba(15,23,42,0.95), rgba(26,30,47,0.95));
    backdrop-filter: blur(10px);
    border-radius: 28px;
    padding: 40px 36px;
    width: 420px;
    max-width: 92%;
    box-shadow: 0 30px 80px rgba(0, 0, 0, 0.4);
    text-align: center;
    animation: fadeIn 0.5s ease;
    border: 1px solid rgba(34,197,94,0.3);
    position: relative;
    z-index: 1;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: scale(0.95);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

.popup-card h4 {
    font-weight: 800;
    background: linear-gradient(135deg, #22c55e, #10b981);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    margin-bottom: 10px;
}

.popup-card p {
    font-size: 14px;
    color: #94a3b8;
    margin-bottom: 22px;
}

.popup-icon {
    font-size: 64px;
    margin-bottom: 12px;
    color: #22c55e;
}

.btn-dashboard-outline {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    background: rgba(34,197,94,0.15);
    color: #22c55e;
    border: 1px solid rgba(34,197,94,0.3);
    border-radius: 40px;
    padding: 14px 26px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    width: 100%;
    transition: all 0.2s ease;
}

.btn-dashboard-outline:hover {
    background: rgba(34,197,94,0.25);
    color: #4ade80;
    transform: translateY(-2px);
    border-color: #22c55e;
}
</style>
</head>
<body>

<div class="popup-card">
    <div class="popup-icon">
        <i class="bi bi-pencil-square"></i>
    </div>
    <h4>Belum Ada Hasil Tes</h4>
    <p>Silakan kerjakan tes terlebih dahulu untuk melihat hasil seleksi kamu.</p>
    
    <a href="dashboard_maba.php" class="btn-dashboard-outline">
        <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
    </a>
</div>

</body>
</html>
<?php
exit;
}

/* ===== STATUS OTOMATIS DARI NILAI ===== */
$nilai = (int)$row['nilai'];

if($nilai >= 80){
    $status = "LULUS";
    $badge_class = "badge-lulus";
    $score_class = "score-green";
    $is_lulus = true;
} else {
    $status = "TIDAK LULUS";
    $badge_class = "badge-tidak";
    $score_class = "score-red";
    $is_lulus = false;
}

$menit = floor($row['durasi_detik'] / 60);
$detik = $row['durasi_detik'] % 60;

// Ambil inisial untuk avatar
$inisial = strtoupper(substr($row['nama'], 0, 1));
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Hasil Tes Saya</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', sans-serif;
    min-height: 100vh;
    background: linear-gradient(135deg, #0a0c15 0%, #0f172a 50%, #1a1e2f 100%);
    display: flex;
    justify-content: center;
    align-items: center;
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

/* ===== CARD ===== */
.card-main {
    background: linear-gradient(135deg, rgba(15,23,42,0.95), rgba(26,30,47,0.95));
    backdrop-filter: blur(10px);
    border-radius: 28px;
    padding: 34px 38px;
    width: 720px;
    max-width: 95%;
    box-shadow: 0 30px 80px rgba(0, 0, 0, 0.4);
    animation: slideUp 0.5s ease;
    border: 1px solid rgba(34,197,94,0.3);
    position: relative;
    z-index: 1;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* ===== HEADER ===== */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 22px;
}

.header h4 {
    font-weight: 800;
    margin: 0;
    background: linear-gradient(135deg, #22c55e, #10b981);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    font-size: 24px;
}

.badge-status-top {
    padding: 7px 18px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.4px;
}

.badge-lulus {
    background: linear-gradient(135deg, #22c55e, #10b981);
    color: white;
}

.badge-tidak {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
}

/* ===== PROFILE ===== */
.profile {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 20px;
}

.avatar {
    width: 56px;
    height: 56px;
    border-radius: 50%;
    background: linear-gradient(135deg, #22c55e, #10b981);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    font-weight: 600;
}

.profile-info b {
    display: block;
    font-size: 18px;
    color: #f1f5f9;
}

.profile-info span {
    font-size: 13px;
    color: #94a3b8;
}

/* ===== INFO GRID ===== */
.info-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 14px;
    margin: 22px 0;
}

.info-box {
    background: rgba(34,197,94,0.05);
    border-radius: 16px;
    padding: 12px 16px;
    border-left: 4px solid #22c55e;
    transition: all 0.3s ease;
    border: 1px solid rgba(34,197,94,0.2);
}

.info-box:hover {
    transform: translateX(5px);
    background: rgba(34,197,94,0.1);
}

.info-box span {
    font-size: 12px;
    color: #94a3b8;
    display: block;
    margin-bottom: 4px;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.info-box b {
    font-size: 16px;
    font-weight: 700;
    color: #f1f5f9;
}

/* ===== SCORE ===== */
.score-wrap {
    border-radius: 24px;
    padding: 26px;
    text-align: center;
    color: white;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
    margin-top: 10px;
    animation: bounceIn 0.6s ease;
}

@keyframes bounceIn {
    0% {
        opacity: 0;
        transform: scale(0.8);
    }
    50% {
        opacity: 0.8;
        transform: scale(1.05);
    }
    100% {
        opacity: 1;
        transform: scale(1);
    }
}

.score-wrap h1 {
    font-size: 64px;
    margin: 0;
    font-weight: 900;
    line-height: 1;
}

.score-wrap span {
    font-size: 14px;
    opacity: 0.9;
    letter-spacing: 1px;
}

.score-green {
    background: linear-gradient(135deg, #14532d, #1b5e20) !important;
}

.score-red {
    background: linear-gradient(135deg, #7f1d1d, #dc2626) !important;
}

/* ===== FOOTER ===== */
.footer {
    margin-top: 22px;
    font-size: 13px;
    color: #94a3b8;
    text-align: center;
    padding-top: 10px;
    border-top: 1px dashed rgba(34,197,94,0.2);
}

/* ===== BUTTON CONTAINER ===== */
.button-container {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-top: 28px;
}

/* ===== TOMBOL PAYMENT ===== */
.btn-payment-green {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
    background: linear-gradient(135deg, #22c55e, #10b981);
    color: white;
    border: none;
    border-radius: 40px;
    padding: 14px 0;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none;
    width: 100%;
    transition: 0.2s;
    box-shadow: 0 4px 12px rgba(34,197,94,0.2);
}

.btn-payment-green:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 18px rgba(34,197,94,0.3);
    color: white;
}

.btn-payment-red {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
    background: rgba(239,68,68,0.2);
    color: #f87171;
    border: 1px solid rgba(239,68,68,0.3);
    border-radius: 40px;
    padding: 14px 0;
    font-size: 14px;
    font-weight: 700;
    width: 100%;
    cursor: not-allowed;
    opacity: 0.9;
}

/* ===== TOMBOL OUTLINE ===== */
.btn-dashboard-outline {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
    background: rgba(34,197,94,0.15);
    color: #22c55e;
    border: 1px solid rgba(34,197,94,0.3);
    border-radius: 40px;
    padding: 14px 0;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    width: 100%;
    transition: all 0.2s ease;
}

.btn-dashboard-outline:hover {
    background: rgba(34,197,94,0.25);
    color: #4ade80;
    transform: translateY(-2px);
    border-color: #22c55e;
}

@media (max-width: 576px) {
    .info-grid {
        grid-template-columns: 1fr;
    }
    
    .card-main {
        padding: 24px;
    }
    
    .score-wrap h1 {
        font-size: 48px;
    }
    
    .header {
        flex-direction: column;
        align-items: start;
        gap: 10px;
    }
}

/* Animasi untuk nilai */
@keyframes countUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.score-wrap h1 {
    animation: countUp 0.8s ease;
}
</style>
</head>
<body>

<div class="card-main">
    <div class="header">
        <h4><i class="bi bi-graph-up"></i> Hasil Tes Masuk</h4>
        <div class="badge-status-top <?= $badge_class ?>">
            <?= $status ?>
        </div>
    </div>

    <div class="profile">
        <div class="avatar">
            <?= $inisial ?>
        </div>
        <div class="profile-info">
            <b><?= htmlspecialchars($row['nama']) ?></b>
            <span><?= htmlspecialchars($row['email']) ?></span>
        </div>
    </div>

    <div class="info-grid">
        <div class="info-box">
            <span>Jurusan</span>
            <b><?= htmlspecialchars($row['jurusan']) ?></b>
        </div>
        <div class="info-box">
            <span>Tanggal Tes</span>
            <b><?= date('d/m/Y H:i:s', strtotime($row['tanggal_tes'])) ?></b>
        </div>
        <div class="info-box">
            <span>Jawaban Benar</span>
            <b><?= $row['jumlah_benar'] ?> dari <?= $row['total_soal'] ?></b>
        </div>
        <div class="info-box">
            <span>Jawaban Salah</span>
            <b><?= $row['jumlah_salah'] ?></b>
        </div>
        <div class="info-box">
            <span>Waktu Pengerjaan</span>
            <b><?= $menit ?> menit <?= $detik ?> detik</b>
        </div>
        <div class="info-box">
            <span>Status Seleksi</span>
            <b><?= $status ?></b>
        </div>
    </div>

    <div class="score-wrap <?= $score_class ?>">
        <h1><?= $row['nilai'] ?></h1>
        <span>NILAI AKHIR</span>
    </div>

    <div class="footer">
        <i class="bi bi-info-circle"></i> Jika ada kendala, silakan hubungi admin PMB.
    </div>

    <div class="button-container">
        <?php if($is_lulus): ?>
            <a href="pembayaran.php" class="btn-payment-green">
                <i class="bi bi-cash"></i> Lanjut Pembayaran
            </a>
        <?php else: ?>
            <button class="btn-payment-red" 
                    onclick="alert('Maaf, Anda tidak lulus seleksi dan tidak dapat melanjutkan ke tahap pembayaran.')">
                <i class="bi bi-x-circle"></i> Pembayaran Tidak Tersedia
            </button>
        <?php endif; ?>

        <a href="dashboard_maba.php" class="btn-dashboard-outline">
            <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>
</div>

<script>
// Animasi count up untuk nilai
document.addEventListener('DOMContentLoaded', function() {
    const nilaiElement = document.querySelector('.score-wrap h1');
    const nilaiAkhir = <?= $row['nilai'] ?>;
    let currentNilai = 0;
    
    const interval = setInterval(() => {
        if (currentNilai < nilaiAkhir) {
            currentNilai++;
            nilaiElement.textContent = currentNilai;
        } else {
            clearInterval(interval);
        }
    }, 20);
});
</script>

</body>
</html>
<?php
?>