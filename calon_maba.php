<?php
session_start();

$conn = mysqli_connect("localhost","root","","mahasiswa",3306);
if(!$conn){
    die("Koneksi gagal: ".mysqli_connect_error());
}

$total     = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM calon_maba"))[0];
$pending   = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM calon_maba WHERE status='pending'"))[0];
$diterima  = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM calon_maba WHERE status='diterima'"))[0];
$ditolak   = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM calon_maba WHERE status='ditolak'"))[0];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

<style>
@keyframes slideIn {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes blink {
    0% { opacity: 1; }
    50% { opacity: 0.5; }
    100% { opacity: 1; }
}

:root{
    --bg-main: linear-gradient(135deg, #0a0c15 0%, #0f172a 50%, #1a1e2f 100%);
    --nav-bg: linear-gradient(135deg, #0a0c15, #0f172a);
    --card-bg: linear-gradient(135deg, rgba(15,23,42,0.85), rgba(26,30,47,0.85));
    --text-main: #f1f5f9;
    --accent: #22c55e;
    --accent-light: #4ade80;
    --accent-dark: #10b981;
    --shadow-main: 0 15px 35px rgba(0,0,0,0.3);
    --border-glow: rgba(34,197,94,0.3);
}

body.dark{
    --bg-main: linear-gradient(135deg, #020617 0%, #0f172a 55%, #020617 100%);
    --nav-bg: linear-gradient(135deg, #020617, #0f172a);
    --card-bg: linear-gradient(135deg, rgba(2,6,23,0.85), rgba(15,23,42,0.85));
    --text-main: #e5e7eb;
    --accent: #60a5fa;
    --shadow-main: 0 35px 90px rgba(0,0,0,.8);
}

body{
    margin:0;
    min-height:100vh;
    font-family:'Inter','Segoe UI',Arial,sans-serif;
    background: var(--bg-main);
    color: var(--text-main);
    transition:.35s ease;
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

.topbar{
    position: fixed;
    top:18px;
    left:240px;
    right:24px;
    height:74px;
    background: linear-gradient(135deg, rgba(15,23,42,0.95), rgba(26,30,47,0.95));
    backdrop-filter: blur(18px);
    border-radius:24px;
    display:flex;
    justify-content:center;
    align-items:center;
    gap:42px;
    z-index:100;
    box-shadow:0 22px 55px rgba(0,0,0,.45);
    border:1px solid rgba(34,197,94,0.3);
}
.nav-link{
    color:white;
    text-decoration:none;
    font-weight:500;
    font-size:15px;
    display:flex;
    align-items:center;
    gap:10px;
    padding:12px 24px;
    border-radius:16px;
    transition:.25s ease;
    opacity:.95;
}
.nav-link:hover{
    opacity:1;
    background: rgba(34,197,94,0.2);
    transform: translateY(-2px) scale(1.06);
}
.theme-toggle{
    position:absolute;
    right:22px;
    cursor:pointer;
    font-size:20px;
    color:white;
    opacity:.9;
    transition:.25s;
}
.theme-toggle:hover{
    transform:rotate(15deg) scale(1.25);
    opacity:1;
}

.main-content{
    margin-left:220px;
    padding:130px 30px 40px;
    position: relative;
    z-index: 1;
    animation: slideIn 0.6s ease-out;
}

.content-box{
    background: linear-gradient(135deg, rgba(15,23,42,0.85), rgba(26,30,47,0.85));
    backdrop-filter: blur(10px);
    border-radius:30px;
    padding:34px;
    box-shadow: var(--shadow-main);
    border:1px solid rgba(34,197,94,0.2);
    transition: all 0.3s ease;
}

.content-box:hover {
    border-color: rgba(34,197,94,0.4);
}

.stat-card{
    background: linear-gradient(135deg, rgba(15,23,42,0.85), rgba(26,30,47,0.85));
    border-radius:22px;
    padding:22px;
    text-align:center;
    transition:.3s;
    border:1px solid rgba(34,197,94,0.2);
    position:relative;
    overflow:hidden;
}
.stat-card::before{
    content:'';
    position:absolute;
    top:0;
    left:0;
    right:0;
    height:3px;
    background:linear-gradient(90deg, #22c55e, #10b981);
    transform:scaleX(0);
    transition:transform 0.4s ease;
}
.stat-card:hover::before{
    transform:scaleX(1);
}
.stat-card:hover{
    transform:translateY(-8px);
    border-color:rgba(34,197,94,0.5);
    box-shadow:0 20px 35px -10px rgba(34,197,94,0.3);
}
.stat-title{
    font-size:13px;
    font-weight:800;
    letter-spacing:.4px;
    color:#22c55e;
}
.stat-number{
    font-size:38px;
    font-weight:900;
    background:linear-gradient(135deg, #ffffff, #22c55e);
    -webkit-background-clip:text;
    background-clip:text;
    color:transparent;
}

/* INFO CARD TAMBAHAN */
.info-card {
    background: linear-gradient(135deg, #0f172a, #1a1e2f);
    border-radius: 24px;
    padding: 0;
    margin-top: 30px;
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
    padding: 20px 25px;
    background: linear-gradient(135deg, rgba(34,197,94,0.05), transparent);
}

.info-stats {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.info-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 8px 16px;
    background: rgba(255,255,255,0.03);
    border-radius: 16px;
    transition: all 0.3s;
}

.info-item:hover {
    background: rgba(34,197,94,0.1);
    transform: translateX(5px);
}

.info-icon {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, rgba(34,197,94,0.2), rgba(16,185,129,0.1));
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    color: #22c55e;
}

.info-content h4 {
    margin: 0;
    font-size: 0.7rem;
    color: #94a3b8;
    letter-spacing: 0.5px;
}

.info-content p {
    margin: 3px 0 0;
    font-size: 0.8rem;
    font-weight: 600;
    color: #f1f5f9;
}

.status-dot {
    width: 8px;
    height: 8px;
    background: #22c55e;
    border-radius: 50%;
    animation: blink 1.5s infinite;
    display: inline-block;
    margin-right: 5px;
}

body.dark .topbar{
    box-shadow:0 28px 90px rgba(0,0,0,.9);
}
body.dark .content-box{
    background: rgba(2,6,23,.65);
}
body.dark .stat-card{
    background: linear-gradient(180deg,#020617,#0b1f3a);
    box-shadow:0 20px 45px rgba(0,0,0,.75);
}
body.dark .stat-title{
    color:#93c5fd;
}
body.dark .stat-number{
    color:#bfdbfe;
}
body.dark .info-card {
    background: linear-gradient(135deg, #020617, #0f172a);
}
body.dark .info-item {
    background: rgba(255,255,255,0.02);
}

/* RESPONSIVE */
@media (max-width: 992px) {
    .main-content {
        margin-left: 0;
        padding: 20px;
    }
    .info-stats {
        flex-direction: column;
        align-items: stretch;
    }
}

@media (max-width: 768px) {
    .topbar {
        flex-direction: column;
        text-align: center;
        gap: 10px;
        height: auto;
        padding: 15px;
    }
    .stat-card {
        margin-bottom: 15px;
    }
    .info-card-inner {
        padding: 15px;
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

<?php include 'sidebar.php'; ?>

<div class="topbar">
    <a href="kelola_maba.php" class="nav-link">
        <i class="bi bi-speedometer2"></i> Kelola Maba
    </a>
    <a href="konfirmasi.php" class="nav-link">
        <i class="bi bi-check-circle-fill"></i> Konfirmasi Maba
    </a>
    <div class="theme-toggle" onclick="toggleTheme()" title="Mode Gelap / Terang">
        <i class="bi bi-moon-stars-fill" id="themeIcon"></i>
    </div>
</div>

<div class="main-content">
    <div class="content-box">
        <h5 class="mb-4 fw-bold" style="background: linear-gradient(135deg, #22c55e, #10b981); -webkit-background-clip: text; background-clip: text; color: transparent;">📊 Statistik Calon Mahasiswa Baru</h5>
        <div class="row g-4">
            <div class="col-md-6 col-sm-6">
                <div class="stat-card">
                    <div class="stat-title">Total</div>
                    <div class="stat-number"><?= $total ?></div>
                </div>
            </div>
            <div class="col-md-6 col-sm-6">
                <div class="stat-card">
                    <div class="stat-title">Pending</div>
                    <div class="stat-number"><?= $pending ?></div>
                </div>
            </div>
            <div class="col-md-6 col-sm-6">
                <div class="stat-card">
                    <div class="stat-title">Diterima</div>
                    <div class="stat-number"><?= $diterima ?></div>
                </div>
            </div>
            <div class="col-md-6 col-sm-6">
                <div class="stat-card">
                    <div class="stat-title">Ditolak</div>
                    <div class="stat-number"><?= $ditolak ?></div>
                </div>
            </div>
        </div>
        
        <!-- INFO CARD TAMBAHAN -->
        <div class="info-card">
            <div class="info-card-inner">
                <div class="info-stats">
                    <div class="info-item">
                        <div class="info-icon"><i class="bi bi-info-circle-fill"></i></div>
                        <div class="info-content">
                            <h4>INFORMASI SISTEM</h4>
                            <p>Sistem berjalan normal</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon"><i class="bi bi-activity"></i></div>
                        <div class="info-content">
                            <h4>STATUS SISTEM</h4>
                            <p><span class="status-dot"></span> Online</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon"><i class="bi bi-database"></i></div>
                        <div class="info-content">
                            <h4>TOTAL DATA</h4>
                            <p><?= $total ?> Records</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleTheme(){
    const body = document.body;
    const icon = document.getElementById('themeIcon');
    body.classList.toggle('dark');
    if(body.classList.contains('dark')){
        icon.className = "bi bi-sun-fill";
    }else{
        icon.className = "bi bi-moon-stars-fill";
    }
}
</script>

</body>
</html>