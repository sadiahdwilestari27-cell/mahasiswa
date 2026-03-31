<?php
session_start();
include "koneksi.php";

// Cek login
if (!isset($_SESSION['id_maba'])) {
    header("Location: login_maba.php");
    exit;
}

$id_maba = $_SESSION['id_maba'];

// Cek apakah file diupload
if (!isset($_FILES['bukti']) || $_FILES['bukti']['error'] == 4) {
    $_SESSION['error'] = "Silakan pilih file bukti pembayaran terlebih dahulu.";
    header("Location: pembayaran.php");
    exit;
}

$file = $_FILES['bukti'];
$error = $file['error'];
$tmp_name = $file['tmp_name'];
$name = $file['name'];
$size = $file['size'];

// Cek error upload
if ($error !== 0) {
    $_SESSION['error'] = "Terjadi kesalahan saat upload file. Kode error: " . $error;
    header("Location: pembayaran.php");
    exit;
}

// Validasi ekstensi file
$allowed_extensions = ['jpg', 'jpeg', 'png', 'pdf'];
$ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

if (!in_array($ext, $allowed_extensions)) {
    $_SESSION['error'] = "Format file tidak didukung. Gunakan format JPG, PNG, atau PDF.";
    header("Location: pembayaran.php");
    exit;
}

// Validasi ukuran file (maks 2MB)
if ($size > 2097152) {
    $_SESSION['error'] = "Ukuran file terlalu besar. Maksimal 2MB.";
    header("Location: pembayaran.php");
    exit;
}

// Buat folder upload jika belum ada
$upload_dir = "uploads/bukti_bayar/";
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// Generate nama file unik
$new_filename = uniqid() . "_" . date('Ymd_His') . "." . $ext;
$upload_path = $upload_dir . $new_filename;

// Pindahkan file
if (move_uploaded_file($tmp_name, $upload_path)) {
    
    // Ambil data lama untuk hapus file jika ada
    $query_old = mysqli_query($koneksi, "SELECT bukti_transfer FROM calon_maba WHERE id_maba = '$id_maba'");
    $old_data = mysqli_fetch_assoc($query_old);
    $old_file = $old_data['bukti_transfer'] ?? null;
    
    // Hapus file lama jika ada
    if (!empty($old_file) && file_exists($upload_dir . $old_file)) {
        unlink($upload_dir . $old_file);
    }
    
    // Update data di tabel calon_maba
    $update_query = "UPDATE calon_maba SET 
                        bukti_transfer = '$new_filename',
                        status_daftar_ulang = 'menunggu',
                        tanggal_daftar_ulang = NOW(),
                        tanggal_transfer = CURDATE()
                     WHERE id_maba = '$id_maba'";
    
    if (mysqli_query($koneksi, $update_query)) {
        $_SESSION['success'] = "Bukti pembayaran berhasil diupload. Silakan tunggu verifikasi dari admin.";
    } else {
        $_SESSION['error'] = "Gagal menyimpan data: " . mysqli_error($koneksi);
        // Hapus file yang sudah diupload jika gagal menyimpan
        if (file_exists($upload_path)) unlink($upload_path);
    }
    
} else {
    $_SESSION['error'] = "Gagal mengupload file. Silakan coba lagi.";
}

// Redirect kembali ke halaman pembayaran
header("Location: pembayaran.php");
exit;
?>