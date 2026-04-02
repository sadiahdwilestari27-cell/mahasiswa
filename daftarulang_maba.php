<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['id_maba'])) {
    header("Location: login_maba.php");
    exit();
}

$id_maba = mysqli_real_escape_string($koneksi, $_SESSION['id_maba']);

$query = mysqli_query($koneksi, "SELECT * FROM calon_maba WHERE id_maba='$id_maba'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "Data tidak ditemukan.";
    exit();
}

$status_pembayaran = $data['status_daftar_ulang'] ?? null;
$bukti_transfer = $data['bukti_transfer'] ?? null;

function generateNIM($koneksi) {
    $tahun = date('Y');
    $acak = str_pad(mt_rand(1, 999999), 6, '0', STR_PAD_LEFT);
    $nim = $tahun . $acak;
    $cek = mysqli_query($koneksi, "SELECT nim FROM calon_maba WHERE nim = '$nim'");
    if (mysqli_num_rows($cek) > 0) return generateNIM($koneksi);
    return $nim;
}

$nim = $data['nim'] ?? '';
if (empty($nim) && $status_pembayaran == 'diterima') {
    $nim = generateNIM($koneksi);
    mysqli_query($koneksi, "UPDATE calon_maba SET nim = '$nim' WHERE id_maba = '$id_maba'");
    $query = mysqli_query($koneksi, "SELECT * FROM calon_maba WHERE id_maba='$id_maba'");
    $data = mysqli_fetch_assoc($query);
    $nim = $data['nim'] ?? $nim;
    $status_pembayaran = $data['status_daftar_ulang'] ?? null;
    $bukti_transfer = $data['bukti_transfer'] ?? null;
}

$nama = $data['nama'] ?? '-';
$nik = $data['nik'] ?? '-';
$tempat_lahir = $data['tempat_lahir'] ?? '-';
$tanggal_lahir = !empty($data['tanggal_lahir']) ? date('d/m/Y', strtotime($data['tanggal_lahir'])) : '-';
$alamat = $data['alamat'] ?? '-';
$asal_sekolah = $data['asal_sekolah'] ?? '-';
$jurusan = $data['jurusan'] ?? '-';
$email = $data['email'] ?? '-';

function getFakultas($jurusan) {
    $fakultas = [
        'Teknik Informatika' => 'FTIK',
        'Sistem Informasi' => 'FTIK',
        'Teknik Elektro' => 'FTIK',
        'Teknik Mesin' => 'FTIK',
        'Manajemen' => 'FEB',
        'Akuntansi' => 'FEB',
        'Hukum' => 'FH',
        'Psikologi' => 'FPP',
        'Pendidikan Guru' => 'FPP',
    ];
    return $fakultas[$jurusan] ?? 'Fakultas Lainnya';
}

$fakultas = getFakultas($jurusan);
$tahun_masuk = date('Y');
$tahun_lulus = $tahun_masuk + 4;

