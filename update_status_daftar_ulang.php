<?php
session_start();
include 'koneksi.php';

header('Content-Type: application/json');

if (!isset($_SESSION['admin'])) {
    echo json_encode(['success' => false, 'message' => 'Anda belum login']);
    exit();
}

$id = isset($_POST['id']) ? mysqli_real_escape_string($koneksi, $_POST['id']) : '';
$status = isset($_POST['status']) ? $_POST['status'] : '';
$alasan = isset($_POST['alasan']) ? mysqli_real_escape_string($koneksi, $_POST['alasan']) : '';

if (empty($id)) {
    echo json_encode(['success' => false, 'message' => 'ID tidak ditemukan']);
    exit();
}

if ($status != 'diterima' && $status != 'ditolak') {
    echo json_encode(['success' => false, 'message' => 'Status tidak valid']);
    exit();
}

if ($status == 'ditolak' && empty($alasan)) {
    echo json_encode(['success' => false, 'message' => 'Alasan penolakan harus diisi']);
    exit();
}

if ($status == 'diterima') {
    $query = "UPDATE calon_maba SET status_daftar_ulang = 'diterima', alasan_tolak = NULL WHERE id_maba = '$id'";
} else {
    $query = "UPDATE calon_maba SET status_daftar_ulang = 'ditolak', alasan_tolak = '$alasan' WHERE id_maba = '$id'";
}

if (mysqli_query($koneksi, $query)) {
    echo json_encode(['success' => true, 'message' => 'Berhasil']);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal: ' . mysqli_error($koneksi)]);
}
?>