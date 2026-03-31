<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login_admin.php");
    exit();
}

$admin = $_SESSION['admin'];
$query_admin = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$admin'");
$data_admin = mysqli_fetch_assoc($query_admin);

// Ambil data mahasiswa yang sudah upload bukti transfer
$query_maba = mysqli_query($koneksi, "SELECT * FROM calon_maba ORDER BY tanggal_daftar DESC");

// Hitung statistik
$total_data = mysqli_num_rows($query_maba);
$stat_acc = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM calon_maba WHERE status_daftar_ulang = 'diterima'"))['total'] ?? 0;
$stat_pending = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM calon_maba WHERE status_daftar_ulang = 'menunggu' OR status_daftar_ulang IS NULL"))['total'] ?? 0;
$stat_tolak = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM calon_maba WHERE status_daftar_ulang = 'ditolak'"))['total'] ?? 0;

date_default_timezone_set('Asia/Jakarta');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Ulang - Admin Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0a0c15 0%, #0f172a 50%, #1a1e2f 100%);
            color: #f1f5f9;
            min-height: 100vh;
        }
        .sidebar {
            background: linear-gradient(180deg, #0a0c15 0%, #0f172a 70%, #1a1e2f 100%) !important;
            border-right: 1px solid rgba(34,197,94,0.2);
            position: fixed;
            width: 280px;
            height: 100vh;
            z-index: 100;
        }
        .sidebar .nav-link {
            color: #94a3b8;
            padding: 12px 20px;
            margin: 5px 0;
            border-radius: 12px;
        }
        .sidebar .nav-link:hover { color: #22c55e; background: rgba(34,197,94,0.1); }
        .sidebar .nav-link.active { background: rgba(34,197,94,0.2); color: #22c55e; border-left: 3px solid #22c55e; }
        .content {
            margin-left: 280px;
            padding: 30px 35px 50px;
            position: relative;
            z-index: 1;
        }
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
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
            margin-bottom: 35px;
        }
        .stat-card {
            background: linear-gradient(135deg, rgba(15,23,42,0.85), rgba(26,30,47,0.85));
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 22px;
            border: 1px solid rgba(34,197,94,0.2);
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
        }
        .stat-card:hover { transform: translateY(-5px); border-color: rgba(34,197,94,0.5); }
        .stat-number { font-size: 2rem; font-weight: 800; color: #22c55e; }
        .stat-title { font-size: 0.85rem; color: #94a3b8; }
        .table-wrapper {
            background: linear-gradient(135deg, rgba(15,23,42,0.85), rgba(26,30,47,0.85));
            border-radius: 24px;
            overflow: hidden;
        }
        .table { color: #e2e8f0; margin-bottom: 0; }
        .table thead th { background: rgba(34,197,94,0.1); color: #22c55e; padding: 15px; border-bottom: 1px solid rgba(34,197,94,0.3); }
        .table tbody td { padding: 12px 15px; vertical-align: middle; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .table tbody tr:hover { background: rgba(34,197,94,0.05); }
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 14px;
            border-radius: 30px;
            font-size: 0.7rem;
            font-weight: 600;
        }
        .status-diterima { background: rgba(34,197,94,0.2); color: #4ade80; border: 1px solid rgba(34,197,94,0.3); }
        .status-menunggu { background: rgba(245,158,11,0.2); color: #fbbf24; border: 1px solid rgba(245,158,11,0.3); }
        .status-ditolak { background: rgba(239,68,68,0.2); color: #f87171; border: 1px solid rgba(239,68,68,0.3); }
        .btn-action {
            padding: 5px 12px;
            border-radius: 30px;
            font-size: 0.7rem;
            font-weight: 600;
            margin: 0 3px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-acc { background: rgba(34,197,94,0.15); border: 1px solid rgba(34,197,94,0.3); color: #4ade80; }
        .btn-acc:hover { background: #22c55e; color: white; transform: translateY(-2px); }
        .btn-tolak { background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.3); color: #f87171; }
        .btn-tolak:hover { background: #ef4444; color: white; transform: translateY(-2px); }
        .btn-view {
            background: rgba(34,197,94,0.15);
            border: 1px solid rgba(34,197,94,0.3);
            color: #22c55e;
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 0.7rem;
            cursor: pointer;
        }
        .btn-view:hover { background: rgba(34,197,94,0.3); color: #4ade80; }
        .modal-content {
            background: linear-gradient(135deg, #0f172a, #1a1e2f);
            border: 1px solid rgba(34,197,94,0.3);
            border-radius: 24px;
        }
        .alasan-text {
            background: rgba(239,68,68,0.1);
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 0.7rem;
            color: #f87171;
            margin-top: 5px;
            max-width: 200px;
            word-wrap: break-word;
        }
        .filter-select {
            background: rgba(34,197,94,0.05);
            border: 1px solid rgba(34,197,94,0.2);
            border-radius: 50px;
            padding: 10px 20px;
            color: #f1f5f9;
        }
        .search-wrapper {
            background: rgba(34,197,94,0.05);
            border-radius: 50px;
            padding: 5px 15px;
            border: 1px solid rgba(34,197,94,0.2);
        }
        .search-wrapper input {
            background: transparent;
            border: none;
            color: white;
            outline: none;
            width: 100%;
        }
        .btn-reset {
            background: rgba(34,197,94,0.15);
            border: 1px solid rgba(34,197,94,0.3);
            color: #22c55e;
            padding: 10px 25px;
            border-radius: 50px;
        }
        @media (max-width: 992px) { .content { margin-left: 0; padding: 20px; } .sidebar { transform: translateX(-100%); } }
        @media (max-width: 768px) { .stats-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="content">
    <div class="topbar">
        <div class="welcome">
            <h4>📋 Verifikasi Daftar Ulang</h4>
            <p>Kelola dan validasi daftar ulang mahasiswa baru</p>
        </div>
        <div class="date-badge">
            <i class="bi bi-calendar3 me-1"></i> <?= date('d F Y') ?>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card" onclick="filterByStatus('all')">
            <div class="stat-number"><?= $total_data ?></div>
            <div class="stat-title">Total Pengajuan</div>
        </div>
        <div class="stat-card" onclick="filterByStatus('menunggu')">
            <div class="stat-number"><?= $stat_pending ?></div>
            <div class="stat-title">Menunggu Verifikasi</div>
        </div>
        <div class="stat-card" onclick="filterByStatus('diterima')">
            <div class="stat-number"><?= $stat_acc ?></div>
            <div class="stat-title">Diterima (ACC)</div>
        </div>
        <div class="stat-card" onclick="filterByStatus('ditolak')">
            <div class="stat-number"><?= $stat_tolak ?></div>
            <div class="stat-title">Ditolak</div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-5">
            <div class="search-wrapper d-flex align-items-center gap-2">
                <i class="bi bi-search text-success"></i>
                <input type="text" id="searchInput" placeholder="Cari nama atau ID mahasiswa...">
            </div>
        </div>
        <div class="col-md-4">
            <select id="statusFilter" class="filter-select w-100">
                <option value="all">📋 Semua Status</option>
                <option value="menunggu">⏳ Menunggu Verifikasi</option>
                <option value="diterima">✅ Diterima (ACC)</option>
                <option value="ditolak">❌ Ditolak</option>
            </select>
        </div>
        <div class="col-md-3">
            <button class="btn-reset w-100" id="resetFilterBtn">Reset Filter</button>
        </div>
    </div>

    <div class="table-wrapper">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Mahasiswa</th>
                        <th>Jurusan</th>
                        <th>Bukti</th>
                        <th>Status</th>
                        <th>Alasan Tolak</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php if(mysqli_num_rows($query_maba) > 0):
                        mysqli_data_seek($query_maba, 0);
                        while($row = mysqli_fetch_assoc($query_maba)): 
                            $status = $row['status_daftar_ulang'];
                            if (empty($status)) $status = 'menunggu';
                    ?>
                    <tr data-status="<?= strtolower($status) ?>" data-nama="<?= strtolower($row['nama']) ?>" data-id="<?= $row['id_maba'] ?>">
                        <td><?= $row['id_maba'] ?></td>
                        <td>
                            <div class="fw-semibold"><?= htmlspecialchars($row['nama']) ?></div>
                            <small class="text-secondary"><?= htmlspecialchars($row['email']) ?></small>
                        </td>
                        <td><?= htmlspecialchars($row['jurusan'] ?? '-') ?></td>
                        <td>
                            <?php if(!empty($row['bukti_transfer']) && file_exists("uploads/bukti_transfer/" . $row['bukti_transfer'])): ?>
                                <button class="btn-view" onclick="previewBukti('uploads/bukti_transfer/<?= $row['bukti_transfer'] ?>')">
                                    <i class="bi bi-eye"></i> Lihat
                                </button>
                            <?php else: ?>-<?php endif; ?>
                        </td>
                        <td>
                            <?php if($status == 'diterima'): ?>
                                <span class="status-badge status-diterima"><i class="bi bi-check-circle-fill"></i> DITERIMA</span>
                            <?php elseif($status == 'ditolak'): ?>
                                <span class="status-badge status-ditolak"><i class="bi bi-x-circle-fill"></i> DITOLAK</span>
                            <?php else: ?>
                                <span class="status-badge status-menunggu"><i class="bi bi-clock-fill"></i> MENUNGGU</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($status == 'ditolak' && !empty($row['alasan_tolak'])): ?>
                                <div class="alasan-text">
                                    <i class="bi bi-chat-dots"></i> <?= htmlspecialchars(substr($row['alasan_tolak'], 0, 50)) ?>...
                                </div>
                            <?php else: ?>-<?php endif; ?>
                        </td>
                        <td>
                            <button class="btn-action btn-acc" onclick="acceptStudent(<?= $row['id_maba'] ?>)">
                                <i class="bi bi-check-circle"></i> ACC
                            </button>
                            <button class="btn-action btn-tolak" onclick="openRejectModal(<?= $row['id_maba'] ?>)">
                                <i class="bi bi-x-circle"></i> Tolak
                            </button>
                        </td>
                    </tr>
                    <?php endwhile; else: ?>
                    <tr><td colspan="7" class="text-center py-5">Belum ada pengajuan daftar ulang</td><td colspan="6"></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL PREVIEW BUKTI -->
<div class="modal fade" id="previewModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-success">Bukti Transfer</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="previewImage" src="" style="max-width:100%; max-height:400px; border-radius:10px;">
            </div>
        </div>
    </div>
</div>

<!-- MODAL ALASAN TOLAK -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger bg-opacity-25">
                <h5 class="modal-title text-danger"><i class="bi bi-exclamation-triangle"></i> Alasan Penolakan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <label class="form-label">Tuliskan alasan penolakan:</label>
                <textarea id="alasanTolak" class="form-control bg-dark text-white border-secondary" rows="4" placeholder="Contoh: Bukti transfer tidak jelas, data tidak lengkap..."></textarea>
                <input type="hidden" id="rejectId">
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-danger" onclick="confirmReject()">Kirim Penolakan</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
let currentFilter = 'all';
let currentSearch = '';

function filterTable() {
    const rows = document.querySelectorAll('#tableBody tr[data-status]');
    rows.forEach(row => {
        let status = row.getAttribute('data-status');
        const nama = row.getAttribute('data-nama');
        const id = row.getAttribute('data-id');
        
        if (!status || status === 'null') status = 'menunggu';
        
        const searchMatch = !currentSearch || 
            (nama && nama.includes(currentSearch.toLowerCase())) || 
            (id && id.toString().includes(currentSearch));
        const statusMatch = currentFilter === 'all' || status === currentFilter;
        
        row.style.display = (searchMatch && statusMatch) ? '' : 'none';
    });
}

function filterByStatus(status) {
    currentFilter = status;
    document.getElementById('statusFilter').value = status;
    filterTable();
}

function resetFilters() {
    currentFilter = 'all';
    currentSearch = '';
    document.getElementById('statusFilter').value = 'all';
    document.getElementById('searchInput').value = '';
    filterTable();
}

document.getElementById('searchInput')?.addEventListener('keyup', function(e) {
    currentSearch = this.value.toLowerCase();
    filterTable();
});

document.getElementById('statusFilter')?.addEventListener('change', function() {
    currentFilter = this.value;
    filterTable();
});

document.getElementById('resetFilterBtn')?.addEventListener('click', resetFilters);

function previewBukti(url) {
    document.getElementById('previewImage').src = url;
    new bootstrap.Modal(document.getElementById('previewModal')).show();
}

function openRejectModal(id) {
    document.getElementById('rejectId').value = id;
    document.getElementById('alasanTolak').value = '';
    new bootstrap.Modal(document.getElementById('rejectModal')).show();
}

function confirmReject() {
    const id = document.getElementById('rejectId').value;
    const alasan = document.getElementById('alasanTolak').value.trim();
    
    if (!alasan) {
        Swal.fire('Peringatan', 'Alasan penolakan harus diisi!', 'warning');
        return;
    }
    
    Swal.fire({
        title: 'Konfirmasi Penolakan',
        text: 'Yakin menolak daftar ulang ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Tolak!',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#ef4444'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'update_status_daftar_ulang.php',
                method: 'POST',
                data: { id: id, status: 'ditolak', alasan: alasan },
                dataType: 'json',
                success: function(res) {
                    if (res.success) {
                        Swal.fire('Berhasil', 'Status ditolak', 'success').then(() => location.reload());
                    } else {
                        Swal.fire('Error', res.message || 'Gagal update', 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Terjadi kesalahan', 'error');
                }
            });
        }
    });
}

function acceptStudent(id) {
    Swal.fire({
        title: 'Konfirmasi ACC',
        text: 'Yakin menyetujui daftar ulang ini?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, ACC!',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#22c55e'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'update_status_daftar_ulang.php',
                method: 'POST',
                data: { id: id, status: 'diterima' },
                dataType: 'json',
                success: function(res) {
                    if (res.success) {
                        Swal.fire('Berhasil', 'Mahasiswa diterima', 'success').then(() => location.reload());
                    } else {
                        Swal.fire('Error', res.message || 'Gagal update', 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Terjadi kesalahan', 'error');
                }
            });
        }
    });
}

filterTable();
</script>
</body>
</html>