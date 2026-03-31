<?php
include "auth_admin.php";
include "koneksi.php";

$data = mysqli_query($koneksi, "SELECT * FROM soal_tes ORDER BY id_soal DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Soal Tes</title>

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

/* CONTENT */
.content{
    margin-left:280px;
    padding:30px 35px 50px;
    position: relative;
    z-index: 1;
    animation: slideIn 0.6s ease-out;
}

/* BOX */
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
    box-shadow: 0 18px 46px rgba(0,0,0,.6);
}

/* HEADER */
.page-title{
    font-weight: 800;
    font-size: 22px;
    background: linear-gradient(135deg, #22c55e, #10b981);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.page-sub{
    font-size: 13px;
    opacity: .7;
    color: #94a3b8;
}

/* HEADER RIGHT */
.header-action{
    display:flex;
    align-items:center;
    gap:12px;
}

/* BUTTON */
.btn-main{
    background: linear-gradient(135deg, #22c55e, #10b981);
    color: white;
    font-weight: 600;
    border-radius: 30px;
    padding: 9px 20px;
    border: none;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: .25s;
    font-size: 14px;
}

.btn-main:hover{
    transform: translateY(-2px) scale(1.05);
    color: white;
    box-shadow: 0 5px 15px rgba(34,197,94,0.3);
}

/* TOGGLE MODE */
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

/* TABLE */
.table-wrap{
    overflow-x: auto;
    border-radius: 16px;
    margin-top: 20px;
}

table{
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
}

th{
    background: linear-gradient(180deg, rgba(34,197,94,0.15), rgba(34,197,94,0.08));
    color: #22c55e;
    font-weight: 600;
    padding: 14px 12px;
    text-align: center;
    border-bottom: 1px solid rgba(34,197,94,0.2);
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

td{
    padding: 14px 12px;
    border-bottom: 1px solid rgba(255,255,255,0.05);
    vertical-align: middle;
    color: #cbd5e1;
}

tbody tr:hover{
    background: linear-gradient(90deg, rgba(34,197,94,0.1), transparent);
}

/* ACTION BUTTON */
.action-btn{
    padding: 6px 14px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 600;
    color: white;
    border: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s;
    text-decoration: none;
}

.action-edit{
    background: linear-gradient(135deg, #22c55e, #10b981);
}

.action-edit:hover{
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(34,197,94,0.3);
    color: white;
}

.action-delete{
    background: linear-gradient(135deg, #ef4444, #dc2626);
}

.action-delete:hover{
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(239,68,68,0.3);
    color: white;
}

/* GAMBAR */
.soal-img{
    max-width: 180px;
    margin-top: 8px;
    border-radius: 12px;
    border: 1px solid rgba(34,197,94,0.3);
    transition: all 0.2s;
}

.soal-img:hover {
    transform: scale(1.02);
    border-color: rgba(34,197,94,0.6);
}

/* RESPONSIVE */
@media (max-width: 992px) {
    .content {
        margin-left: 0;
        padding: 20px;
    }
}

@media (max-width: 768px) {
    .content {
        margin-left: 0;
        padding: 20px;
    }
    
    .header-action {
        flex-direction: column;
        align-items: flex-end;
    }
    
    .box {
        padding: 20px;
    }
    
    th, td {
        padding: 10px 8px;
        font-size: 12px;
    }
    
    .action-btn {
        padding: 4px 10px;
        font-size: 10px;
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
                <div class="page-title">📝 Kelola Soal Tes</div>
                <div class="page-sub">Tambah, edit, dan hapus soal ujian</div>
            </div>

            <div class="header-action">
                <a href="tambah_soal.php" class="btn-main">
                    <i class="bi bi-plus-circle-fill"></i> Tambah Soal
                </a>
                <div class="mode-toggle" onclick="toggleMode()" title="Mode Gelap / Terang">
                    <i class="bi bi-moon-stars-fill" id="modeIcon"></i>
                </div>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th>Pertanyaan</th>
                        <th width="140">Jawaban</th>
                        <th width="180">Aksi</th>
                    </thead>
                <tbody>
                <?php $no=1; while($row=mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td class="text-center fw-bold" style="color: #22c55e;"><?= $no++ ?>  </td>

                        <td>
                            <?= htmlspecialchars($row['pertanyaan']) ?>

                            <?php if (!empty($row['gambar'])): ?>
                                <br>
                                <img src="uploads/<?= $row['gambar'] ?>" class="soal-img">
                            <?php endif; ?>
                        </td>

                        <td class="text-center fw-semibold">
                            <?php 
                                $jawaban = strtoupper($row['jawaban']);
                                if($jawaban == 'A') echo '<span class="badge" style="background: rgba(34,197,94,0.2); color: #4ade80; padding: 5px 12px; border-radius: 20px;">A</span>';
                                elseif($jawaban == 'B') echo '<span class="badge" style="background: rgba(34,197,94,0.2); color: #4ade80; padding: 5px 12px; border-radius: 20px;">B</span>';
                                elseif($jawaban == 'C') echo '<span class="badge" style="background: rgba(34,197,94,0.2); color: #4ade80; padding: 5px 12px; border-radius: 20px;">C</span>';
                                elseif($jawaban == 'D') echo '<span class="badge" style="background: rgba(34,197,94,0.2); color: #4ade80; padding: 5px 12px; border-radius: 20px;">D</span>';
                                else echo $jawaban;
                            ?>
                        </td>

                        <td class="text-center">
                            <a href="edit_soal.php?id=<?= $row['id_soal'] ?>" class="action-btn action-edit">
                                <i class="bi bi-pencil-fill"></i> Edit
                            </a>
                            <button class="action-btn action-delete"
                                onclick="return confirm('Yakin ingin menghapus soal ini?') && (window.location='proses_soal.php?hapus=<?= $row['id_soal'] ?>')">
                                <i class="bi bi-trash-fill"></i> Hapus
                            </button>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function toggleMode(){
    document.body.classList.toggle('dark');
    const icon=document.getElementById('modeIcon');
    icon.className=document.body.classList.contains('dark')
        ? 'bi bi-sun-fill'
        : 'bi bi-moon-stars-fill';
}
</script>

</body>
</html>