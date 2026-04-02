<?php
session_start();
include "koneksi.php";

// Proses CRUD
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    // CREATE - Tambah Mahasiswa Baru
    if ($action == 'create') {
        $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
        $nik = mysqli_real_escape_string($koneksi, $_POST['nik']);
        $tempat_lahir = mysqli_real_escape_string($koneksi, $_POST['tempat_lahir']);
        $tanggal_lahir = mysqli_real_escape_string($koneksi, $_POST['tanggal_lahir']);
        $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
        $asal_sekolah = mysqli_real_escape_string($koneksi, $_POST['asal_sekolah']);
        $jurusan = mysqli_real_escape_string($koneksi, $_POST['jurusan']);
        $email = mysqli_real_escape_string($koneksi, $_POST['email']);
        $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
        $username = mysqli_real_escape_string($koneksi, $_POST['username'] ?? $email);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        
        $query = "INSERT INTO calon_maba (nama, nik, tempat_lahir, tanggal_lahir, alamat, asal_sekolah, jurusan, email, no_hp, username, password, status) 
                  VALUES ('$nama', '$nik', '$tempat_lahir', '$tanggal_lahir', '$alamat', '$asal_sekolah', '$jurusan', '$email', '$no_hp', '$username', '$password', 'pending')";
        
        if (mysqli_query($koneksi, $query)) {
            $_SESSION['success'] = "Mahasiswa baru berhasil ditambahkan!";
        } else {
            $_SESSION['error'] = "Gagal menambahkan: " . mysqli_error($koneksi);
        }
        header("Location: kelola_maba.php");
        exit();
    }
    
    // UPDATE - Edit Mahasiswa
    if ($action == 'update') {
        $id_maba = mysqli_real_escape_string($koneksi, $_POST['id_maba']);
        $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
        $nik = mysqli_real_escape_string($koneksi, $_POST['nik']);
        $tempat_lahir = mysqli_real_escape_string($koneksi, $_POST['tempat_lahir']);
        $tanggal_lahir = mysqli_real_escape_string($koneksi, $_POST['tanggal_lahir']);
        $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
        $asal_sekolah = mysqli_real_escape_string($koneksi, $_POST['asal_sekolah']);
        $jurusan = mysqli_real_escape_string($koneksi, $_POST['jurusan']);
        $email = mysqli_real_escape_string($koneksi, $_POST['email']);
        $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
        $username = mysqli_real_escape_string($koneksi, $_POST['username'] ?? $email);
        
        $password_query = "";
        if (!empty($_POST['password'])) {
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $password_query = ", password='$password'";
        }
        
        $query = "UPDATE calon_maba SET 
                  nama='$nama', 
                  nik='$nik', 
                  tempat_lahir='$tempat_lahir', 
                  tanggal_lahir='$tanggal_lahir', 
                  alamat='$alamat', 
                  asal_sekolah='$asal_sekolah', 
                  jurusan='$jurusan', 
                  email='$email', 
                  no_hp='$no_hp',
                  username='$username'
                  $password_query
                  WHERE id_maba='$id_maba'";
        
        if (mysqli_query($koneksi, $query)) {
            $_SESSION['success'] = "Data mahasiswa berhasil diupdate!";
        } else {
            $_SESSION['error'] = "Gagal mengupdate: " . mysqli_error($koneksi);
        }
        header("Location: kelola_maba.php");
        exit();
    }
    
    // UPDATE STATUS MAHASISWA
    if ($action == 'update_status') {
        $id_maba = mysqli_real_escape_string($koneksi, $_POST['id_maba']);
        $status = mysqli_real_escape_string($koneksi, $_POST['status']);
        $alasan_tolak = isset($_POST['alasan_tolak']) ? mysqli_real_escape_string($koneksi, $_POST['alasan_tolak']) : null;
        
        $nim_update = "";
        if ($status == 'diterima') {
            $cek_nim = mysqli_query($koneksi, "SELECT nim FROM calon_maba WHERE id_maba='$id_maba'");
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
        
        $alasan_update = "";
        if ($status == 'ditolak' && !empty($alasan_tolak)) {
            $alasan_update = ", alasan_tolak='$alasan_tolak'";
        } elseif ($status == 'diterima') {
            $alasan_update = ", alasan_tolak=NULL";
        }
        
        $query = "UPDATE calon_maba SET status='$status' $nim_update $alasan_update WHERE id_maba='$id_maba'";
        
        if (mysqli_query($koneksi, $query)) {
            $status_text = "";
            if ($status == 'diterima') $status_text = "DITERIMA";
            elseif ($status == 'ditolak') $status_text = "DITOLAK";
            else $status_text = "PENDING";
            $_SESSION['success'] = "Status mahasiswa berhasil diupdate menjadi $status_text!";
        } else {
            $_SESSION['error'] = "Gagal mengupdate status: " . mysqli_error($koneksi);
        }
        header("Location: kelola_maba.php");
        exit();
    }
    
    // DELETE - Hapus Mahasiswa
    if ($action == 'delete') {
        $id_maba = mysqli_real_escape_string($koneksi, $_POST['id_maba']);
        
        $query_file = mysqli_query($koneksi, "SELECT foto, ijazah_pdf, kartu_keluarga, akte_kelahiran, kartu_pelajar_ktp, bukti_transfer FROM calon_maba WHERE id_maba='$id_maba'");
        $files = mysqli_fetch_assoc($query_file);
        
        $upload_dirs = ['foto', 'ijazah', 'kk', 'akte', 'ktp', 'bukti_transfer'];
        $fields = ['foto', 'ijazah_pdf', 'kartu_keluarga', 'akte_kelahiran', 'kartu_pelajar_ktp', 'bukti_transfer'];
        foreach ($upload_dirs as $idx => $dir) {
            if (!empty($files[$fields[$idx]]) && file_exists("uploads/$dir/" . $files[$fields[$idx]])) {
                unlink("uploads/$dir/" . $files[$fields[$idx]]);
            }
        }
        
        $query = "DELETE FROM calon_maba WHERE id_maba='$id_maba'";
        if (mysqli_query($koneksi, $query)) {
            $_SESSION['success'] = "Mahasiswa berhasil dihapus!";
        } else {
            $_SESSION['error'] = "Gagal menghapus: " . mysqli_error($koneksi);
        }
        header("Location: kelola_maba.php");
        exit();
    }
}

