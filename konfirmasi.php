<?php
session_start();
include "koneksi.php";

// Proses update status via AJAX
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ajax'])) {
    $id = mysqli_real_escape_string($koneksi, $_POST['id']);
    $status = mysqli_real_escape_string($koneksi, $_POST['status']);
    
    // Validasi status
    $allowed = ['diterima', 'ditolak'];
    if (!in_array($status, $allowed)) {
        echo json_encode(['success' => false, 'message' => 'Status tidak valid']);
        exit();
    }
    
    // Generate NIM jika diterima
    $nim_update = "";
    if ($status == 'diterima') {
        $cek_nim = mysqli_query($koneksi, "SELECT nim FROM calon_maba WHERE id_maba='$id'");
        $data_nim = mysqli_fetch_assoc($cek_nim);
        if (empty($data_nim['nim'])) {
            $tahun = date('Y');
            $acak = str_pad(mt_rand(1, 999999), 6, '0', STR_PAD_LEFT);
            $nim = $tahun . $acak;
            $cek_duplikat = mysqli_query($koneksi, "SELECT nim FROM calon_maba WHERE nim='$nim'");
            while (mysqli_num_rows($cek_duplikat) > 0) {
                $acak = str_pad(mt_rand(1, 999999), 6, '0', STR_PAD_LEFT);
                $nim = $tahun . $acak;
                $cek_duplikat = mysqli_query($koneksi, "SELECT nim FROM calon_maba WHERE nim='$nim'");
            }
            $nim_update = ", nim='$nim'";
        }
    }
    
    $query = "UPDATE calon_maba SET status='$status' $nim_update WHERE id_maba='$id'";
    
    if (mysqli_query($koneksi, $query)) {
        echo json_encode(['success' => true, 'status' => $status]);
    } else {
        echo json_encode(['success' => false, 'message' => mysqli_error($koneksi)]);
    }
    exit();
}

// ========== PERBAIKAN QUERY ==========
// Ambil data mahasiswa yang:
// 1. SUDAH MENGISI DATA LENGKAP (sudah upload dokumen)
// 2. SUDAH MELAKUKAN TES (punya hasil tes)
// 3. STATUSNYA MASIH PENDING atau NULL

