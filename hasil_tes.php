<?php
include "auth_admin.php";
include "koneksi.php";

// Ambil parameter filter (default: semua)
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'semua';

// Query dengan filter
if ($filter == 'lulus') {
    $data = mysqli_query($koneksi, "
        SELECT 
            cm.id_maba,
            cm.nama,
            ht.jumlah_benar,
            ht.jumlah_salah,
            ht.nilai,
            ht.status_lulus,
            CASE 
                WHEN ht.nilai IS NULL THEN 'pending'
                WHEN ht.nilai >= 80 THEN 'lulus'
                ELSE 'tidak_lulus'
            END AS status_kelulusan
        FROM calon_maba cm
        LEFT JOIN hasil_tes ht ON cm.id_maba = ht.id_maba
        WHERE ht.nilai >= 80 OR ht.status_lulus = 'lulus'
        ORDER BY ht.nilai DESC
    ");
} elseif ($filter == 'tidak_lulus') {
    $data = mysqli_query($koneksi, "
        SELECT 
            cm.id_maba,
            cm.nama,
            ht.jumlah_benar,
            ht.jumlah_salah,
            ht.nilai,
            ht.status_lulus,
            CASE 
                WHEN ht.nilai IS NULL THEN 'pending'
                WHEN ht.nilai >= 80 THEN 'lulus'
                ELSE 'tidak_lulus'
            END AS status_kelulusan
        FROM calon_maba cm
        LEFT JOIN hasil_tes ht ON cm.id_maba = ht.id_maba
        WHERE ht.nilai IS NOT NULL AND ht.nilai < 80
        ORDER BY ht.nilai DESC
    ");
} elseif ($filter == 'belum_tes') {
    $data = mysqli_query($koneksi, "
        SELECT 
            cm.id_maba,
            cm.nama,
            ht.jumlah_benar,
            ht.jumlah_salah,
            ht.nilai,
            ht.status_lulus,
            'pending' AS status_kelulusan
        FROM calon_maba cm
        LEFT JOIN hasil_tes ht ON cm.id_maba = ht.id_maba
        WHERE ht.nilai IS NULL
        ORDER BY cm.nama ASC
    ");
} else {
    $data = mysqli_query($koneksi, "
        SELECT 
            cm.id_maba,
            cm.nama,
            ht.jumlah_benar,
            ht.jumlah_salah,
            ht.nilai,
            ht.status_lulus,
            CASE 
                WHEN ht.nilai IS NULL THEN 'pending'
                WHEN ht.nilai >= 80 THEN 'lulus'
                ELSE 'tidak_lulus'
            END AS status_kelulusan
        FROM calon_maba cm
        LEFT JOIN hasil_tes ht ON cm.id_maba = ht.id_maba
        ORDER BY ht.nilai DESC
    ");
}

// Hitung statistik
$statistik = mysqli_query($koneksi, "
    SELECT 
        COUNT(CASE WHEN ht.nilai >= 80 OR ht.status_lulus = 'lulus' THEN 1 END) as lulus,
        COUNT(CASE WHEN ht.nilai IS NOT NULL AND ht.nilai < 80 THEN 1 END) as tidak_lulus,
        COUNT(CASE WHEN ht.nilai IS NULL THEN 1 END) as belum_tes
    FROM calon_maba cm
    LEFT JOIN hasil_tes ht ON cm.id_maba = ht.id_maba
");
$stats = mysqli_fetch_assoc($statistik);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Hasil Tes</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

<style>
@keyframes slideIn {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

html,body{
    margin:0;
    padding:0;
}

body{
    min-height:100vh;
    font-family:'Inter','Segoe UI',Arial,sans-serif;
    background: linear-gradient(135deg, #0a0c15 0%, #0f172a 50%, #1a1e2f 100%);
    color: #f1f5f9;
    transition: .35s ease;
}

body::before {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: radial-gradient(circle at 20% 50%, rgba(34,197,94,0.12) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(16,185,129,0.12) 0%, transparent 50%);
    pointer-events: none;
    z-index: 0;
}

body.dark{
    background: linear-gradient(135deg, #020617 0%, #0f172a 55%, #020617 100%);
    color: #e5e7eb;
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

.content{
    margin-left: 280px;
    padding: 30px 35px 50px;
    position: relative;
    z-index: 1;
    animation: slideIn 0.6s ease-out;
}

.box{
    background: linear-gradient(135deg, rgba(15,23,42,0.85), rgba(26,30,47,0.85));
    backdrop-filter: blur(10px);
    border-radius: 28px;
    padding: 28px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.3);
    border: 1px solid rgba(34,197,94,0.2);
    transition: all 0.3s ease;
}

.box:hover {
    border-color: rgba(34,197,94,0.4);
}

body.dark .box{
    background: linear-gradient(135deg, rgba(2,6,23,0.85), rgba(15,23,42,0.85));
}

/*HEADER*/
.page-title{
    font-size: 22px;
    font-weight: 800;
    background: linear-gradient(135deg, #22c55e, #10b981);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.page-sub{
    font-size: 13px;
    opacity: .7;
    margin-bottom: 16px;
    color: #94a3b8;
}

/* STATISTIC CARDS */
.stat-cards {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 25px;
}

.stat-card {
    background: rgba(34,197,94,0.05);
    border-radius: 20px;
    padding: 20px;
    text-align: center;
    border: 1px solid rgba(34,197,94,0.2);
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-3px);
    border-color: rgba(34,197,94,0.4);
}

.stat-icon {
    font-size: 2rem;
    margin-bottom: 10px;
}

.stat-number {
    font-size: 2rem;
    font-weight: 800;
    margin-bottom: 5px;
}

.stat-label {
    font-size: 0.8rem;
    color: #94a3b8;
}

.stat-lulus .stat-number { color: #22c55e; }
.stat-lulus .stat-icon { color: #22c55e; }
.stat-tidak .stat-number { color: #ef4444; }
.stat-tidak .stat-icon { color: #ef4444; }
.stat-belum .stat-number { color: #f59e0b; }
.stat-belum .stat-icon { color: #f59e0b; }

/* FILTER TABS - DI TENGAH */
.filter-tabs {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}

.filter-btn {
    background: rgba(34,197,94,0.1);
    border: 1px solid rgba(34,197,94,0.3);
    color: #22c55e;
    padding: 8px 20px;
    border-radius: 40px;
    font-weight: 600;
    font-size: 0.85rem;
    text-decoration: none;
    transition: all 0.3s ease;
}

.filter-btn:hover {
    background: rgba(34,197,94,0.2);
    transform: translateY(-2px);
}

.filter-btn.active {
    background: linear-gradient(135deg, #22c55e, #10b981);
    color: white;
    border-color: transparent;
}

/*ACTION PILL*/
.action-pill{
    display: flex;
    align-items: center;
    gap: 10px;
    background: rgba(34,197,94,0.1);
    padding: 6px;
    border-radius: 999px;
    box-shadow: 0 8px 25px rgba(0,0,0,.2);
    border: 1px solid rgba(34,197,94,0.3);
}

body.dark .action-pill{
    background: rgba(34,197,94,0.05);
    border-color: rgba(34,197,94,0.2);
}

.btn-export{
    background: linear-gradient(135deg, #22c55e, #10b981);
    color: #fff;
    border: none;
    padding: 10px 20px;
    border-radius: 999px;
    font-size: 14px;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    transition: all 0.2s;
}

.btn-export:hover{
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(34,197,94,0.3);
    color: #fff;
}

/*TOGGLE MODE*/
.mode-toggle{
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: rgba(34,197,94,0.15);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: .25s;
    border: 1px solid rgba(34,197,94,0.3);
}

.mode-toggle i{
    font-size: 18px;
    color: #22c55e;
}

body.dark .mode-toggle{
    background: rgba(96,165,250,0.15);
    border-color: rgba(96,165,250,0.3);
}

body.dark .mode-toggle i{
    color: #facc15;
}

.mode-toggle:hover{
    transform: scale(1.08);
}

/*TABLE - WARNA GELAP */
.table-wrap{
    overflow-x: auto;
    border-radius: 16px;
    margin-top: 20px;
    background: transparent;
}

table{
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
    background: transparent;
}

th{
    background: rgba(34,197,94,0.12);
    color: #22c55e;
    font-weight: 600;
    padding: 14px 12px;
    text-align: center;
    border-bottom: 1px solid rgba(34,197,94,0.3);
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

td{
    padding: 14px 12px;
    border-bottom: 1px solid rgba(255,255,255,0.08);
    vertical-align: middle;
    color: #cbd5e1;
    background: transparent;
}

tbody tr:hover{
    background: rgba(34,197,94,0.08);
}

/*BADGE STATUS*/
.badge-lulus{
    background: linear-gradient(135deg, #22c55e, #10b981);
    padding: 6px 14px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 600;
    color: white;
    display: inline-block;
}

.badge-tidak{
    background: linear-gradient(135deg, #ef4444, #dc2626);
    padding: 6px 14px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 600;
    color: white;
    display: inline-block;
}

.badge-pending{
    background: linear-gradient(135deg, #f59e0b, #d97706);
    padding: 6px 14px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 600;
    color: white;
    display: inline-block;
}

/* NILAI BADGE */
.nilai-badge {
    font-weight: 700;
    background: rgba(34,197,94,0.2);
    padding: 4px 12px;
    border-radius: 30px;
    display: inline-block;
    color: #4ade80;
}

.nilai-badge-high {
    background: rgba(34,197,94,0.3);
    color: #4ade80;
    font-weight: 800;
    padding: 4px 12px;
    border-radius: 30px;
    display: inline-block;
}

.nilai-badge-low {
    background: rgba(239,68,68,0.2);
    color: #f87171;
    padding: 4px 12px;
    border-radius: 30px;
    display: inline-block;
}

/* EMPTY STATE */
.empty-state {
    text-align: center;
    padding: 40px 20px;
}

.empty-state i {
    font-size: 3rem;
    color: #64748b;
}

/* RESPONSIVE */
@media (max-width: 992px) {
    .content {
        margin-left: 0;
        padding: 20px;
    }
    
    .stat-cards {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .content {
        margin-left: 0;
        padding: 20px;
    }
    
    .action-pill {
        margin-top: 10px;
    }
    
    .box {
        padding: 20px;
    }
    
    .stat-cards {
        grid-template-columns: 1fr;
    }
    
    th, td {
        padding: 10px 8px;
        font-size: 12px;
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

<div class="content">
    <div class="box">

        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
            <div>
                <div class="page-title">📈 Kelola Hasil Tes Maba</div>
                <div class="page-sub">Jawaban, nilai, dan kelulusan mahasiswa baru</div>
            </div>

            <div class="action-pill">
                <a href="export_hasil_tes.php?filter=<?= $filter ?>" class="btn-export">
                    <i class="bi bi-file-earmark-excel-fill"></i>
                    Export Excel
                </a>

                <div class="mode-toggle" onclick="toggleMode()">
                    <i class="bi bi-moon-stars-fill" id="modeIcon"></i>
                </div>
            </div>
        </div>

        <!-- STATISTIK CARD -->
        <div class="stat-cards">
            <div class="stat-card stat-lulus">
                <div class="stat-icon"><i class="bi bi-check-circle-fill"></i></div>
                <div class="stat-number"><?= $stats['lulus'] ?></div>
                <div class="stat-label">Mahasiswa Lulus</div>
            </div>
            <div class="stat-card stat-tidak">
                <div class="stat-icon"><i class="bi bi-x-circle-fill"></i></div>
                <div class="stat-number"><?= $stats['tidak_lulus'] ?></div>
                <div class="stat-label">Mahasiswa Tidak Lulus</div>
            </div>
            <div class="stat-card stat-belum">
                <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
                <div class="stat-number"><?= $stats['belum_tes'] ?></div>
                <div class="stat-label">Belum Mengerjakan Tes</div>
            </div>
        </div>

        <!-- FILTER TABS - DI TENGAH -->
        <div class="filter-tabs">
            <a href="?filter=semua" class="filter-btn <?= $filter == 'semua' ? 'active' : '' ?>">
                <i class="bi bi-grid-3x3-gap-fill"></i> Semua
            </a>
            <a href="?filter=lulus" class="filter-btn <?= $filter == 'lulus' ? 'active' : '' ?>">
                <i class="bi bi-check-circle-fill"></i> Lulus (<?= $stats['lulus'] ?>)
            </a>
            <a href="?filter=tidak_lulus" class="filter-btn <?= $filter == 'tidak_lulus' ? 'active' : '' ?>">
                <i class="bi bi-x-circle-fill"></i> Tidak Lulus (<?= $stats['tidak_lulus'] ?>)
            </a>
            <a href="?filter=belum_tes" class="filter-btn <?= $filter == 'belum_tes' ? 'active' : '' ?>">
                <i class="bi bi-clock-history"></i> Belum Tes (<?= $stats['belum_tes'] ?>)
            </a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Maba</th>
                        <th>Benar</th>
                        <th>Salah</th>
                        <th>Nilai</th>
                        <th>Status</th>
                    </thead>

                <tbody>
                <?php 
                $no = 1; 
                $ada_data = false;
                while($row = mysqli_fetch_assoc($data)): 
                    $ada_data = true;
                    $nilai_class = '';
                    if($row['nilai'] !== null) {
                        if($row['nilai'] >= 80) $nilai_class = 'nilai-badge-high';
                        elseif($row['nilai'] < 60) $nilai_class = 'nilai-badge-low';
                        else $nilai_class = 'nilai-badge';
                    }
                ?>
                    <tr>
                        <td class="text-center fw-bold" style="color: #22c55e;"><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td class="text-center">
                            <?php if($row['jumlah_benar'] !== null): ?>
                                <span style="background: rgba(34,197,94,0.15); padding: 4px 12px; border-radius: 30px; color: #4ade80;"><?= $row['jumlah_benar'] ?></span>
                            <?php else: ?>
                                <span style="color: #64748b;">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php if($row['jumlah_salah'] !== null): ?>
                                <span style="background: rgba(239,68,68,0.15); padding: 4px 12px; border-radius: 30px; color: #f87171;"><?= $row['jumlah_salah'] ?></span>
                            <?php else: ?>
                                <span style="color: #64748b;">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php if($row['nilai'] !== null): ?>
                                <span class="<?= $nilai_class ?>"><?= $row['nilai'] ?></span>
                            <?php else: ?>
                                <span style="color: #64748b;">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php if($row['status_kelulusan'] == 'lulus'): ?>
                                <span class="badge-lulus">
                                    <i class="bi bi-check-circle-fill me-1"></i> LULUS
                                </span>
                            <?php elseif($row['status_kelulusan'] == 'tidak_lulus'): ?>
                                <span class="badge-tidak">
                                    <i class="bi bi-x-circle-fill me-1"></i> TIDAK LULUS
                                </span>
                            <?php else: ?>
                                <span class="badge-pending">
                                    <i class="bi bi-clock-fill me-1"></i> BELUM TES
                                </span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; 
                
                if(!$ada_data):
                ?>
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="empty-state">
                                <i class="bi bi-inbox"></i>
                                <p class="mt-2 text-secondary">Tidak ada data</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<script>
function toggleMode(){
    const body = document.body;
    const icon = document.getElementById('modeIcon');
    body.classList.toggle('dark');
    icon.className = body.classList.contains('dark')
        ? 'bi bi-sun-fill'
        : 'bi bi-moon-stars-fill';
}
</script>

</body>
</html>