$foto = $data['foto'] ?? '';
$foto_exists = !empty($foto) && file_exists("uploads/foto/" . $foto);
$ijazah_exists = !empty($data['ijazah_pdf']) && file_exists("uploads/ijazah/" . $data['ijazah_pdf']);
$kk_exists = !empty($data['kartu_keluarga']) && file_exists("uploads/kk/" . $data['kartu_keluarga']);
$akte_exists = !empty($data['akte_kelahiran']) && file_exists("uploads/akte/" . $data['akte_kelahiran']);
$ktp_exists = !empty($data['kartu_pelajar_ktp']) && file_exists("uploads/ktp/" . $data['kartu_pelajar_ktp']);

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'upload_bukti') {
    if (isset($_FILES['bukti_transfer']) && $_FILES['bukti_transfer']['error'] == 0) {
        $file = $_FILES['bukti_transfer'];
        $allowed = ['jpg', 'jpeg', 'png', 'pdf'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            if ($file['size'] <= 2 * 1024 * 1024) {
                $upload_dir = "uploads/bukti_transfer/";
                if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
                
                if (!empty($bukti_transfer) && file_exists($upload_dir . $bukti_transfer)) {
                    unlink($upload_dir . $bukti_transfer);
                }
                
                $new_filename = uniqid() . "_" . $id_maba . "." . $ext;
                if (move_uploaded_file($file['tmp_name'], $upload_dir . $new_filename)) {
                    $update = mysqli_query($koneksi, "UPDATE calon_maba SET bukti_transfer='$new_filename', status_daftar_ulang='menunggu', alasan_tolak=NULL WHERE id_maba='$id_maba'");
                    if ($update) {
                        $message = "Bukti transfer berhasil diupload! Menunggu verifikasi admin.";
                        $message_type = "success";
                        $query = mysqli_query($koneksi, "SELECT * FROM calon_maba WHERE id_maba='$id_maba'");
                        $data = mysqli_fetch_assoc($query);
                        $status_pembayaran = $data['status_daftar_ulang'];
                        $bukti_transfer = $data['bukti_transfer'];
                    } else {
                        $message = "Gagal menyimpan ke database: " . mysqli_error($koneksi);
                        $message_type = "error";
                    }
                } else {
                    $message = "Gagal upload file.";
                    $message_type = "error";
                }
            } else {
                $message = "File terlalu besar. Maksimal 2MB.";
                $message_type = "error";
            }
        } else {
            $message = "Format file tidak didukung. Gunakan JPG, PNG, atau PDF.";
            $message_type = "error";
        }
    } else {
        $message = "Silakan pilih file bukti transfer terlebih dahulu.";
        $message_type = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Ulang - Universitas Mitra Pendidikan Nusantara</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0a0c15 0%, #0f172a 50%, #1a1e2f 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        .container { max-width: 1000px; margin: 0 auto; }
        .card-custom {
            background: rgba(255,255,255,0.98);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            border: 1px solid #22c55e;
        }
        .header-custom {
            background: linear-gradient(135deg, #0f172a, #1a1e2f);
            padding: 25px;
            text-align: center;
            border-bottom: 3px solid #22c55e;
        }
        .header-custom h2 { color: #22c55e; font-weight: 700; margin: 0; }
        .header-custom p { color: #94a3b8; margin: 5px 0 0; }
        .body-custom { padding: 30px; }
        .section-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #0f172a;
            border-left: 4px solid #22c55e;
            padding-left: 12px;
            margin-bottom: 20px;
        }
        .data-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }
        .data-item {
            background: #f8fafc;
            padding: 12px 15px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }
        .data-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            color: #64748b;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }
        .data-value { font-size: 0.9rem; font-weight: 600; color: #0f172a; }
        .profile-section {
            display: flex;
            gap: 25px;
            background: #f1f5f9;
            padding: 20px;
            border-radius: 16px;
            margin-bottom: 30px;
        }
        .foto-box {
            width: 110px;
            height: 130px;
            background: #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
            border: 3px solid #22c55e;
        }
        .foto-box img { width: 100%; height: 100%; object-fit: cover; }
        .nim-box { flex: 1; display: flex; flex-direction: column; justify-content: center; }
        .nim-label { font-size: 0.7rem; color: #64748b; letter-spacing: 1px; }
        .nim-number { font-size: 1.6rem; font-weight: 800; color: #22c55e; font-family: monospace; letter-spacing: 1px; }
        .status-badge {
            display: inline-block;
            padding: 4px 15px;
            background: #22c55e;
            color: white;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
            margin-top: 8px;
            width: fit-content;
        }
        .dokumen-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
            margin-bottom: 30px;
        }
        .dokumen-item {
            background: #f8fafc;
            padding: 12px 15px;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid #e2e8f0;
        }
        .dokumen-name i { color: #22c55e; margin-right: 8px; }
        .status-icon { font-size: 1.2rem; }
        .status-success { color: #22c55e; }
        .status-pending { color: #f59e0b; }
        .upload-section {
            background: linear-gradient(135deg, #f8fafc, #f1f5f9);
            border-radius: 20px;
            padding: 25px;
            border: 2px dashed #22c55e;
            margin-bottom: 25px;
        }
        .upload-title { font-size: 1rem; font-weight: 600; color: #0f172a; margin-bottom: 15px; }
        .upload-title i { color: #22c55e; margin-right: 8px; }
        .rekening-info {
            background: #e8f5e9;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
        }
        .rekening-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid #c8e6c9;
        }
        .rekening-row:last-child { border-bottom: none; }
        .bank-name { font-weight: 600; color: #0f172a; }
        .bank-number { font-family: monospace; font-size: 1rem; font-weight: 600; color: #22c55e; }
        .nominal { font-weight: 700; color: #22c55e; font-size: 1.1rem; }
        .file-input-wrapper { position: relative; margin: 15px 0; }
        .file-input {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }
        .file-label {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: #22c55e;
            color: white;
            padding: 12px;
            border-radius: 40px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }
        .file-label:hover { background: #16a34a; transform: translateY(-2px); }
        .filename {
            font-size: 0.8rem;
            color: #22c55e;
            margin-top: 10px;
            padding: 8px;
            background: #e8f5e9;
            border-radius: 8px;
            display: none;
        }
        .filename.show { display: block; }
        .btn-submit {
            width: 100%;
            background: linear-gradient(135deg, #22c55e, #10b981);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 40px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(34,197,94,0.3); }
        .btn-ktm {
            background: linear-gradient(135deg, #22c55e, #10b981);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 40px;
            font-weight: 600;
            transition: 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-ktm:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(34,197,94,0.3); color: white; }
        .status-card {
            background: #f8fafc;
            border-radius: 16px;
            padding: 30px;
            text-align: center;
            margin-bottom: 25px;
        }
        .status-card .icon { font-size: 3rem; margin-bottom: 15px; }
        .status-card h4 { font-weight: 700; margin-bottom: 10px; }
        .status-card p { color: #64748b; margin: 0; }
        .status-waiting .icon { color: #f59e0b; }
        .status-waiting h4 { color: #f59e0b; }
        .status-success .icon { color: #22c55e; }
        .status-success h4 { color: #22c55e; }
        .footer-custom {
            background: #f1f5f9;
            padding: 12px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #e2e8f0;
        }
        .btn-back {
            background: rgba(34,197,94,0.1);
            color: #22c55e;
            border: 1px solid #22c55e;
            padding: 6px 18px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 0.8rem;
        }
        .btn-back:hover { background: #22c55e; color: white; }
        .alert-custom {
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .alert-success { background: #e8f5e9; color: #2e7d32; border-left: 4px solid #22c55e; }
        .alert-error { background: #ffebee; color: #c62828; border-left: 4px solid #ef4444; }
        
        /* KTM Ukuran KTP (85.6mm x 53.98mm) */
        .ktm-card {
            width: 340px;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            border: 1px solid #e2e8f0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .ktm-header {
            background: #0f172a;
            padding: 10px 12px;
            text-align: center;
            border-bottom: 2px solid #22c55e;
        }
        
        .ktm-header h4 {
            color: #22c55e;
            font-size: 11px;
            font-weight: 700;
            margin: 0;
            letter-spacing: 1px;
        }
        
        .ktm-header p {
            color: #94a3b8;
            font-size: 7px;
            margin: 2px 0 0;
        }
        
        .ktm-body {
            padding: 10px 12px;
            display: flex;
            gap: 10px;
            background: white;
        }
        
        .ktm-photo {
            flex-shrink: 0;
        }
        
        .photo-frame {
            width: 70px;
            height: 90px;
            background: #f1f5f9;
            border-radius: 6px;
            overflow: hidden;
            border: 2px solid #22c55e;
        }
        
        .photo-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .ktm-info {
            flex: 1;
        }
        
        .info-row {
            margin-bottom: 5px;
        }
        
        .info-label {
            font-size: 6px;
            text-transform: uppercase;
            color: #64748b;
            letter-spacing: 0.3px;
            font-weight: 600;
        }
        
        .info-value {
            font-size: 9px;
            font-weight: 600;
            color: #0f172a;
            line-height: 1.25;
        }
        
        .info-value.nim {
            font-family: 'Courier New', monospace;
            font-size: 10px;
            color: #22c55e;
            font-weight: 800;
            letter-spacing: 0.5px;
        }
        
        .info-value.nama {
            font-size: 10px;
            font-weight: 700;
            color: #0f172a;
        }
        
        .ktm-footer {
            background: #f8fafc;
            padding: 6px 12px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .footer-left {
            font-size: 5px;
            color: #475569;
            line-height: 1.3;
        }
        
        .footer-left i {
            font-size: 5px;
            color: #22c55e;
            margin-right: 2px;
        }
        
        .footer-center {
            text-align: center;
        }
        
        .signature-line {
            width: 50px;
            height: 1px;
            background: #22c55e;
            margin: 2px auto;
        }
        
        .signature-name {
            font-size: 6px;
            font-weight: 600;
            color: #0f172a;
        }
        
        .signature-title {
            font-size: 5px;
            color: #64748b;
        }
        
        .footer-right {
            text-align: right;
        }
        
        .validity-year {
            font-size: 9px;
            font-weight: 700;
            color: #22c55e;
        }
        
        .validity-label {
            font-size: 5px;
            color: #64748b;
        }
        
        @media print {
            body { background: white; padding: 0; }
            .upload-section, .footer-custom .btn-back, .btn-ktm, .btn-back, .modal-backdrop, .btn-submit, .file-input-wrapper, .modal .text-center button { display: none !important; }
            .card-custom { border: 2px solid #22c55e; box-shadow: none; }
            .ktm-card { box-shadow: none; break-inside: avoid; margin: 0 auto; }
        }
        
        @media (max-width: 768px) {
            .data-grid { grid-template-columns: repeat(2, 1fr); }
            .dokumen-grid { grid-template-columns: 1fr; }
            .profile-section { flex-direction: column; align-items: center; text-align: center; }
            .status-badge { margin: 8px auto 0; }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="card-custom">
        <div class="header-custom">
            <h2><i class="bi bi-journal-check"></i> DAFTAR ULANG</h2>
            <p>Universitas Mitra Pendidikan Nusantara</p>
        </div>
        
        <div class="body-custom">
            <?php if ($message): ?>
                <div class="alert-custom alert-<?php echo $message_type; ?>">
                    <i class="bi <?php echo $message_type == 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill'; ?>"></i>
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            
            <div class="profile-section">
                <div class="foto-box">
                    <?php if ($foto_exists): ?>
                        <img src="uploads/foto/<?php echo $foto; ?>?t=<?php echo time(); ?>" alt="Foto" id="profile-photo">
                    <?php else: ?>
                        <div style="width:100%; height:100%; background: #0f172a; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-person-fill" style="font-size: 3rem; color: #22c55e;"></i>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="nim-box">
                    <div class="nim-label">NOMOR INDUK MAHASISWA (NIM)</div>
                    <div class="nim-number" id="nim-number"><?php echo $nim ?: 'Belum tersedia'; ?></div>
                    <div class="status-badge">
                        <i class="bi <?php echo $status_pembayaran == 'diterima' ? 'bi-check-circle' : 'bi-clock'; ?>"></i>
                        <?php 
                        if ($status_pembayaran == 'diterima') echo 'AKTIF';
                        elseif ($status_pembayaran == 'menunggu') echo 'MENUNGGU VERIFIKASI';
                        elseif ($status_pembayaran == 'ditolak') echo 'DITOLAK';
                        else echo 'BELUM BAYAR';
                        ?>
                    </div>
                </div>
            </div>
            
            <div class="section-title"><i class="bi bi-person-badge"></i> Data Diri</div>
            <div class="data-grid">
                <div class="data-item"><div class="data-label">Nama Lengkap</div><div class="data-value" id="full-name"><?php echo htmlspecialchars($nama); ?></div></div>
                <div class="data-item"><div class="data-label">NIK</div><div class="data-value"><?php echo htmlspecialchars($nik); ?></div></div>
                <div class="data-item"><div class="data-label">Tempat, Tgl Lahir</div><div class="data-value" id="birth-place"><?php echo htmlspecialchars($tempat_lahir) . ', ' . $tanggal_lahir; ?></div></div>
                <div class="data-item"><div class="data-label">Alamat</div><div class="data-value" id="address"><?php echo htmlspecialchars($alamat); ?></div></div>
                <div class="data-item"><div class="data-label">Asal Sekolah</div><div class="data-value"><?php echo htmlspecialchars($asal_sekolah); ?></div></div>
                <div class="data-item"><div class="data-label">Jurusan</div><div class="data-value" id="major"><?php echo htmlspecialchars($jurusan); ?></div></div>
                <div class="data-item"><div class="data-label">Fakultas</div><div class="data-value" id="faculty"><?php echo $fakultas; ?></div></div>
                <div class="data-item"><div class="data-label">Email</div><div class="data-value"><?php echo htmlspecialchars($email); ?></div></div>
            </div>
            
            <div class="section-title"><i class="bi bi-files"></i> Kelengkapan Dokumen</div>
            <div class="dokumen-grid">
                <div class="dokumen-item"><span class="dokumen-name"><i class="bi bi-file-pdf"></i> Ijazah</span><span class="status-icon <?php echo $ijazah_exists ? 'status-success' : 'status-pending'; ?>"><i class="bi <?php echo $ijazah_exists ? 'bi-check-circle-fill' : 'bi-clock'; ?>"></i></span></div>
                <div class="dokumen-item"><span class="dokumen-name"><i class="bi bi-file-pdf"></i> Kartu Keluarga</span><span class="status-icon <?php echo $kk_exists ? 'status-success' : 'status-pending'; ?>"><i class="bi <?php echo $kk_exists ? 'bi-check-circle-fill' : 'bi-clock'; ?>"></i></span></div>
                <div class="dokumen-item"><span class="dokumen-name"><i class="bi bi-file-pdf"></i> Akte Kelahiran</span><span class="status-icon <?php echo $akte_exists ? 'status-success' : 'status-pending'; ?>"><i class="bi <?php echo $akte_exists ? 'bi-check-circle-fill' : 'bi-clock'; ?>"></i></span></div>
                <div class="dokumen-item"><span class="dokumen-name"><i class="bi bi-file-pdf"></i> KTP / Kartu Pelajar</span><span class="status-icon <?php echo $ktp_exists ? 'status-success' : 'status-pending'; ?>"><i class="bi <?php echo $ktp_exists ? 'bi-check-circle-fill' : 'bi-clock'; ?>"></i></span></div>
            </div>
            
            <?php if ($status_pembayaran == 'diterima'): ?>
                <div class="status-card status-success">
                    <div class="icon"><i class="bi bi-check-circle-fill"></i></div>
                    <h4>Pembayaran Diterima</h4>
                    <p>Selamat! Anda telah resmi menjadi mahasiswa Universitas Mitra Pendidikan Nusantara.</p>
                    <button class="btn-ktm" onclick="showKTM()" style="margin-top: 15px;">
                        <i class="bi bi-wallet2"></i> Lihat & Cetak KTM
                    </button>
                </div>
                
            <?php elseif ($status_pembayaran == 'ditolak'): ?>
                <div class="status-card" style="background: #ffebee; border: 1px solid #ef4444;">
                    <div class="icon" style="color: #ef4444;"><i class="bi bi-x-circle-fill"></i></div>
                    <h4 style="color: #ef4444;">PEMBAYARAN DITOLAK</h4>
                    <p>Mohon maaf, bukti transfer Anda ditolak oleh admin dengan alasan:</p>
                    <div style="background: white; padding: 15px; border-radius: 12px; margin: 15px 0; border-left: 4px solid #ef4444; text-align: left;">
                        <i class="bi bi-chat-dots text-danger"></i> <strong>Alasan Penolakan:</strong><br>
                        <?php echo htmlspecialchars($data['alasan_tolak'] ?? 'Tidak ada alasan yang diberikan'); ?>
                    </div>
                    <p>Silakan upload ulang bukti transfer yang benar.</p>
                    <button class="btn btn-danger" onclick="scrollToUpload()" style="margin-top: 10px;">
                        <i class="bi bi-arrow-up"></i> Upload Ulang Bukti
                    </button>
                </div>
                
            <?php elseif ($status_pembayaran == 'menunggu'): ?>
                <div class="status-card status-waiting">
                    <div class="icon"><i class="bi bi-clock-history"></i></div>
                    <h4>Menunggu Verifikasi</h4>
                    <p>Bukti transfer Anda sedang diverifikasi admin.<br>Proses maksimal 1x24 jam.</p>
                    <?php if ($bukti_transfer): ?>
                        <div class="alert-custom alert-success" style="margin-top: 15px;">
                            <i class="bi bi-file-check"></i> File: <?php echo $bukti_transfer; ?>
                        </div>
                    <?php endif; ?>
                </div>
                
            <?php else: ?>
                <div class="upload-section">
                    <div class="upload-title"><i class="bi bi-cash-coin"></i> Upload Bukti Pembayaran</div>
                    <div class="rekening-info">
                        <div class="rekening-row"><span class="bank-name"><i class="bi bi-bank"></i> Bank BCA</span><span class="bank-number">123 456 7890</span></div>
                        <div class="rekening-row"><span class="bank-name"><i class="bi bi-bank2"></i> Bank Mandiri</span><span class="bank-number">987 654 3210</span></div>
                        <div class="rekening-row" style="justify-content: center; margin-top: 10px;"><span class="nominal">Nominal: Rp 5.000.000</span></div>
                    </div>
                    <form action="" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="upload_bukti">
                        <div class="file-input-wrapper">
                            <input type="file" name="bukti_transfer" id="bukti_transfer" class="file-input" accept=".jpg,.jpeg,.png,.pdf" required>
                            <div class="file-label"><i class="bi bi-folder2-open"></i> Pilih File Bukti Transfer</div>
                        </div>
                        <div id="filename" class="filename"><i class="bi bi-check-circle-fill"></i> <span id="selected-filename"></span></div>
                        <button type="submit" class="btn-submit"><i class="bi bi-upload"></i> Upload Bukti Pembayaran</button>
                    </form>
                    <div class="text-center mt-2" style="font-size: 0.7rem; color: #64748b;">Format: JPG, PNG, PDF | Maks. 2MB</div>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="footer-custom">
            <a href="dashboard_maba.php" class="btn-back"><i class="bi bi-arrow-left"></i> Kembali</a>
            <div><i class="bi bi-shield-check"></i> Terverifikasi</div>
            <div></div>
        </div>
    </div>
</div>

<!-- Modal KTM Ukuran KTP -->
<div class="modal fade" id="ktmModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 360px;">
        <div class="modal-content" style="background: transparent; border: none; box-shadow: none;">
            <div class="ktm-card" id="ktmPrintArea">
                <div class="ktm-header">
                    <h4>KARTU TANDA MAHASISWA</h4>
                    <p>UNIVERSITAS MITRA PENDIDIKAN NUSANTARA</p>
                </div>
                <div class="ktm-body">
                    <div class="ktm-photo">
                        <div class="photo-frame">
                            <?php if ($foto_exists): ?>
                                <img src="uploads/foto/<?php echo $foto; ?>" alt="Foto" id="ktm-photo-img">
                            <?php else: ?>
                                <div style="width:100%; height:100%; background: #e2e8f0; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-person-fill" style="font-size: 28px; color: #94a3b8;"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="ktm-info">
                        <div class="info-row">
                            <div class="info-label">NIM</div>
                            <div class="info-value nim" id="ktm-nim"><?php echo $nim ?: 'NIM akan digenerate'; ?></div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Nama</div>
                            <div class="info-value nama" id="ktm-name"><?php echo htmlspecialchars($nama); ?></div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Jurusan</div>
                            <div class="info-value" id="ktm-major"><?php echo htmlspecialchars($jurusan); ?></div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Fakultas</div>
                            <div class="info-value" id="ktm-faculty"><?php echo $fakultas; ?></div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Tempat/Tgl Lahir</div>
                            <div class="info-value" id="ktm-birth"><?php echo htmlspecialchars($tempat_lahir) . ', ' . $tanggal_lahir; ?></div>
                        </div>
                    </div>
                </div>
                <div class="ktm-footer">
                    <div class="footer-left">
                        <i class="bi bi-geo-alt-fill"></i> Jl. Pendidikan No. 123, Bandung
                    </div>
                    <div class="footer-right">
                        <div class="validity-year"><?php echo $tahun_masuk; ?>-<?php echo $tahun_lulus; ?></div>
                        <div class="validity-label">Masa Studi</div>
                    </div>
                </div>
            </div>
            <div class="text-center mt-3">
                <button class="btn btn-success btn-sm" onclick="printKTM()" style="border-radius: 20px; padding: 6px 20px; margin-right: 8px;">
                    <i class="bi bi-printer"></i> Cetak
                </button>
                <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal" style="border-radius: 20px; padding: 6px 20px;">
                    <i class="bi bi-x-circle"></i> Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const fileInput = document.getElementById('bukti_transfer');
    const filenameDiv = document.getElementById('filename');
    const filenameSpan = document.getElementById('selected-filename');
    if (fileInput) {
        fileInput.addEventListener('change', function() {
            const fileName = this.files[0]?.name;
            if (fileName) {
                filenameSpan.textContent = fileName;
                filenameDiv.classList.add('show');
            } else {
                filenameDiv.classList.remove('show');
            }
        });
    }
    
    function scrollToUpload() {
        document.querySelector('.upload-section').scrollIntoView({ behavior: 'smooth' });
    }
    
    let ktmModal;
    
    function showKTM() {
        document.getElementById('ktm-name').innerText = document.getElementById('full-name')?.innerText || '<?php echo htmlspecialchars($nama); ?>';
        document.getElementById('ktm-nim').innerText = document.getElementById('nim-number')?.innerText || '<?php echo $nim ?: "NIM akan digenerate"; ?>';
        document.getElementById('ktm-major').innerText = document.getElementById('major')?.innerText || '<?php echo htmlspecialchars($jurusan); ?>';
        document.getElementById('ktm-faculty').innerText = document.getElementById('faculty')?.innerText || '<?php echo $fakultas; ?>';
        document.getElementById('ktm-birth').innerText = document.getElementById('birth-place')?.innerText || '<?php echo htmlspecialchars($tempat_lahir) . ", " . $tanggal_lahir; ?>';
        
        const profilePhoto = document.getElementById('profile-photo');
        if (profilePhoto && profilePhoto.src && !profilePhoto.src.includes('bi-person-fill')) {
            const ktmPhoto = document.getElementById('ktm-photo-img');
            if (ktmPhoto) ktmPhoto.src = profilePhoto.src;
        }
        
        ktmModal = new bootstrap.Modal(document.getElementById('ktmModal'));
        ktmModal.show();
    }
    
    function printKTM() {
        const printContents = document.getElementById('ktmPrintArea').outerHTML;
        const printWindow = window.open('', '_blank');
        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Kartu Tanda Mahasiswa - <?php echo htmlspecialchars($nama); ?></title>
                <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
                <style>
                    * { margin: 0; padding: 0; box-sizing: border-box; }
                    body { 
                        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
                        background: white; 
                        display: flex; 
                        justify-content: center; 
                        align-items: center; 
                        min-height: 100vh; 
                        padding: 20px; 
                    }
                    .ktm-card {
                        width: 340px;
                        background: #fff;
                        border-radius: 10px;
                        overflow: hidden;
                        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
                        border: 1px solid #e2e8f0;
                    }
                    .ktm-header {
                        background: #0f172a;
                        padding: 10px 12px;
                        text-align: center;
                        border-bottom: 2px solid #22c55e;
                    }
                    .ktm-header h4 {
                        color: #22c55e;
                        font-size: 11px;
                        font-weight: 700;
                        margin: 0;
                    }
                    .ktm-header p {
                        color: #94a3b8;
                        font-size: 7px;
                        margin: 2px 0 0;
                    }
                    .ktm-body {
                        padding: 10px 12px;
                        display: flex;
                        gap: 10px;
                        background: white;
                    }
                    .ktm-photo { flex-shrink: 0; }
                    .photo-frame {
                        width: 70px;
                        height: 90px;
                        background: #f1f5f9;
                        border-radius: 6px;
                        overflow: hidden;
                        border: 2px solid #22c55e;
                    }
                    .photo-frame img {
                        width: 100%;
                        height: 100%;
                        object-fit: cover;
                    }
                    .ktm-info { flex: 1; }
                    .info-row { margin-bottom: 5px; }
                    .info-label {
                        font-size: 6px;
                        text-transform: uppercase;
                        color: #64748b;
                        font-weight: 600;
                    }
                    .info-value {
                        font-size: 9px;
                        font-weight: 600;
                        color: #0f172a;
                        line-height: 1.25;
                    }
                    .info-value.nim {
                        font-family: 'Courier New', monospace;
                        font-size: 10px;
                        color: #22c55e;
                        font-weight: 800;
                    }
                    .info-value.nama {
                        font-size: 10px;
                        font-weight: 700;
                    }
                    .ktm-footer {
                        background: #f8fafc;
                        padding: 6px 12px;
                        border-top: 1px solid #e2e8f0;
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                    }
                    .footer-left {
                        font-size: 5px;
                        color: #475569;
                    }
                    .footer-left i { font-size: 5px; color: #22c55e; }
                    .footer-center { text-align: center; }
                    .signature-line {
                        width: 50px;
                        height: 1px;
                        background: #22c55e;
                        margin: 2px auto;
                    }
                    .signature-name {
                        font-size: 6px;
                        font-weight: 600;
                        color: #0f172a;
                    }
                    .signature-title {
                        font-size: 5px;
                        color: #64748b;
                    }
                    .footer-right { text-align: right; }
                    .validity-year {
                        font-size: 9px;
                        font-weight: 700;
                        color: #22c55e;
                    }
                    .validity-label {
                        font-size: 5px;
                        color: #64748b;
                    }
                    @media print {
                        body { padding: 0; margin: 0; }
                        .ktm-card { box-shadow: none; break-inside: avoid; }
                    }
                </style>
            </head>
            <body>${printContents}<script>window.onload = function() { window.print(); setTimeout(function() { window.close(); }, 500); }<\/script></body>
            </html>
        `);
        printWindow.document.close();
    }
</script>
</body>
</html>