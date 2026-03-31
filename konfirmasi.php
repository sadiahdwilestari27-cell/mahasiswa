<?php
include "koneksi.php";
$data = mysqli_query($koneksi, "SELECT * FROM calon_maba WHERE status='pending' ORDER BY id_maba DESC");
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
    --accent-light: #4ade80;
    --accent-dark: #10b981;
    --text-primary: #f1f5f9;
    --text-secondary: #94a3b8;
    --border-glow: rgba(34,197,94,0.2);
}

body.dark {
    --bg-primary: linear-gradient(135deg, #020617 0%, #0f172a 55%, #020617 100%);
    --card-bg: linear-gradient(135deg, rgba(2,6,23,0.85), rgba(15,23,42,0.85));
    --text-primary: #e5e7eb;
    --text-secondary: #64748b;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', sans-serif;
    background: var(--bg-primary);
    color: var(--text-primary);
    min-height: 100vh;
    position: relative;
    overflow-x: hidden;
    transition: all 0.35s ease;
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

/* TOPBAR */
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
    transition: all 0.3s ease;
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
    transition: all 0.3s ease;
    background: rgba(34,197,94,0.05);
    border: 1px solid transparent;
}

.nav-link:hover {
    background: rgba(34,197,94,0.15);
    border-color: rgba(34,197,94,0.3);
    transform: translateY(-2px);
    color: #22c55e;
}

.nav-link i {
    font-size: 1.2rem;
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
    border: 1px solid rgba(34,197,94,0.3);
}

.theme-toggle:hover {
    transform: rotate(15deg) scale(1.1);
    background: rgba(34,197,94,0.2);
}

/* MAIN CONTENT */
.main-content {
    margin-left: 280px;
    padding: 110px 30px 40px;
    position: relative;
    z-index: 1;
    animation: slideIn 0.5s ease-out;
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

/* CONTENT BOX */
.content-box {
    background: var(--card-bg);
    backdrop-filter: blur(10px);
    border-radius: 32px;
    padding: 32px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.3);
    border: 1px solid var(--border-glow);
    transition: all 0.3s ease;
}

.content-box:hover {
    border-color: rgba(34,197,94,0.4);
    box-shadow: 0 25px 45px rgba(34,197,94,0.1);
}

/* HEADER */
.page-title {
    font-weight: 800;
    font-size: 1.8rem;
    background: linear-gradient(135deg, #22c55e, #10b981);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    margin-bottom: 5px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.page-sub {
    font-size: 0.85rem;
    color: var(--text-secondary);
    margin-bottom: 0;
}

/* EXPORT BUTTON */
.btn-export {
    background: linear-gradient(135deg, #22c55e, #10b981);
    color: white;
    font-weight: 600;
    padding: 10px 24px;
    border-radius: 40px;
    border: none;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
}

.btn-export:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(34,197,94,0.3);
    color: white;
}

/* TABLE */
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
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

td {
    padding: 14px 12px;
    border-bottom: 1px solid rgba(255,255,255,0.05);
    vertical-align: middle;
    color: var(--text-primary);
}

tbody tr {
    transition: all 0.2s ease;
}

tbody tr:hover {
    background: linear-gradient(90deg, rgba(34,197,94,0.08), transparent);
}

/* STATUS BADGE */
.badge-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    border-radius: 30px;
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.status-pending {
    background: linear-gradient(135deg, rgba(245,158,11,0.2), rgba(245,158,11,0.1));
    color: #fbbf24;
    border: 1px solid rgba(245,158,11,0.3);
}

.status-diterima {
    background: linear-gradient(135deg, rgba(34,197,94,0.2), rgba(16,185,129,0.1));
    color: #4ade80;
    border: 1px solid rgba(34,197,94,0.3);
}

.status-ditolak {
    background: linear-gradient(135deg, rgba(239,68,68,0.2), rgba(239,68,68,0.1));
    color: #f87171;
    border: 1px solid rgba(239,68,68,0.3);
}

/* ACTION BUTTONS */
.action-buttons {
    display: flex;
    gap: 8px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-accept, .btn-reject {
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
    box-shadow: 0 2px 8px rgba(34,197,94,0.3);
}

.btn-accept:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(34,197,94,0.4);
}

.btn-reject {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
    box-shadow: 0 2px 8px rgba(239,68,68,0.3);
}

.btn-reject:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(239,68,68,0.4);
}

.btn-view {
    background: rgba(34,197,94,0.1);
    border: 1px solid rgba(34,197,94,0.3);
    color: #22c55e;
    padding: 8px 14px;
    border-radius: 30px;
    font-size: 0.75rem;
    font-weight: 600;
    transition: all 0.3s ease;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.btn-view:hover {
    background: rgba(34,197,94,0.2);
    transform: translateY(-2px);
}

/* EMPTY STATE */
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

/* USER INITIAL */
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

/* MODAL */
.modal-box {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.8);
    backdrop-filter: blur(12px);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 10000;
    animation: fadeIn 0.2s ease;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.modal-card {
    background: linear-gradient(135deg, #0f172a, #1a1e2f);
    border: 1px solid rgba(34,197,94,0.3);
    border-radius: 32px;
    padding: 0;
    width: 900px;
    max-width: 95%;
    max-height: 85vh;
    overflow: hidden;
    box-shadow: 0 30px 60px rgba(0,0,0,0.5);
    animation: modalPop 0.3s ease;
}

@keyframes modalPop {
    from {
        transform: scale(0.95);
        opacity: 0;
    }
    to {
        transform: scale(1);
        opacity: 1;
    }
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
    display: flex;
    align-items: center;
    justify-content: center;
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
    transition: all 0.3s ease;
}

.btn-modal-close:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(239,68,68,0.4);
}

/* RESPONSIVE */
@media (max-width: 1200px) {
    .main-content {
        margin-left: 0;
        padding: 100px 20px 30px;
    }
    
    .topbar {
        left: 20px;
        right: 20px;
    }
}

@media (max-width: 768px) {
    .topbar {
        padding: 8px 16px;
        gap: 10px;
    }
    
    .nav-link {
        padding: 6px 12px;
        font-size: 12px;
    }
    
    .nav-link span {
        display: none;
    }
    
    .nav-link i {
        font-size: 1.1rem;
        margin: 0;
    }
    
    .theme-toggle {
        width: 35px;
        height: 35px;
        right: 12px;
    }
    
    .content-box {
        padding: 20px;
    }
    
    .page-title {
        font-size: 1.3rem;
    }
    
    th, td {
        padding: 10px 8px;
        font-size: 0.7rem;
    }
    
    .btn-accept, .btn-reject, .btn-view {
        padding: 5px 10px;
        font-size: 0.65rem;
    }
    
    .action-buttons {
        gap: 5px;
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

<!-- TOPBAR -->
<div class="topbar">
    <a href="kelola_maba.php" class="nav-link">
        <i class="bi bi-people-fill"></i>
        <span>Kelola Mahasiswa</span>
    </a>
    <a href="konfirmasi.php" class="nav-link active">
        <i class="bi bi-check2-circle"></i>
        <span>Konfirmasi Maba</span>
    </a>
    <div class="theme-toggle" onclick="toggleTheme()" title="Mode Gelap / Terang">
        <i class="bi bi-moon-stars-fill" id="themeIcon"></i>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">
    <div class="content-box">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <div class="page-title">
                    <i class="bi bi-check2-circle me-2"></i>Konfirmasi Calon Mahasiswa
                </div>
                <div class="page-sub">
                    <i class="bi bi-info-circle-fill me-1"></i>Klik ACC untuk menerima atau Tolak untuk menolak pendaftaran
                </div>
            </div>
            <a href="export_konfirmasi_maba.php" class="btn-export">
                <i class="bi bi-file-earmark-excel-fill"></i> Export Excel
            </a>
        </div>

        <div class="table-wrap">
            <?php if(mysqli_num_rows($data) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>Jurusan Pilihan</th>
                        <th>Status</th>
                        <th width="260">Aksi</th>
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
                            <span class="badge-status status-pending" id="status<?= $row['id_maba'] ?>">
                                <i class="bi bi-hourglass-split"></i> Pending
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn-accept" onclick="updateStatus(<?= $row['id_maba'] ?>, 'diterima', '<?= addslashes($row['nama']) ?>')">
                                    <i class="bi bi-check-circle-fill"></i> ACC
                                </button>
                                <button class="btn-reject" onclick="updateStatus(<?= $row['id_maba'] ?>, 'ditolak', '<?= addslashes($row['nama']) ?>')">
                                    <i class="bi bi-x-circle-fill"></i> Tolak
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
                <p>Belum ada calon mahasiswa dengan status pending</p>
                <small class="text-secondary">Semua pendaftaran telah diproses</small>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- MODAL DETAIL -->
<div class="modal-box" id="modalDetail">
    <div class="modal-card">
        <div class="modal-header">
            <h3><i class="bi bi-person-badge-fill me-2"></i>Detail Calon Mahasiswa</h3>
            <button class="modal-close-header" onclick="closeModal()">
                <i class="bi bi-x-lg"></i>
            </button>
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
            <button class="btn-modal-close" onclick="closeModal()">
                <i class="bi bi-x-circle-fill me-1"></i> Tutup
            </button>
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
    const confirmText = `Apakah Anda yakin ingin ${actionText} pendaftaran ${nama}?`;
    
    Swal.fire({
        title: 'Konfirmasi',
        text: confirmText,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: status === 'diterima' ? '#22c55e' : '#ef4444',
        cancelButtonColor: '#64748b',
        confirmButtonText: status === 'diterima' ? 'Ya, Terima' : 'Ya, Tolak',
        cancelButtonText: 'Batal',
        background: 'linear-gradient(135deg, #0f172a, #1a1e2f)',
        color: '#f1f5f9'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('ajax_update_status.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `id=${id}&status=${status}`
            })
            .then(res => res.json())
            .then(res => {
                if (res.success) {
                    const badge = document.getElementById('status' + id);
                    const row = document.getElementById('row' + id);
                    
                    if (status === 'diterima') {
                        badge.className = 'badge-status status-diterima';
                        badge.innerHTML = '<i class="bi bi-check-circle-fill"></i> Diterima';
                    } else {
                        badge.className = 'badge-status status-ditolak';
                        badge.innerHTML = '<i class="bi bi-x-circle-fill"></i> Ditolak';
                    }
                    
                    // Sembunyikan tombol aksi
                    const actionCell = row.querySelector('td:last-child');
                    actionCell.innerHTML = `
                        <div class="action-buttons">
                            <button class="btn-view" onclick="viewDetail(${id})">
                                <i class="bi bi-eye-fill"></i> Detail
                            </button>
                            <span class="badge-status ${status === 'diterima' ? 'status-diterima' : 'status-ditolak'}">
                                <i class="bi bi-${status === 'diterima' ? 'check-circle-fill' : 'x-circle-fill'}"></i>
                                ${status === 'diterima' ? 'Sudah Diterima' : 'Sudah Ditolak'}
                            </span>
                        </div>
                    `;
                    
                    Swal.fire({
                        title: 'Berhasil!',
                        text: `Status pendaftaran ${nama} berhasil diubah menjadi ${status === 'diterima' ? 'DITERIMA' : 'DITOLAK'}`,
                        icon: 'success',
                        confirmButtonColor: '#22c55e',
                        background: 'linear-gradient(135deg, #0f172a, #1a1e2f)',
                        color: '#f1f5f9'
                    });
                } else {
                    Swal.fire({
                        title: 'Gagal!',
                        text: 'Gagal mengupdate status. Silakan coba lagi.',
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
    
    fetch('detail_maba.php?id=' + id)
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

// Tutup modal dengan tombol ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeModal();
    }
});

// Tutup modal jika klik di luar konten
document.getElementById('modalDetail').addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal();
    }
});
</script>

</body>
</html>