$data = mysqli_query($koneksi, "SELECT c.*, 
    (SELECT nilai FROM hasil_tes WHERE id_maba = c.id_maba ORDER BY tanggal_tes DESC LIMIT 1) as nilai_tes,
    (SELECT status_lulus FROM hasil_tes WHERE id_maba = c.id_maba ORDER BY tanggal_tes DESC LIMIT 1) as status_lulus_tes
    FROM calon_maba c 
    WHERE (c.status IS NULL OR c.status = 'pending')
    AND EXISTS (SELECT 1 FROM hasil_tes WHERE id_maba = c.id_maba)
    ORDER BY c.id_maba DESC");

// Debug: Cek jumlah data
// echo "Jumlah data: " . mysqli_num_rows($data); // Uncomment untuk debug
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Konfirmasi Calon Mahasiswa - PMB Admin</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
:root {
    --bg-primary: linear-gradient(135deg, #0a0c15 0%, #0f172a 50%, #1a1e2f 100%);
    --card-bg: linear-gradient(135deg, rgba(15,23,42,0.85), rgba(26,30,47,0.85));
    --accent: #22c55e;
    --text-primary: #f1f5f9;
    --text-secondary: #94a3b8;
    --border-glow: rgba(34,197,94,0.2);
}

* { margin: 0; padding: 0; box-sizing: border-box; }

body {
    font-family: 'Inter', sans-serif;
    background: var(--bg-primary);
    color: var(--text-primary);
    min-height: 100vh;
    overflow-x: hidden;
}

body::before {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: radial-gradient(circle at 20% 50%, rgba(34,197,94,0.08) 0%, transparent 50%);
    pointer-events: none;
    z-index: 0;
}

.topbar {
    position: fixed;
    top: 20px;
    left: 280px;
    right: 30px;
    background: linear-gradient(135deg, rgba(15,23,42,0.95), rgba(26,30,47,0.95));
    backdrop-filter: blur(20px);
    border-radius: 28px;
    padding: 12px 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 20px;
    z-index: 1000;
    box-shadow: 0 15px 35px rgba(0,0,0,0.3);
    border: 1px solid var(--border-glow);
}

.nav-link {
    color: var(--text-primary);
    text-decoration: none;
    font-weight: 500;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 24px;
    border-radius: 40px;
    background: rgba(34,197,94,0.05);
    border: 1px solid transparent;
    transition: all 0.3s ease;
}

.nav-link:hover {
    background: rgba(34,197,94,0.15);
    border-color: rgba(34,197,94,0.3);
    transform: translateY(-2px);
    color: #22c55e;
}

.nav-link.active {
    background: rgba(34,197,94,0.15);
    border-color: rgba(34,197,94,0.3);
    color: #22c55e;
}

.theme-toggle {
    position: absolute;
    right: 24px;
    cursor: pointer;
    font-size: 1.3rem;
    color: #22c55e;
    background: rgba(34,197,94,0.1);
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: all 0.3s ease;
}

.theme-toggle:hover {
    transform: rotate(15deg) scale(1.1);
    background: rgba(34,197,94,0.2);
}

.main-content {
    margin-left: 280px;
    padding: 110px 30px 40px;
    position: relative;
    z-index: 1;
}

.content-box {
    background: var(--card-bg);
    backdrop-filter: blur(10px);
    border-radius: 32px;
    padding: 32px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.3);
    border: 1px solid var(--border-glow);
}

.page-title {
    font-weight: 800;
    font-size: 1.8rem;
    background: linear-gradient(135deg, #22c55e, #10b981);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.btn-export {
    background: linear-gradient(135deg, #22c55e, #10b981);
    color: white;
    font-weight: 600;
    padding: 10px 24px;
    border-radius: 40px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-export:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(34,197,94,0.3);
    color: white;
}

.table-wrap {
    overflow-x: auto;
    border-radius: 20px;
    margin-top: 25px;
}

table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.85rem;
}

th {
    background: linear-gradient(180deg, rgba(34,197,94,0.12), rgba(34,197,94,0.05));
    color: #22c55e;
    font-weight: 600;
    padding: 16px 12px;
    text-align: center;
    border-bottom: 2px solid rgba(34,197,94,0.2);
}

td {
    padding: 14px 12px;
    border-bottom: 1px solid rgba(255,255,255,0.05);
    vertical-align: middle;
}

.badge-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    border-radius: 30px;
    font-size: 0.7rem;
    font-weight: 600;
}

.status-pending {
    background: rgba(245,158,11,0.2);
    color: #fbbf24;
    border: 1px solid rgba(245,158,11,0.3);
}

.status-diterima {
    background: rgba(34,197,94,0.2);
    color: #4ade80;
    border: 1px solid rgba(34,197,94,0.3);
}

.status-ditolak {
    background: rgba(239,68,68,0.2);
    color: #f87171;
    border: 1px solid rgba(239,68,68,0.3);
}

.status-lulus {
    background: rgba(34,197,94,0.2);
    color: #4ade80;
    border: 1px solid rgba(34,197,94,0.3);
}

.status-tidak-lulus {
    background: rgba(239,68,68,0.2);
    color: #f87171;
    border: 1px solid rgba(239,68,68,0.3);
}

.action-buttons {
    display: flex;
    gap: 10px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-accept, .btn-reject, .btn-view {
    padding: 8px 18px;
    border-radius: 30px;
    font-size: 0.75rem;
    font-weight: 600;
    border: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.3s ease;
    cursor: pointer;
}

.btn-accept {
    background: linear-gradient(135deg, #22c55e, #10b981);
    color: white;
}

.btn-accept:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(34,197,94,0.4);
}

.btn-reject {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
}

.btn-reject:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(239,68,68,0.4);
}

.btn-view {
    background: rgba(34,197,94,0.1);
    border: 1px solid rgba(34,197,94,0.3);
    color: #22c55e;
}

.btn-view:hover {
    background: rgba(34,197,94,0.2);
    transform: translateY(-2px);
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
}

.empty-state i {
    font-size: 4rem;
    color: #22c55e;
    opacity: 0.5;
    margin-bottom: 20px;
}

.empty-state p {
    color: var(--text-secondary);
    font-size: 1rem;
}

.user-initial {
    width: 32px;
    height: 32px;
    background: linear-gradient(135deg, #22c55e, #10b981);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 0.8rem;
    color: white;
    flex-shrink: 0;
}

.modal-box {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.8);
    backdrop-filter: blur(12px);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 10000;
}

.modal-card {
    background: linear-gradient(135deg, #0f172a, #1a1e2f);
    border: 1px solid rgba(34,197,94,0.3);
    border-radius: 32px;
    width: 900px;
    max-width: 95%;
    max-height: 85vh;
    overflow: hidden;
    box-shadow: 0 30px 60px rgba(0,0,0,0.5);
}

.modal-header {
    padding: 20px 28px;
    background: linear-gradient(135deg, rgba(34,197,94,0.1), transparent);
    border-bottom: 1px solid rgba(34,197,94,0.2);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header h3 {
    margin: 0;
    font-size: 1.2rem;
    font-weight: 700;
    background: linear-gradient(135deg, #22c55e, #10b981);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.modal-close-header {
    background: rgba(239,68,68,0.2);
    border: none;
    color: #f87171;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    cursor: pointer;
    transition: all 0.3s ease;
}

.modal-close-header:hover {
    background: #ef4444;
    color: white;
    transform: rotate(90deg);
}

.modal-body {
    padding: 28px;
    overflow-y: auto;
    max-height: calc(85vh - 80px);
}

.modal-footer {
    padding: 16px 28px;
    border-top: 1px solid rgba(255,255,255,0.05);
    display: flex;
    justify-content: flex-end;
}

.btn-modal-close {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
    border: none;
    border-radius: 30px;
    padding: 10px 28px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-modal-close:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(239,68,68,0.4);
}

.detail-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}

.detail-card {
    background: rgba(255,255,255,0.03);
    border-radius: 20px;
    padding: 18px;
    border: 1px solid rgba(34,197,94,0.1);
}

.detail-label {
    font-size: 0.7rem;
    text-transform: uppercase;
    color: #22c55e;
    font-weight: 600;
    margin-bottom: 12px;
    border-bottom: 1px solid rgba(34,197,94,0.2);
    padding-bottom: 6px;
}

.detail-value {
    font-size: 0.9rem;
    font-weight: 500;
    word-break: break-word;
    color: var(--text-primary);
}

@media (max-width: 1200px) {
    .main-content { margin-left: 0; padding: 100px 20px 30px; }
    .topbar { left: 20px; right: 20px; }
}

@media (max-width: 768px) {
    .detail-grid { grid-template-columns: 1fr; }
    .action-buttons { flex-direction: column; align-items: center; }
    .topbar .nav-link span { display: none; }
    .topbar .nav-link i { margin: 0; }
}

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
</style>
</head>

<body>

<?php include 'sidebar.php'; ?>

<div class="topbar">
    <a href="kelola_maba.php" class="nav-link">
        <i class="bi bi-people-fill"></i>
        <span>Kelola Mahasiswa</span>
    </a>
    <a href="konfirmasi.php" class="nav-link active">
        <i class="bi bi-check2-circle"></i>
        <span>Konfirmasi Maba</span>
    </a>
    <div class="theme-toggle" onclick="toggleTheme()">
        <i class="bi bi-moon-stars-fill" id="themeIcon"></i>
    </div>
</div>

<div class="main-content">
    <div class="content-box">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <div class="page-title">
                    <i class="bi bi-check2-circle me-2"></i>Konfirmasi Calon Mahasiswa
                </div>
                <div class="text-secondary">Calon mahasiswa yang sudah mengikuti tes dan menunggu konfirmasi</div>
            </div>
            <a href="export_konfirmasi_maba.php" class="btn-export">
                <i class="bi bi-file-earmark-excel-fill"></i> Export Excel
            </a>
        </div>

        <div class="table-wrap">
            <?php if(mysqli_num_rows($data) > 0): ?>
            <table class="table">
                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>Jurusan</th>
                        <th>Hasil Tes</th>
                        <th>Status</th>
                        <th width="280">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while($row = mysqli_fetch_assoc($data)): ?>
                    <tr id="row<?= $row['id_maba'] ?>">
                        <td class="text-center fw-bold" style="color: #22c55e;"><?= $no++ ?></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="user-initial">
                                    <?= strtoupper(substr($row['nama'], 0, 1)) ?>
                                </div>
                                <span><?= htmlspecialchars($row['nama']) ?></span>
                            </div>
                        </td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['jurusan']) ?></td>
                        <td class="text-center">
                            <?php if($row['nilai_tes']): ?>
                                <span class="badge-status <?= $row['status_lulus_tes'] == 'lulus' ? 'status-lulus' : 'status-tidak-lulus' ?>">
                                    <i class="bi bi-<?= $row['status_lulus_tes'] == 'lulus' ? 'check-circle-fill' : 'x-circle-fill' ?>"></i>
                                    <?= $row['nilai_tes'] ?> (<?= $row['status_lulus_tes'] == 'lulus' ? 'LULUS' : 'TIDAK LULUS' ?>)
                                </span>
                            <?php else: ?>
                                <span class="badge-status status-pending">
                                    <i class="bi bi-hourglass-split"></i> BELUM TES
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <span class="badge-status status-pending" id="status<?= $row['id_maba'] ?>">
                                <i class="bi bi-hourglass-split"></i> MENUNGGU
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn-view" onclick="viewDetail(<?= $row['id_maba'] ?>)">
                                    <i class="bi bi-eye-fill"></i> Detail
                                </button>
                                <button class="btn-accept" onclick="updateStatus(<?= $row['id_maba'] ?>, 'diterima', '<?= addslashes($row['nama']) ?>')">
                                    <i class="bi bi-check-circle-fill"></i> TERIMA
                                </button>
                                <button class="btn-reject" onclick="updateStatus(<?= $row['id_maba'] ?>, 'ditolak', '<?= addslashes($row['nama']) ?>')">
                                    <i class="bi bi-x-circle-fill"></i> TOLAK
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <i class="bi bi-inbox"></i>
                <p>Belum ada calon mahasiswa yang perlu dikonfirmasi</p>
                <small class="text-secondary">Pastikan:</small>
                <ul class="text-secondary mt-2 text-start" style="display: inline-block; text-align: left;">
                    <li>Mahasiswa sudah mengisi data lengkap</li>
                    <li>Mahasiswa sudah mengikuti tes online</li>
                    <li>Status mahasiswa masih PENDING</li>
                </ul>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal Detail -->
<div class="modal-box" id="modalDetail">
    <div class="modal-card">
        <div class="modal-header">
            <h3><i class="bi bi-person-badge-fill me-2"></i>Detail Calon Mahasiswa</h3>
            <button class="modal-close-header" onclick="closeModal()"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="modal-body" id="modalDetailContent">
            <div class="text-center py-4">
                <div class="spinner-border text-success" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-3 text-secondary">Memuat data mahasiswa...</p>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-modal-close" onclick="closeModal()"><i class="bi bi-x-circle-fill me-1"></i> Tutup</button>
        </div>
    </div>
</div>

<script>
function toggleTheme() {
    document.body.classList.toggle('dark');
    const icon = document.getElementById('themeIcon');
    if (document.body.classList.contains('dark')) {
        icon.className = 'bi bi-sun-fill';
    } else {
        icon.className = 'bi bi-moon-stars-fill';
    }
}

function updateStatus(id, status, nama) {
    const actionText = status === 'diterima' ? 'menerima' : 'menolak';
    
    Swal.fire({
        title: 'Konfirmasi',
        html: `Apakah Anda yakin ingin <strong>${actionText}</strong> pendaftaran <strong>${nama}</strong>?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: status === 'diterima' ? '#22c55e' : '#ef4444',
        cancelButtonColor: '#64748b',
        confirmButtonText: status === 'diterima' ? '<i class="bi bi-check-circle-fill me-1"></i> Ya, Terima' : '<i class="bi bi-x-circle-fill me-1"></i> Ya, Tolak',
        cancelButtonText: '<i class="bi bi-x me-1"></i> Batal',
        background: 'linear-gradient(135deg, #0f172a, #1a1e2f)',
        color: '#f1f5f9'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Memproses...',
                text: 'Sedang mengupdate status',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            fetch('konfirmasi.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `ajax=1&id=${id}&status=${status}`
            })
            .then(res => res.json())
            .then(res => {
                if (res.success) {
                    const row = document.getElementById('row' + id);
                    if (row) row.remove();
                    
                    Swal.fire({
                        title: 'Berhasil!',
                        html: `Status pendaftaran <strong>${nama}</strong> berhasil diubah menjadi <strong>${status === 'diterima' ? 'DITERIMA' : 'DITOLAK'}</strong>`,
                        icon: 'success',
                        confirmButtonColor: '#22c55e',
                        background: 'linear-gradient(135deg, #0f172a, #1a1e2f)',
                        color: '#f1f5f9',
                        timer: 2000,
                        showConfirmButton: false
                    });
                    
                    setTimeout(() => {
                        const tbody = document.querySelector('tbody');
                        if (tbody && tbody.children.length === 0) {
                            location.reload();
                        }
                    }, 500);
                } else {
                    Swal.fire({
                        title: 'Gagal!',
                        text: res.message || 'Gagal mengupdate status. Silakan coba lagi.',
                        icon: 'error',
                        confirmButtonColor: '#22c55e',
                        background: 'linear-gradient(135deg, #0f172a, #1a1e2f)',
                        color: '#f1f5f9'
                    });
                }
            })
            .catch(err => {
                Swal.fire({
                    title: 'Error!',
                    text: 'Terjadi kesalahan pada server.',
                    icon: 'error',
                    confirmButtonColor: '#22c55e',
                    background: 'linear-gradient(135deg, #0f172a, #1a1e2f)',
                    color: '#f1f5f9'
                });
            });
        }
    });
}

function viewDetail(id) {
    const modal = document.getElementById('modalDetail');
    const modalContent = document.getElementById('modalDetailContent');
    
    modal.style.display = 'flex';
    modalContent.innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-success" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-3 text-secondary">Memuat data mahasiswa...</p>
        </div>
    `;
    
    fetch('get_maba_detail.php?id=' + id)
        .then(res => res.text())
        .then(html => {
            modalContent.innerHTML = html;
        })
        .catch(err => {
            modalContent.innerHTML = `
                <div class="text-center py-4">
                    <i class="bi bi-exclamation-triangle-fill text-danger fs-1"></i>
                    <p class="mt-3 text-danger">Gagal memuat data. Silakan coba lagi.</p>
                </div>
            `;
        });
}

function closeModal() {
    document.getElementById('modalDetail').style.display = 'none';
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeModal();
});

document.getElementById('modalDetail').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});
</script>

</body>
</html>