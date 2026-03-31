<?php
include "koneksi.php";
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ================= SESSION =================
if (!isset($_SESSION['id_maba'])) {
    header("Location: login.php");
    exit();
}
$id_maba = $_SESSION['id_maba'];

// ================= AMBIL DATA =================
$query = mysqli_query($koneksi, "SELECT * FROM calon_maba WHERE id_maba='$id_maba'");
$data = mysqli_fetch_assoc($query);
if (!$data) die("Data tidak ditemukan.");

// ================= UPLOAD FUNCTION =================
function uploadFile($file, $folder, $allowed, $oldFile = null) {
    if (!isset($file) || $file['error'] == 4) return null;
    if ($file['error'] !== 0) return null;

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) return null;

    if (!is_dir($folder)) mkdir($folder, 0777, true);

    if ($oldFile && file_exists("$folder/$oldFile")) unlink("$folder/$oldFile");

    $newName = uniqid() . "." . $ext;
    if (move_uploaded_file($file['tmp_name'], "$folder/$newName")) return $newName;
    return null;
}

// ================= DELETE FILE =================
if (isset($_POST['action']) && $_POST['action'] == 'delete_file') {
    $field = $_POST['field'];
    $folderMap = [
        'foto' => 'uploads/foto',
        'ijazah_pdf' => 'uploads/ijazah',
        'kartu_keluarga' => 'uploads/kk',
        'akte_kelahiran' => 'uploads/akte',
        'kartu_pelajar_ktp' => 'uploads/ktp'
    ];

    if (isset($folderMap[$field]) && !empty($data[$field])) {
        $path = $folderMap[$field] . "/" . $data[$field];
        if (file_exists($path)) unlink($path);
        mysqli_query($koneksi, "UPDATE calon_maba SET $field = NULL WHERE id_maba='$id_maba'");
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// ================= CEK KELENGKAPAN =================
$wajib = ['foto','ijazah_pdf','kartu_keluarga','akte_kelahiran','kartu_pelajar_ktp'];
$isLengkap = true;
$dokumenKosong = [];
foreach ($wajib as $r) {
    if (empty($data[$r])) { 
        $isLengkap = false; 
        $dokumenKosong[] = $r;
    }
}

// ================= PROSES UPLOAD =================
$showSuccessPopup = false;
$showWarningPopup = false;

if (!$isLengkap && $_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'upload') {

    $updates = [];
    $fileChanged = false;

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $fotoUpload = uploadFile($_FILES['foto'], "uploads/foto", ['jpg','jpeg','png'], $data['foto']);
        if ($fotoUpload) {
            $updates[] = "foto = '$fotoUpload'";
            $fileChanged = true;
        }
    }

    if (isset($_FILES['ijazah_pdf']) && $_FILES['ijazah_pdf']['error'] == 0) {
        $ijazahUpload = uploadFile($_FILES['ijazah_pdf'], "uploads/ijazah", ['pdf'], $data['ijazah_pdf']);
        if ($ijazahUpload) {
            $updates[] = "ijazah_pdf = '$ijazahUpload'";
            $fileChanged = true;
        }
    }

    if (isset($_FILES['kartu_keluarga']) && $_FILES['kartu_keluarga']['error'] == 0) {
        $kkUpload = uploadFile($_FILES['kartu_keluarga'], "uploads/kk", ['pdf'], $data['kartu_keluarga']);
        if ($kkUpload) {
            $updates[] = "kartu_keluarga = '$kkUpload'";
            $fileChanged = true;
        }
    }

    if (isset($_FILES['akte_kelahiran']) && $_FILES['akte_kelahiran']['error'] == 0) {
        $akteUpload = uploadFile($_FILES['akte_kelahiran'], "uploads/akte", ['pdf'], $data['akte_kelahiran']);
        if ($akteUpload) {
            $updates[] = "akte_kelahiran = '$akteUpload'";
            $fileChanged = true;
        }
    }

    if (isset($_FILES['kartu_pelajar_ktp']) && $_FILES['kartu_pelajar_ktp']['error'] == 0) {
        $ktpUpload = uploadFile($_FILES['kartu_pelajar_ktp'], "uploads/ktp", ['pdf'], $data['kartu_pelajar_ktp']);
        if ($ktpUpload) {
            $updates[] = "kartu_pelajar_ktp = '$ktpUpload'";
            $fileChanged = true;
        }
    }

    if ($fileChanged && !empty($updates)) {
        $sql = "UPDATE calon_maba SET " . implode(', ', $updates) . " WHERE id_maba = '$id_maba'";
        mysqli_query($koneksi, $sql);
    }

    // Reload ulang data
    $query = mysqli_query($koneksi, "SELECT * FROM calon_maba WHERE id_maba='$id_maba'");
    $data = mysqli_fetch_assoc($query);

    // Cek ulang kelengkapan
    $isLengkap = true;
    foreach ($wajib as $r) if (empty($data[$r])) $isLengkap = false;

    if ($isLengkap) {
       mysqli_query($koneksi, "UPDATE calon_maba SET status = 'lengkap' WHERE id_maba = $id_maba");
        $_SESSION['data_lengkap'] = true;
        header("Location: " . $_SERVER['PHP_SELF'] . "?success=1");
        exit();
    } else {
        header("Location: " . $_SERVER['PHP_SELF'] . "?warning=1");
        exit();
    }
}

if (isset($_GET['success']) && $_GET['success'] == 1) $showSuccessPopup = true;
if (isset($_GET['warning']) && $_GET['warning'] == 1) $showWarningPopup = true;

// ================= INFORMASI TANGGAL TES =================
$tanggal_tes = "21 April 2026";
$waktu_tes = "08:00 WIB";
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title><?= $isLengkap ? 'Data Lengkap' : 'Lengkapi Data' ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

<style>
:root {
    --primary: #0f172a;
    --primary-dark: #0a0c15;
    --secondary: #14532d;
    --accent: #22c55e;
    --accent-dark: #16a34a;
    --accent-light: #4ade80;
    --danger: #ef4444;
    --success: #22c55e;
    --warning: #f59e0b;
    --text-light: #f1f5f9;
    --text-gray: #94a3b8;
}

body {
    font-family: 'Inter', sans-serif;
    min-height: 100vh;
    background: linear-gradient(135deg, #0a0c15 0%, #0f172a 50%, #1a1e2f 100%);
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

.card-form {
    max-width: 900px;
    width: 100%;
    background: linear-gradient(135deg, rgba(15,23,42,0.95), rgba(26,30,47,0.95));
    backdrop-filter: blur(10px);
    border-radius: 28px;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.4);
    animation: fadeUp .6s ease;
    margin: 0 auto;
    border: 1px solid rgba(34,197,94,0.3);
    transition: all 0.3s ease;
}

.card-form:hover {
    border-color: rgba(34,197,94,0.5);
    box-shadow: 0 30px 60px rgba(34,197,94,0.1);
}

@keyframes fadeUp{
    from{opacity:0;transform:translateY(20px)}
    to{opacity:1;transform:none}
}

.card-header-custom {
    background: linear-gradient(135deg, #14532d, #1b5e20);
    color: white;
    padding: 1.7rem;
    text-align: center;
    border-radius: 28px 28px 0 0;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

.card-header-custom h3 {
    font-weight: 900;
}

.card-body {
    padding: 2rem 2.2rem;
}

.form-label {
    font-weight: 700;
    color: #22c55e;
    letter-spacing: 0.5px;
}

.upload-box {
    background: rgba(34,197,94,0.08);
    border-radius: 20px;
    padding: 1rem 1.2rem;
    margin-bottom: 1.3rem;
    transition: all 0.3s ease;
    border: 1px solid rgba(34,197,94,0.2);
}

.btn-main {
    background: linear-gradient(135deg, #22c55e, #10b981);
    border: none;
    font-weight: 700;
    color: white;
    border-radius: 40px;
    padding: 0.75rem;
    transition: all 0.3s ease;
}

.btn-main:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(34,197,94,0.4);
    background: linear-gradient(135deg, #16a34a, #15803d);
}

.btn-back {
    background: rgba(34,197,94,0.15);
    border: 1px solid rgba(34,197,94,0.3);
    font-weight: 700;
    border-radius: 40px;
    padding: 0.75rem;
    color: #22c55e;
    transition: all 0.3s ease;
}

.btn-back:hover {
    background: rgba(34,197,94,0.25);
    color: #4ade80;
    transform: translateY(-2px);
    border-color: #22c55e;
}

/* ================= POPUP ================= */
.popup-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.8);
    backdrop-filter: blur(8px);
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 10000;
}

.popup-content {
    background: linear-gradient(135deg, #0f172a, #1a1e2f);
    border-radius: 28px;
    width: 90%;
    max-width: 460px;
    overflow: hidden;
    box-shadow: 0 25px 60px rgba(0,0,0,0.5);
    animation: popIn .25s ease;
    border: 1px solid rgba(34,197,94,0.3);
}

@keyframes popIn{
    from{opacity:0; transform:scale(.9)}
    to{opacity:1; transform:scale(1)}
}

.popup-header {
    background: linear-gradient(135deg, #14532d, #1b5e20);
    color: white;
    padding: 22px;
    text-align: center;
}

.popup-header.locked {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: white;
}

.popup-header h4 {
    font-weight: 800;
    margin: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    font-size: 1.35rem;
}

.popup-body {
    padding: 26px 28px;
    text-align: center;
    font-size: 1.05rem;
    color: #cbd5e1;
    font-weight: 500;
}

.popup-footer {
    padding: 0 28px 28px;
    display: flex;
    gap: 14px;
    justify-content: center;
}

.popup-btn {
    padding: 11px 28px;
    border-radius: 40px;
    border: none;
    font-weight: 700;
    font-size: .95rem;
    cursor: pointer;
    min-width: 140px;
    transition: all 0.3s ease;
}

.popup-btn.primary {
    background: linear-gradient(135deg, #22c55e, #10b981);
    color: white;
}

.popup-btn.primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(34,197,94,0.4);
}

.popup-btn.secondary {
    background: rgba(34,197,94,0.15);
    color: #22c55e;
    border: 1px solid rgba(34,197,94,0.3);
}

.popup-btn.secondary:hover {
    background: rgba(34,197,94,0.25);
    color: #4ade80;
}

/* ================= NOTIFICATION ================= */
.notification {
    position: fixed;
    top: 20px;
    right: 20px;
    background: linear-gradient(135deg, #0f172a, #1a1e2f);
    border-radius: 16px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.3);
    padding: 15px 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    z-index: 10001;
    border: 1px solid rgba(34,197,94,0.3);
}

.notification.warning {
    border-left: 5px solid #f59e0b;
}

/* ================= PREVIEW STYLE ================= */
.preview-container {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-top: 10px;
}

.preview-thumb {
    width: 80px;
    height: 80px;
    border-radius: 16px;
    border: 1px solid rgba(34,197,94,0.3);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    background: rgba(34,197,94,0.08);
    position: relative;
    cursor: pointer;
}

.preview-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.file-info {
    display: flex;
    flex-direction: column;
    flex: 1;
}

.file-name {
    font-size: 0.85rem;
    font-weight: 500;
    color: #f1f5f9;
}

.file-size {
    font-size: 0.7rem;
    color: #94a3b8;
}

/* ================= STATUS BADGE ================= */
.status-badge {
    padding: 6px 12px;
    border-radius: 30px;
    font-size: 0.75rem;
    font-weight: 600;
    display: inline-block;
}

.status-uploaded {
    background: rgba(34,197,94,0.2);
    color: #4ade80;
    border: 1px solid rgba(34,197,94,0.3);
}

.status-empty {
    background: rgba(245,158,11,0.2);
    color: #fbbf24;
    border: 1px solid rgba(245,158,11,0.3);
}

.status-new {
    background: rgba(34,197,94,0.15);
    color: #22c55e;
    border: 1px solid rgba(34,197,94,0.3);
}

/* ================= FILE ACTION BUTTONS ================= */
.file-actions {
    display: flex;
    gap: 8px;
    margin-top: 8px;
}

.file-action-btn {
    padding: 5px 12px;
    border-radius: 30px;
    font-size: 0.7rem;
    font-weight: 600;
    border: none;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: all 0.2s ease;
}

.file-action-btn.view {
    background: rgba(34,197,94,0.15);
    color: #22c55e;
}

.file-action-btn.view:hover {
    background: #22c55e;
    color: white;
}

.file-action-btn.download {
    background: rgba(34,197,94,0.15);
    color: #22c55e;
}

.file-action-btn.download:hover {
    background: #22c55e;
    color: white;
}

.file-action-btn.delete {
    background: rgba(239,68,68,0.15);
    color: #f87171;
}

.file-action-btn.delete:hover {
    background: #ef4444;
    color: white;
}

/* ================= INFO TES CONTAINER ================= */
.info-tes-container {
    background: linear-gradient(135deg, #14532d, #1b5e20);
    border-radius: 24px;
    padding: 35px 30px;
    color: white;
    margin-bottom: 25px;
    text-align: center;
    box-shadow: 0 10px 30px rgba(34,197,94,0.2);
    border: 1px solid rgba(34,197,94,0.3);
}

.info-tes-title {
    font-size: 1.5rem;
    font-weight: 800;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
}

.info-tes-date {
    background: rgba(255, 255, 255, 0.15);
    border-radius: 50px;
    padding: 12px 24px;
    display: inline-flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 15px;
    backdrop-filter: blur(10px);
}

.info-tes-date i {
    font-size: 1.3rem;
}

.info-tes-date span {
    font-size: 1.1rem;
    font-weight: 600;
}

.info-tes-desc {
    font-size: 0.9rem;
    opacity: 0.9;
    margin-top: 10px;
}

.info-tes-waiting {
    margin-top: 20px;
    padding: 12px 20px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 40px;
    display: inline-block;
}

.btn-tes-disabled {
    background: rgba(34,197,94,0.15);
    border: 1px solid rgba(34,197,94,0.3);
    color: #22c55e;
    font-weight: 700;
    cursor: not-allowed;
    opacity: 0.7;
    padding: 12px 30px;
    border-radius: 40px;
    font-size: 1rem;
    display: inline-flex;
    align-items: center;
    gap: 10px;
}

.info-box {
    background: rgba(34,197,94,0.08);
    border-radius: 20px;
    padding: 20px;
    margin-bottom: 20px;
    border-left: 5px solid #22c55e;
    border: 1px solid rgba(34,197,94,0.2);
}

.info-box h5 {
    color: #22c55e;
    font-weight: 700;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.info-box ul {
    margin: 0;
    padding-left: 20px;
    color: #cbd5e1;
}

.info-box li {
    margin-bottom: 8px;
}

/* ================= SECTION TITLE ================= */
.section-title {
    color: #22c55e;
    font-weight: 800;
    margin: 30px 0 15px 0;
    padding-bottom: 10px;
    border-bottom: 2px solid rgba(34,197,94,0.2);
    display: flex;
    align-items: center;
    gap: 10px;
}

.section-title i {
    font-size: 1.5rem;
}

.alert {
    border-radius: 16px;
    border: none;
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

/* ================= CARD ================= */
.card {
    background: rgba(34,197,94,0.05);
    border: 1px solid rgba(34,197,94,0.2);
    border-radius: 20px;
}

.card-header {
    background: rgba(34,197,94,0.1);
    border-bottom: 1px solid rgba(34,197,94,0.2);
    color: #22c55e;
}

/* ================= DOKUMEN PDF LIST - TEKS PUTIH ================= */
.list-group-item {
    background: rgba(34,197,94,0.05) !important;
    border-bottom: 1px solid rgba(34,197,94,0.2) !important;
    color: #f1f5f9 !important;
}

.list-group-item div:first-child {
    color: #f1f5f9 !important;
}

.list-group-item .file-actions {
    display: flex;
    gap: 8px;
}

.list-group-item .file-actions button,
.list-group-item .file-actions a {
    background: rgba(34,197,94,0.15);
    border: none;
    color: #22c55e;
    padding: 5px 12px;
    border-radius: 30px;
    font-size: 0.7rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s ease;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.list-group-item .file-actions button:hover,
.list-group-item .file-actions a:hover {
    background: #22c55e;
    color: white;
    transform: translateY(-2px);
}

.list-group-item i.bi-file-earmark-pdf {
    color: #f87171 !important;
}

/* ================= RESPONSIVE ================= */
@media (max-width: 768px) {
    .card-body {
        padding: 1.5rem;
    }
    .info-tes-title { font-size: 1.2rem; }
    .info-tes-date span { font-size: 0.9rem; }
}

/* ================= SCROLLBAR ================= */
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
::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(135deg, #10b981, #059669);
}
</style>
</head>
<body>

<!-- ================= POPUP KONFIRMASI SIMPAN ================= -->
<div class="popup-overlay" id="confirmPopup">
    <div class="popup-content">
        <div class="popup-header">
            <h4><i class="bi bi-shield-lock-fill"></i> PERHATIAN!</h4>
        </div>
        <div class="popup-body">
            <p>
                Setelah semua data lengkap, data akan <strong>terkunci permanen</strong> dan tidak dapat diubah lagi.
                <br><br>
                Apakah Anda yakin semua file sudah benar?
            </p>
        </div>
        <div class="popup-footer">
            <button type="button" class="popup-btn secondary" id="btnCancelSave">Cancel</button>
            <button type="button" class="popup-btn primary" id="btnConfirmSave">Ya, Simpan</button>
        </div>
    </div>
</div>

<!-- ================= SUCCESS POPUP ================= -->
<?php if ($showSuccessPopup): ?>
<div class="popup-overlay" style="display:flex;">
    <div class="popup-content">
        <div class="popup-header">
            <h4><i class="bi bi-check-circle-fill"></i> DATA LENGKAP!</h4>
        </div>
        <div class="popup-body">
            <p>🎉 Selamat! Semua dokumen sudah lengkap.</p>
            <p><strong>Silakan tunggu jadwal tes online.</strong></p>
        </div>
        <div class="popup-footer">
            <button class="popup-btn primary" onclick="this.closest('.popup-overlay').style.display='none'">
                <i class="bi bi-check me-2"></i> Mengerti
            </button>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- ================= WARNING NOTIFICATION ================= -->
<?php if ($showWarningPopup): ?>
<div class="notification warning" id="warningNotification">
    <i class="bi bi-exclamation-triangle-fill text-warning fs-4"></i>
    <div>
        <strong>Perhatian!</strong><br>
        <small>Masih ada dokumen yang belum lengkap.</small>
    </div>
</div>
<script>
setTimeout(() => {
    const notif = document.getElementById('warningNotification');
    if (notif) notif.style.display = 'none';
}, 5000);
</script>
<?php endif; ?>

<!-- ================= PDF VIEWER MODAL ================= -->
<div class="modal fade pdf-viewer-modal" id="pdfViewerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content" style="background: linear-gradient(135deg, #0f172a, #1a1e2f); border: 1px solid rgba(34,197,94,0.3);">
            <div class="modal-header" style="background: linear-gradient(135deg, #14532d, #1b5e20); border-bottom: 1px solid rgba(34,197,94,0.3);">
                <h5 class="modal-title" id="pdfModalTitle" style="color: white;">Preview PDF</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <iframe id="pdfViewer" class="pdf-container" frameborder="0" style="width:100%; height:80vh;"></iframe>
            </div>
        </div>
    </div>
</div>

<!-- ================= IMAGE VIEWER MODAL ================= -->
<div class="modal fade image-viewer-modal" id="imageViewerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="background: linear-gradient(135deg, #0f172a, #1a1e2f); border: 1px solid rgba(34,197,94,0.3);">
            <div class="modal-header" style="background: linear-gradient(135deg, #14532d, #1b5e20);">
                <h5 class="modal-title" style="color: white;">Preview Gambar</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="imageViewer" class="img-fluid" style="max-height: 70vh;">
            </div>
        </div>
    </div>
</div>

<div class="card-form">
<div class="card-header-custom">
<h3 class="fw-black mb-1"><?= $isLengkap ? 'DATA SUDAH LENGKAP' : 'LENGKAPI DATA' ?></h3>
<p class="mb-0"><?= $isLengkap ? 'Silakan tunggu jadwal tes online' : 'Upload semua dokumen persyaratan' ?></p>
</div>

<div class="card-body">

<!-- ================= BAGIAN DATA DOKUMEN (ATAS) ================= -->
<?php if($isLengkap): ?>
<div class="mb-5">
    <h4 class="section-title">
        <i class="bi bi-folder-check"></i> Status Data Dokumen
    </h4>
    
    <div class="alert alert-success">
        <div class="d-flex align-items-center">
            <i class="bi bi-check-circle-fill me-3" style="font-size: 2rem;"></i>
            <div>
                <h5 class="mb-1">✅ Semua Dokumen Sudah Lengkap!</h5>
                <p class="mb-0">Data Anda telah terkunci dan siap untuk mengikuti tes online.</p>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-header bg-light">
                    <h6 class="mb-0"><i class="bi bi-images me-2"></i> Foto Profil</h6>
                </div>
                <div class="card-body text-center">
                    <?php if(!empty($data['foto']) && file_exists("uploads/foto/" . $data['foto'])): ?>
                    <img src="uploads/foto/<?= htmlspecialchars($data['foto']) ?>?t=<?= time() ?>" 
                         class="img-fluid rounded mb-3" style="max-height: 200px;">
                    <div class="file-actions justify-content-center">
                        <button type="button" class="file-action-btn view" onclick="viewImage('uploads/foto/<?= htmlspecialchars($data['foto']) ?>')">
                            <i class="bi bi-eye"></i> Lihat Foto
                        </button>
                        <a href="uploads/foto/<?= htmlspecialchars($data['foto']) ?>" download class="file-action-btn download">
                            <i class="bi bi-download"></i> Download
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-header bg-light">
                    <h6 class="mb-0"><i class="bi bi-file-pdf me-2"></i> Dokumen PDF</h6>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <?php 
                        $pdfFiles = [
                            'ijazah_pdf' => ['Ijazah','ijazah'],
                            'kartu_keluarga' => ['Kartu Keluarga','kk'],
                            'akte_kelahiran' => ['Akte Kelahiran','akte'],
                            'kartu_pelajar_ktp' => ['KTP','ktp']
                        ];
                        foreach($pdfFiles as $key => $info):
                            [$label,$folder] = $info;
                            if(!empty($data[$key]) && file_exists("uploads/$folder/" . $data[$key])):
                        ?>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <i class="bi bi-file-earmark-pdf me-2"></i>
                                <?= $label ?>
                            </div>
                            <div class="file-actions">
                                <button type="button" class="btn btn-sm" 
                                        onclick="viewPDF('uploads/<?= $folder ?>/<?= htmlspecialchars($data[$key]) ?>','<?= $label ?>')">
                                    <i class="bi bi-eye"></i> Lihat
                                </button>
                                <a href="uploads/<?= $folder ?>/<?= htmlspecialchars($data[$key]) ?>" download 
                                   class="btn btn-sm">
                                    <i class="bi bi-download"></i>
                                </a>
                            </div>
                        </div>
                        <?php endif; endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ================= BAGIAN TES ONLINE (BAWAH) ================= -->
<div class="mt-5 pt-4 border-top" style="border-color: rgba(34,197,94,0.2) !important;">
    <h4 class="section-title">
        <i class="bi bi-pencil-square"></i> Tes Online
    </h4>
    
    <!-- ================= INFO TES ================= -->
    <div class="info-tes-container">
        <div class="info-tes-title">
            <i class="bi bi-calendar-check-fill"></i>
            JADWAL TES ONLINE
        </div>
        <div class="info-tes-date">
            <i class="bi bi-calendar-event"></i>
            <span><?= $tanggal_tes ?></span>
        </div>
        <div class="info-tes-date" style="background: rgba(255, 255, 255, 0.15);">
            <i class="bi bi-clock"></i>
            <span><?= $waktu_tes ?></span>
        </div>
        <div class="info-tes-desc">
            <i class="bi bi-info-circle"></i> Tes akan aktif secara otomatis pada tanggal dan jam yang telah ditentukan
        </div>
    </div>

    <!-- ================= INFO BOX ================= -->
    <div class="info-box">
        <h5><i class="bi bi-lightbulb-fill"></i> Tips Persiapan Tes</h5>
        <ul>
            <li>Pastikan koneksi internet stabil sebelum dan selama tes berlangsung</li>
            <li>Gunakan perangkat (laptop/HP) yang berfungsi dengan baik dan baterai mencukupi</li>
            <li>Login minimal 15 menit sebelum waktu tes dimulai</li>
            <li>Kerjakan soal secara mandiri tanpa bantuan pihak lain</li>
            <li>Pastikan berada di ruangan yang tenang dan bebas gangguan</li>
            <li>Jawaban yang sudah dikirim tidak dapat diubah kembali</li>
            <li>Jika terjadi kendala teknis, segera hubungi admin</li>
        </ul>
    </div>

    <!-- ================= TOMBOL TES DINONAKTIFKAN ================= -->
    <div class="text-center mt-4">
        <div class="btn-tes-disabled">
            <i class="bi bi-clock-fill me-2"></i>
             Silakan tunggu hingga jadwal tes dimulai
        </div>
        
        <div class="mt-3">
            <a href="dashboard_maba.php" class="btn btn-back" style="display: inline-flex; align-items: center; gap: 8px;">
                <i class="bi bi-house me-2"></i> Kembali ke Dashboard
            </a>
        </div>
    </div>
</div>

<?php else: ?>
<!-- ================= BAGIAN FORM UPLOAD (JIKA DATA BELUM LENGKAP) ================= -->
<div class="mb-4">
    <h4 class="section-title">
        <i class="bi bi-upload"></i> Upload Dokumen Persyaratan
    </h4>
    
    <div class="alert alert-warning">
        <div class="d-flex align-items-center">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <div>
                <strong>PERHATIAN: <?= count($dokumenKosong) ?> DOKUMEN MASIH KOSONG</strong><br>
                <small>Lengkapi semua dokumen di bawah sebelum dapat mengerjakan tes online.</small>
            </div>
        </div>
    </div>

    <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <strong>PERHATIAN PENTING!</strong>
        <small class="d-block mt-1">
            Setelah semua dokumen lengkap, <strong>data akan terkunci permanen</strong> dan tidak dapat diubah lagi. 
            Pastikan semua file sudah benar sebelum menyimpan.
        </small>
    </div>

    <!-- ================= INFO TES DI FORM UPLOAD ================= -->
    <div class="info-tes-container mb-4">
        <div class="info-tes-title" style="font-size: 1.2rem;">
            <i class="bi bi-calendar-check-fill"></i>
            Informasi Tes Online
        </div>
        <div class="info-tes-date">
            <i class="bi bi-calendar-event"></i>
            <span><?= $tanggal_tes ?></span>
        </div>
        <div class="info-tes-date" style="background: rgba(255, 255, 255, 0.15);">
            <i class="bi bi-clock"></i>
            <span><?= $waktu_tes ?></span>
        </div>
        <div class="info-tes-desc">
            <i class="bi bi-info-circle"></i> Setelah data lengkap, Anda dapat mengikuti tes sesuai jadwal
        </div>
    </div>

    <form method="POST" enctype="multipart/form-data" id="uploadForm">
    <input type="hidden" name="action" value="upload">

    <!-- FOTO -->
    <div class="upload-box">
        <label class="form-label">Foto Profil (JPG/PNG)</label>
        <input type="file" class="form-control" name="foto" accept="image/*" id="fotoInput" style="background: rgba(34,197,94,0.05); border-color: rgba(34,197,94,0.3); color: #f1f5f9;">
        <div class="mt-2 file-preview-area" id="fotoPreview">
            <?php if(!empty($data['foto']) && file_exists("uploads/foto/" . $data['foto'])): ?>
                <div class="preview-container">
                    <div class="preview-thumb" onclick="viewImage('uploads/foto/<?= htmlspecialchars($data['foto']) ?>')">
                        <img src="uploads/foto/<?= htmlspecialchars($data['foto']) ?>?t=<?= time() ?>">
                    </div>
                    <div class="file-info">
                        <span class="status-badge status-uploaded mb-2">
                            <i class="bi bi-check-circle me-1"></i> Sudah Upload
                        </span>
                        <small class="file-name"><?= htmlspecialchars($data['foto']) ?></small>
                        <?php $filePath = "uploads/foto/" . $data['foto']; if(file_exists($filePath)): ?>
                        <small class="file-size"><?= round(filesize($filePath) / 1024, 2) ?> KB</small>
                        <?php endif; ?>
                        <div class="file-actions">
                            <button type="button" class="file-action-btn view" onclick="viewImage('uploads/foto/<?= htmlspecialchars($data['foto']) ?>')">
                                <i class="bi bi-eye"></i> Preview
                            </button>
                            <a href="uploads/foto/<?= htmlspecialchars($data['foto']) ?>" download class="file-action-btn download">
                                <i class="bi bi-download"></i> Download
                            </a>
                            <form method="POST" class="d-inline" style="display:inline;">
                                <input type="hidden" name="action" value="delete_file">
                                <input type="hidden" name="field" value="foto">
                                <button type="submit" class="file-action-btn delete" onclick="return confirm('Hapus foto ini?')">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <span class="status-badge status-empty">
                    <i class="bi bi-x-circle me-1"></i> Belum upload
                </span>
            <?php endif; ?>
        </div>
    </div>

    <!-- IJAZAH -->
    <div class="upload-box">
        <label class="form-label">Ijazah (PDF)</label>
        <input type="file" class="form-control" name="ijazah_pdf" accept="application/pdf" id="ijazahInput" style="background: rgba(34,197,94,0.05); border-color: rgba(34,197,94,0.3); color: #f1f5f9;">
        <div class="mt-2 file-preview-area" id="ijazahPreview">
            <?php if(!empty($data['ijazah_pdf']) && file_exists("uploads/ijazah/" . $data['ijazah_pdf'])): ?>
                <div class="preview-container">
                    <div class="preview-thumb" onclick="viewPDF('uploads/ijazah/<?= htmlspecialchars($data['ijazah_pdf']) ?>','Ijazah')">
                        <i class="bi bi-file-earmark-pdf" style="font-size: 2rem; color: #f87171;"></i>
                    </div>
                    <div class="file-info">
                        <span class="status-badge status-uploaded mb-2">
                            <i class="bi bi-check-circle me-1"></i> Sudah Upload
                        </span>
                        <small class="file-name"><?= htmlspecialchars($data['ijazah_pdf']) ?></small>
                        <?php $filePath = "uploads/ijazah/" . $data['ijazah_pdf']; if(file_exists($filePath)): ?>
                        <small class="file-size"><?= round(filesize($filePath) / 1024, 2) ?> KB</small>
                        <?php endif; ?>
                        <div class="file-actions">
                            <button type="button" class="file-action-btn view" onclick="viewPDF('uploads/ijazah/<?= htmlspecialchars($data['ijazah_pdf']) ?>','Ijazah')">
                                <i class="bi bi-eye"></i> Preview
                            </button>
                            <a href="uploads/ijazah/<?= htmlspecialchars($data['ijazah_pdf']) ?>" download class="file-action-btn download">
                                <i class="bi bi-download"></i> Download
                            </a>
                            <form method="POST" class="d-inline" style="display:inline;">
                                <input type="hidden" name="action" value="delete_file">
                                <input type="hidden" name="field" value="ijazah_pdf">
                                <button type="submit" class="file-action-btn delete" onclick="return confirm('Hapus ijazah ini?')">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <span class="status-badge status-empty">
                    <i class="bi bi-x-circle me-1"></i> Belum upload
                </span>
            <?php endif; ?>
        </div>
    </div>

    <!-- KARTU KELUARGA -->
    <div class="upload-box">
        <label class="form-label">Kartu Keluarga (PDF)</label>
        <input type="file" class="form-control" name="kartu_keluarga" accept="application/pdf" id="kkInput" style="background: rgba(34,197,94,0.05); border-color: rgba(34,197,94,0.3); color: #f1f5f9;">
        <div class="mt-2 file-preview-area" id="kkPreview">
            <?php if(!empty($data['kartu_keluarga']) && file_exists("uploads/kk/" . $data['kartu_keluarga'])): ?>
                <div class="preview-container">
                    <div class="preview-thumb" onclick="viewPDF('uploads/kk/<?= htmlspecialchars($data['kartu_keluarga']) ?>','Kartu Keluarga')">
                        <i class="bi bi-file-earmark-pdf" style="font-size: 2rem; color: #f87171;"></i>
                    </div>
                    <div class="file-info">
                        <span class="status-badge status-uploaded mb-2">
                            <i class="bi bi-check-circle me-1"></i> Sudah Upload
                        </span>
                        <small class="file-name"><?= htmlspecialchars($data['kartu_keluarga']) ?></small>
                        <?php $filePath = "uploads/kk/" . $data['kartu_keluarga']; if(file_exists($filePath)): ?>
                        <small class="file-size"><?= round(filesize($filePath) / 1024, 2) ?> KB</small>
                        <?php endif; ?>
                        <div class="file-actions">
                            <button type="button" class="file-action-btn view" onclick="viewPDF('uploads/kk/<?= htmlspecialchars($data['kartu_keluarga']) ?>','Kartu Keluarga')">
                                <i class="bi bi-eye"></i> Preview
                            </button>
                            <a href="uploads/kk/<?= htmlspecialchars($data['kartu_keluarga']) ?>" download class="file-action-btn download">
                                <i class="bi bi-download"></i> Download
                            </a>
                            <form method="POST" class="d-inline" style="display:inline;">
                                <input type="hidden" name="action" value="delete_file">
                                <input type="hidden" name="field" value="kartu_keluarga">
                                <button type="submit" class="file-action-btn delete" onclick="return confirm('Hapus KK ini?')">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <span class="status-badge status-empty">
                    <i class="bi bi-x-circle me-1"></i> Belum upload
                </span>
            <?php endif; ?>
        </div>
    </div>

    <!-- AKTE -->
    <div class="upload-box">
        <label class="form-label">Akte Kelahiran (PDF)</label>
        <input type="file" class="form-control" name="akte_kelahiran" accept="application/pdf" id="akteInput" style="background: rgba(34,197,94,0.05); border-color: rgba(34,197,94,0.3); color: #f1f5f9;">
        <div class="mt-2 file-preview-area" id="aktePreview">
            <?php if(!empty($data['akte_kelahiran']) && file_exists("uploads/akte/" . $data['akte_kelahiran'])): ?>
                <div class="preview-container">
                    <div class="preview-thumb" onclick="viewPDF('uploads/akte/<?= htmlspecialchars($data['akte_kelahiran']) ?>','Akte Kelahiran')">
                        <i class="bi bi-file-earmark-pdf" style="font-size: 2rem; color: #f87171;"></i>
                    </div>
                    <div class="file-info">
                        <span class="status-badge status-uploaded mb-2">
                            <i class="bi bi-check-circle me-1"></i> Sudah Upload
                        </span>
                        <small class="file-name"><?= htmlspecialchars($data['akte_kelahiran']) ?></small>
                        <?php $filePath = "uploads/akte/" . $data['akte_kelahiran']; if(file_exists($filePath)): ?>
                        <small class="file-size"><?= round(filesize($filePath) / 1024, 2) ?> KB</small>
                        <?php endif; ?>
                        <div class="file-actions">
                            <button type="button" class="file-action-btn view" onclick="viewPDF('uploads/akte/<?= htmlspecialchars($data['akte_kelahiran']) ?>','Akte Kelahiran')">
                                <i class="bi bi-eye"></i> Preview
                            </button>
                            <a href="uploads/akte/<?= htmlspecialchars($data['akte_kelahiran']) ?>" download class="file-action-btn download">
                                <i class="bi bi-download"></i> Download
                            </a>
                            <form method="POST" class="d-inline" style="display:inline;">
                                <input type="hidden" name="action" value="delete_file">
                                <input type="hidden" name="field" value="akte_kelahiran">
                                <button type="submit" class="file-action-btn delete" onclick="return confirm('Hapus akte ini?')">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <span class="status-badge status-empty">
                    <i class="bi bi-x-circle me-1"></i> Belum upload
                </span>
            <?php endif; ?>
        </div>
    </div>

    <!-- KTP -->
    <div class="upload-box">
        <label class="form-label">Kartu Pelajar / KTP (PDF)</label>
        <input type="file" class="form-control" name="kartu_pelajar_ktp" accept="application/pdf" id="ktpInput" style="background: rgba(34,197,94,0.05); border-color: rgba(34,197,94,0.3); color: #f1f5f9;">
        <div class="mt-2 file-preview-area" id="ktpPreview">
            <?php if(!empty($data['kartu_pelajar_ktp']) && file_exists("uploads/ktp/" . $data['kartu_pelajar_ktp'])): ?>
                <div class="preview-container">
                    <div class="preview-thumb" onclick="viewPDF('uploads/ktp/<?= htmlspecialchars($data['kartu_pelajar_ktp']) ?>','KTP')">
                        <i class="bi bi-file-earmark-pdf" style="font-size: 2rem; color: #f87171;"></i>
                    </div>
                    <div class="file-info">
                        <span class="status-badge status-uploaded mb-2">
                            <i class="bi bi-check-circle me-1"></i> Sudah Upload
                        </span>
                        <small class="file-name"><?= htmlspecialchars($data['kartu_pelajar_ktp']) ?></small>
                        <?php $filePath = "uploads/ktp/" . $data['kartu_pelajar_ktp']; if(file_exists($filePath)): ?>
                        <small class="file-size"><?= round(filesize($filePath) / 1024, 2) ?> KB</small>
                        <?php endif; ?>
                        <div class="file-actions">
                            <button type="button" class="file-action-btn view" onclick="viewPDF('uploads/ktp/<?= htmlspecialchars($data['kartu_pelajar_ktp']) ?>','KTP')">
                                <i class="bi bi-eye"></i> Preview
                            </button>
                            <a href="uploads/ktp/<?= htmlspecialchars($data['kartu_pelajar_ktp']) ?>" download class="file-action-btn download">
                                <i class="bi bi-download"></i> Download
                            </a>
                            <form method="POST" class="d-inline" style="display:inline;">
                                <input type="hidden" name="action" value="delete_file">
                                <input type="hidden" name="field" value="kartu_pelajar_ktp">
                                <button type="submit" class="file-action-btn delete" onclick="return confirm('Hapus file ini?')">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <span class="status-badge status-empty">
                    <i class="bi bi-x-circle me-1"></i> Belum upload
                </span>
            <?php endif; ?>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-6">
            <a href="dashboard_maba.php" class="btn btn-back w-100">
                <i class="bi bi-arrow-left me-2"></i> Kembali
            </a>
        </div>
        <div class="col-6">
            <button type="button" id="btnSubmitForm" class="btn btn-main w-100">
                <i class="bi bi-save me-2"></i> Simpan Data
            </button>
        </div>
    </div>

    </form>
</div>
<?php endif; ?>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// ================= VIEW PDF =================
function viewPDF(fileUrl, title) {
    const modal = new bootstrap.Modal(document.getElementById('pdfViewerModal'));
    const titleEl = document.getElementById('pdfModalTitle');
    const viewer = document.getElementById('pdfViewer');
    
    if (titleEl) titleEl.textContent = 'Preview: ' + title;
    if (viewer) viewer.src = fileUrl + '#toolbar=1&view=FitH';
    
    modal.show();
}

// ================= VIEW IMAGE =================
function viewImage(imageUrl) {
    const modal = new bootstrap.Modal(document.getElementById('imageViewerModal'));
    const viewer = document.getElementById('imageViewer');
    if (viewer) viewer.src = imageUrl;
    modal.show();
}

// ================= VIEW IMAGE FROM FILE =================
function viewImageFromFile(dataUrl) {
    const modal = new bootstrap.Modal(document.getElementById('imageViewerModal'));
    const viewer = document.getElementById('imageViewer');
    if (viewer) viewer.src = dataUrl;
    modal.show();
}

// ================= REALTIME PREVIEW FOTO =================
document.addEventListener('DOMContentLoaded', function() {
    const fotoInput = document.getElementById('fotoInput');
    if (fotoInput) {
        fotoInput.addEventListener('change', function() {
            const preview = document.getElementById('fotoPreview');
            if (this.files && this.files[0]) {
                const file = this.files[0];
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.innerHTML = `
                        <div class="preview-container">
                            <div class="preview-thumb" onclick="viewImageFromFile('${e.target.result}')">
                                <img src="${e.target.result}">
                            </div>
                            <div class="file-info">
                                <span class="status-badge status-new mb-2">
                                    <i class="bi bi-arrow-up-circle me-1"></i> File Baru Dipilih
                                </span>
                                <small class="file-name">${file.name}</small>
                                <small class="file-size">${(file.size / 1024).toFixed(2)} KB</small>
                                <div class="file-actions">
                                    <button type="button" class="file-action-btn view" onclick="viewImageFromFile('${e.target.result}')">
                                        <i class="bi bi-eye"></i> Preview
                                    </button>
                                </div>
                            </div>
                        </div>
                    `;
                }
                reader.readAsDataURL(file);
            }
        });
    }
    
    // ================= REALTIME PREVIEW PDF =================
    const pdfInputs = ['ijazahInput', 'kkInput', 'akteInput', 'ktpInput'];
    pdfInputs.forEach(function(inputId) {
        const input = document.getElementById(inputId);
        if (input) {
            input.addEventListener('change', function() {
                const previewId = inputId.replace('Input', 'Preview');
                const preview = document.getElementById(previewId);
                
                if (this.files && this.files[0]) {
                    const file = this.files[0];
                    const fileName = file.name;
                    const fileSize = (file.size / 1024).toFixed(2);
                    const fileUrl = URL.createObjectURL(file);
                    
                    let label = '';
                    if (inputId === 'ijazahInput') label = 'Ijazah';
                    else if (inputId === 'kkInput') label = 'Kartu Keluarga';
                    else if (inputId === 'akteInput') label = 'Akte Kelahiran';
                    else if (inputId === 'ktpInput') label = 'KTP';
                    
                    preview.innerHTML = `
                        <div class="preview-container">
                            <div class="preview-thumb" onclick="viewPDF('${fileUrl}', '${label}')">
                                <i class="bi bi-file-earmark-pdf" style="font-size: 2rem; color: #f87171;"></i>
                            </div>
                            <div class="file-info">
                                <span class="status-badge status-new mb-2">
                                    <i class="bi bi-arrow-up-circle me-1"></i> File Baru Dipilih
                                </span>
                                <small class="file-name">${fileName}</small>
                                <small class="file-size">${fileSize} KB</small>
                                <div class="file-actions">
                                    <button type="button" class="file-action-btn view" onclick="viewPDF('${fileUrl}', '${label}')">
                                        <i class="bi bi-eye"></i> Preview
                                    </button>
                                </div>
                            </div>
                        </div>
                    `;
                }
            });
        }
    });
});

// ================= SUBMIT FORM DENGAN KONFIRMASI POPUP =================
document.addEventListener('DOMContentLoaded', function() {
    const btnSubmit = document.getElementById('btnSubmitForm');
    const confirmPopup = document.getElementById('confirmPopup');
    const btnCancel = document.getElementById('btnCancelSave');
    const btnConfirm = document.getElementById('btnConfirmSave');
    const uploadForm = document.getElementById('uploadForm');

    if (btnSubmit && confirmPopup && btnCancel && btnConfirm && uploadForm) {
        btnSubmit.addEventListener('click', function(e) {
            e.preventDefault();
            confirmPopup.style.display = 'flex';
        });

        btnCancel.addEventListener('click', function() {
            confirmPopup.style.display = 'none';
        });

        btnConfirm.addEventListener('click', function() {
            btnSubmit.disabled = true;
            btnSubmit.innerHTML = '<i class="bi bi-hourglass-split me-2"></i> Menyimpan...';
            uploadForm.submit();
        });

        confirmPopup.addEventListener('click', function(e) {
            if (e.target === confirmPopup) confirmPopup.style.display = 'none';
        });
    }
});
</script>
</body>
</html>