// Ambil data mahasiswa
$data = mysqli_query($koneksi, "SELECT * FROM calon_maba ORDER BY id_maba DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Calon Mahasiswa - PMB Admin</title>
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
}

.nav-link:hover {
    background: rgba(34,197,94,0.15);
    border-color: rgba(34,197,94,0.3);
    transform: translateY(-2px);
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

.btn-add {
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
    cursor: pointer;
}

.btn-add:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(34,197,94,0.3);
}

.btn-export {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: white;
    font-weight: 600;
    padding: 10px 24px;
    border-radius: 40px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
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

tbody tr:hover {
    background: linear-gradient(90deg, rgba(34,197,94,0.08), transparent);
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

.action-buttons {
    display: flex;
    gap: 8px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-action {
    background: rgba(34,197,94,0.1);
    border: 1px solid rgba(34,197,94,0.3);
    color: #22c55e;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 600;
    transition: all 0.3s ease;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.btn-action:hover {
    background: linear-gradient(135deg, #22c55e, #10b981);
    color: white;
    transform: translateY(-2px);
}

.btn-delete {
    background: rgba(239,68,68,0.1);
    border-color: rgba(239,68,68,0.3);
    color: #f87171;
}

.btn-delete:hover {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
}

.btn-edit {
    background: rgba(59,130,246,0.1);
    border-color: rgba(59,130,246,0.3);
    color: #60a5fa;
}

.btn-edit:hover {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: white;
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
    background: #ffffff !important;
    border-radius: 32px;
    width: 500px;
    max-width: 95%;
    max-height: 85vh;
    overflow: hidden;
    box-shadow: 0 30px 60px rgba(0,0,0,0.2);
}

.modal-card-large {
    width: 900px;
}

.modal-header {
    padding: 20px 28px;
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header h3 {
    margin: 0;
    font-size: 1.2rem;
    font-weight: 700;
    color: #0f172a !important;
}

.modal-header h3 i {
    color: #22c55e;
}

.modal-close-header {
    background: #f1f5f9;
    border: none;
    color: #64748b;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    cursor: pointer;
}

.modal-close-header:hover {
    background: #ef4444;
    color: white;
}

.modal-body {
    padding: 28px;
    overflow-y: auto;
    max-height: calc(85vh - 80px);
    background: #ffffff;
}

.modal-footer {
    padding: 16px 28px;
    border-top: 1px solid #e2e8f0;
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    background: #f8fafc;
}

.btn-modal-close {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
    border: none;
    border-radius: 30px;
    padding: 10px 28px;
    font-weight: 600;
    cursor: pointer;
}

.btn-modal-save {
    background: linear-gradient(135deg, #22c55e, #10b981);
    color: white;
    border: none;
    border-radius: 30px;
    padding: 10px 28px;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.form-group {
    margin-bottom: 18px;
}

.form-group label {
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    color: #22c55e;
    display: block;
    margin-bottom: 6px;
}

.form-control {
    background: #ffffff !important;
    border: 1px solid #e2e8f0 !important;
    border-radius: 12px;
    padding: 12px 16px;
    color: #1e293b !important;
    font-size: 0.85rem;
    width: 100%;
}

.form-control:focus {
    border-color: #22c55e !important;
    box-shadow: 0 0 0 3px rgba(34,197,94,0.1);
}

.form-row {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
}

.alert {
    border-radius: 16px;
    padding: 12px 20px;
    margin-bottom: 20px;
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

@media (max-width: 1200px) {
    .main-content { margin-left: 0; padding: 100px 20px 30px; }
    .topbar { left: 20px; right: 20px; }
}

@media (max-width: 768px) {
    .form-row { grid-template-columns: 1fr; }
    .action-buttons { flex-direction: column; }
}
</style>
</head>

<body>

<?php include 'sidebar.php'; ?>

<div class="topbar">
    <a href="kelola_maba.php" class="nav-link active">
        <i class="bi bi-people-fill"></i>
        <span>Kelola Mahasiswa</span>
    </a>
    <a href="konfirmasi.php" class="nav-link">
        <i class="bi bi-check2-circle"></i>
        <span>Konfirmasi</span>
    </a>
    <div class="theme-toggle" onclick="document.body.classList.toggle('dark')">
        <i class="bi bi-moon-stars-fill"></i>
    </div>
</div>

<div class="main-content">
    <div class="content-box">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <div class="page-title">
                    <i class="bi bi-mortarboard-fill me-2"></i>Kelola Calon Mahasiswa
                </div>
                <div class="text-secondary">Lihat, tambah, edit, dan update status mahasiswa</div>
            </div>
            <div class="d-flex gap-2">
                <button class="btn-add" onclick="openAddModal()">
                    <i class="bi bi-plus-circle-fill"></i> Tambah Mahasiswa
                </button>
                <a href="export_kelola_maba.php" class="btn-export">
                    <i class="bi bi-file-earmark-excel-fill"></i> Export Excel
                </a>
            </div>
        </div>

        <?php if(isset($_SESSION['success'])): ?>
        <div class="alert alert-success" style="background: rgba(34,197,94,0.2); border: 1px solid #22c55e; color: #4ade80;">
            <i class="bi bi-check-circle-fill me-2"></i> <?= $_SESSION['success'] ?>
        </div>
        <?php unset($_SESSION['success']); endif; ?>
        
        <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger" style="background: rgba(239,68,68,0.2); border: 1px solid #ef4444; color: #f87171;">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= $_SESSION['error'] ?>
        </div>
        <?php unset($_SESSION['error']); endif; ?>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>Jurusan</th>
                        <th>NIM</th>
                        <th>Status</th>
                        <th width="200">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if(mysqli_num_rows($data) > 0): ?>
                    <?php $no = 1; while($row = mysqli_fetch_assoc($data)): ?>
                    <tr id="row<?= $row['id_maba'] ?>">
                        <td class="text-center fw-bold" style="color: #22c55e;"><?= $no++ ?></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div style="width: 32px; height: 32px; background: linear-gradient(135deg, #22c55e, #10b981); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-weight: 600;">
                                    <?= strtoupper(substr($row['nama'], 0, 1)) ?>
                                </div>
                                <span><?= htmlspecialchars($row['nama']) ?></span>
                            </div>
                        </td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['jurusan'] ?? 'Belum memilih') ?></td>
                        <td><?= $row['nim'] ?: '-' ?></td>
                        <td class="text-center">
                            <span class="badge-status status-<?= $row['status'] ?? 'pending' ?>" id="status<?= $row['id_maba'] ?>">
                                <i class="bi bi-<?= ($row['status'] ?? 'pending') == 'pending' ? 'hourglass-split' : (($row['status'] ?? 'pending') == 'diterima' ? 'check-circle-fill' : 'x-circle-fill') ?>"></i>
                                <?php 
                                $status = $row['status'] ?? 'pending';
                                if($status == 'pending') echo "PENDING";
                                elseif($status == 'diterima') echo "DITERIMA";
                                elseif($status == 'ditolak') echo "DITOLAK";
                                ?>
                            </span>
                            <?php if($row['alasan_tolak']): ?>
                                <small class="d-block text-danger" style="font-size: 0.6rem;"><?= substr($row['alasan_tolak'], 0, 30) ?>...</small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn-action btn-edit" onclick="openEditModal(<?= $row['id_maba'] ?>)">
                                    <i class="bi bi-pencil-fill"></i> Edit
                                </button>
                                <button class="btn-action" onclick="openStatusModal(<?= $row['id_maba'] ?>, '<?= addslashes($row['nama']) ?>', '<?= $row['status'] ?? 'pending' ?>')">
                                    <i class="bi bi-check2-circle"></i> Status
                                </button>
                                <button class="btn-action btn-delete" onclick="confirmDelete(<?= $row['id_maba'] ?>, '<?= addslashes($row['nama']) ?>')">
                                    <i class="bi bi-trash-fill"></i> Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <div class="empty-state">
                                <i class="bi bi-inbox"></i>
                                <p>Belum ada data mahasiswa terdaftar</p>
                                <button class="btn-add mt-3" onclick="openAddModal()">Tambah Mahasiswa</button>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah/Edit Mahasiswa -->
<div class="modal-box" id="formModal">
    <div class="modal-card modal-card-large">
        <div class="modal-header">
            <h3 id="formModalTitle"><i class="bi bi-person-plus-fill me-2"></i>Tambah Mahasiswa</h3>
            <button class="modal-close-header" onclick="closeFormModal()"><i class="bi bi-x-lg"></i></button>
        </div>
        <form id="mahasiswaForm" method="POST">
            <div class="modal-body">
                <input type="hidden" name="action" id="formAction" value="create">
                <input type="hidden" name="id_maba" id="editId">
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" id="nama" class="form-control" required autofocus>
                    </div>
                    <div class="form-group">
                        <label>NIK</label>
                        <input type="text" name="nik" id="nik" class="form-control" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" id="tempat_lahir" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="alamat" id="alamat" class="form-control" required></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Asal Sekolah</label>
                        <input type="text" name="asal_sekolah" id="asal_sekolah" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Jurusan</label>
                        <select name="jurusan" id="jurusan" class="form-control" required>
                            <option value="">Pilih Jurusan</option>
                            <option value="Teknik Informatika">Teknik Informatika</option>
                            <option value="Sistem Informasi">Sistem Informasi</option>
                            <option value="Teknik Elektro">Teknik Elektro</option>
                            <option value="Teknik Mesin">Teknik Mesin</option>
                            <option value="Manajemen">Manajemen</option>
                            <option value="Akuntansi">Akuntansi</option>
                            <option value="Hukum">Hukum</option>
                            <option value="Psikologi">Psikologi</option>
                            <option value="Pendidikan Guru">Pendidikan Guru</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" id="email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>No. HP</label>
                        <input type="text" name="no_hp" id="no_hp" class="form-control" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" id="username" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Status Awal</label>
                        <select name="status" id="status" class="form-control">
                            <option value="pending">Pending (Belum Diverifikasi)</option>
                            <option value="diterima">Diterima</option>
                            <option value="ditolak">Ditolak</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-row" id="passwordFields">
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                        <small>Minimal 6 karakter</small>
                    </div>
                    <div class="form-group">
                        <label>Konfirmasi Password</label>
                        <input type="password" name="konfirmasi_password" id="konfirmasi_password" class="form-control" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-modal-close" onclick="closeFormModal()">Batal</button>
                <button type="submit" class="btn-modal-save"><i class="bi bi-save-fill"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Update Status -->
<div class="modal-box" id="statusModal">
    <div class="modal-card">
        <div class="modal-header">
            <h3><i class="bi bi-check2-circle me-2"></i>Update Status Mahasiswa</h3>
            <button class="modal-close-header" onclick="closeStatusModal()"><i class="bi bi-x-lg"></i></button>
        </div>
        <form method="POST">
            <div class="modal-body">
                <input type="hidden" name="action" value="update_status">
                <input type="hidden" name="id_maba" id="status_id">
                
                <div class="form-group">
                    <label>Nama Mahasiswa</label>
                    <input type="text" id="status_nama" class="form-control" readonly>
                </div>
                
                <div class="form-group">
                    <label>Status Mahasiswa</label>
                    <select name="status" id="status_select" class="form-control" required onchange="toggleAlasanTolak()">
                        <option value="pending">⏳ PENDING (Belum Diverifikasi)</option>
                        <option value="diterima">✅ DITERIMA (Lulus Seleksi)</option>
                        <option value="ditolak">❌ DITOLAK (Tidak Lulus)</option>
                    </select>
                </div>
                
                <div class="form-group" id="alasan_tolak_group" style="display: none;">
                    <label>Alasan Penolakan</label>
                    <textarea name="alasan_tolak" id="alasan_tolak" class="form-control" rows="3" placeholder="Masukkan alasan penolakan..."></textarea>
                </div>
                
                <div class="alert alert-info mt-3" style="background: #e8f5e9; color: #2e7d32; border: 1px solid #22c55e;">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    <small>Jika status diubah menjadi <strong>DITERIMA</strong>, NIM akan otomatis digenerate.</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-modal-close" onclick="closeStatusModal()">Batal</button>
                <button type="submit" class="btn-modal-save"><i class="bi bi-save-fill"></i> Update Status</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function openAddModal() {
    document.getElementById('formModalTitle').innerHTML = '<i class="bi bi-person-plus-fill me-2"></i>Tambah Mahasiswa';
    document.getElementById('formAction').value = 'create';
    document.getElementById('mahasiswaForm').reset();
    document.getElementById('editId').value = '';
    document.getElementById('password').required = true;
    document.getElementById('konfirmasi_password').required = true;
    document.getElementById('passwordFields').style.display = 'grid';
    document.getElementById('formModal').style.display = 'flex';
    setTimeout(() => {
        document.getElementById('nama').focus();
    }, 100);
}

function openEditModal(id) {
    fetch('get_maba.php?id=' + id)
        .then(res => res.json())
        .then(data => {
            document.getElementById('formModalTitle').innerHTML = '<i class="bi bi-pencil-fill me-2"></i>Edit Mahasiswa';
            document.getElementById('formAction').value = 'update';
            document.getElementById('editId').value = data.id_maba;
            document.getElementById('nama').value = data.nama;
            document.getElementById('nik').value = data.nik;
            document.getElementById('tempat_lahir').value = data.tempat_lahir;
            document.getElementById('tanggal_lahir').value = data.tanggal_lahir;
            document.getElementById('alamat').value = data.alamat;
            document.getElementById('asal_sekolah').value = data.asal_sekolah;
            document.getElementById('jurusan').value = data.jurusan;
            document.getElementById('email').value = data.email;
            document.getElementById('no_hp').value = data.no_hp;
            document.getElementById('username').value = data.username || data.email;
            document.getElementById('password').required = false;
            document.getElementById('konfirmasi_password').required = false;
            document.getElementById('password').value = '';
            document.getElementById('konfirmasi_password').value = '';
            document.getElementById('passwordFields').style.display = 'grid';
            document.getElementById('formModal').style.display = 'flex';
        })
        .catch(err => console.error(err));
}

function openStatusModal(id, nama, currentStatus) {
    document.getElementById('status_id').value = id;
    document.getElementById('status_nama').value = nama;
    document.getElementById('status_select').value = currentStatus;
    toggleAlasanTolak();
    document.getElementById('statusModal').style.display = 'flex';
}

function toggleAlasanTolak() {
    const status = document.getElementById('status_select').value;
    const alasanGroup = document.getElementById('alasan_tolak_group');
    if (status === 'ditolak') {
        alasanGroup.style.display = 'block';
    } else {
        alasanGroup.style.display = 'none';
    }
}

function confirmDelete(id, nama) {
    Swal.fire({
        title: 'Hapus Mahasiswa?',
        html: `Apakah Anda yakin ingin menghapus <strong>${nama}</strong>?<br><small>Data yang dihapus tidak dapat dikembalikan!</small>`,
        icon: 'warning',
        background: '#0f172a',
        color: '#f1f5f9',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
        confirmButtonText: '<i class="bi bi-trash-fill me-1"></i> Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '';
            const input1 = document.createElement('input');
            input1.type = 'hidden';
            input1.name = 'action';
            input1.value = 'delete';
            const input2 = document.createElement('input');
            input2.type = 'hidden';
            input2.name = 'id_maba';
            input2.value = id;
            form.appendChild(input1);
            form.appendChild(input2);
            document.body.appendChild(form);
            form.submit();
        }
    });
}

function closeFormModal() {
    document.getElementById('formModal').style.display = 'none';
}

function closeStatusModal() {
    document.getElementById('statusModal').style.display = 'none';
}

// Submit dengan tombol Enter
document.getElementById('mahasiswaForm').addEventListener('keypress', function(e) {
    if (e.key === 'Enter' && e.target.tagName !== 'TEXTAREA') {
        e.preventDefault();
        this.dispatchEvent(new Event('submit'));
    }
});

// Validasi form
document.getElementById('mahasiswaForm').addEventListener('submit', function(e) {
    const action = document.getElementById('formAction').value;
    const password = document.getElementById('password').value;
    const konfirmasi = document.getElementById('konfirmasi_password').value;
    
    if (action === 'create') {
        if (!password || password.length < 6) {
            e.preventDefault();
            Swal.fire('Error', 'Password minimal 6 karakter!', 'error');
            return false;
        }
        if (password !== konfirmasi) {
            e.preventDefault();
            Swal.fire('Error', 'Konfirmasi password tidak sesuai!', 'error');
            return false;
        }
    } else if (action === 'update') {
        if (password && password.length > 0) {
            if (password.length < 6) {
                e.preventDefault();
                Swal.fire('Error', 'Password minimal 6 karakter!', 'error');
                return false;
            }
            if (password !== konfirmasi) {
                e.preventDefault();
                Swal.fire('Error', 'Konfirmasi password tidak sesuai!', 'error');
                return false;
            }
        }
    }
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeFormModal();
        closeStatusModal();
    }
});

document.getElementById('formModal').addEventListener('click', function(e) {
    if (e.target === this) closeFormModal();
});

document.getElementById('statusModal').addEventListener('click', function(e) {
    if (e.target === this) closeStatusModal();
});
</script>

</body>
</html>