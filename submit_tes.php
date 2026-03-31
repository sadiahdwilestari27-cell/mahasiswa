<?php
session_start();
include "koneksi.php";

// Cek login
if (!isset($_SESSION['id_maba'])) {
    header("Location: login.php");
    exit;
}

$id_maba = $_SESSION['id_maba'];

// Cek apakah sudah pernah mengerjakan tes
$query_cek = mysqli_query($koneksi, "SELECT * FROM hasil_tes WHERE id_maba='$id_maba'");
if (mysqli_num_rows($query_cek) > 0) {
    $_SESSION['error'] = "Anda sudah pernah mengerjakan tes!";
    header("Location: dashboard_maba.php");
    exit;
}

// Ambil data jawaban dari form
$jawaban_json = isset($_POST['jawaban_json']) ? $_POST['jawaban_json'] : '';
$sisa_waktu = isset($_POST['sisa_waktu']) ? (int)$_POST['sisa_waktu'] : 0;

if (empty($jawaban_json)) {
    $_SESSION['error'] = "Tidak ada jawaban yang dikirim!";
    header("Location: tes_online.php");
    exit;
}

// Ubah JSON jadi array
$jawaban = json_decode($jawaban_json, true);

if ($jawaban === null) {
    $_SESSION['error'] = "Format jawaban tidak valid!";
    header("Location: tes_online.php");
    exit;
}

// Hitung durasi pengerjaan (2 jam = 7200 detik)
$durasi_detik = 7200 - $sisa_waktu;
$tanggal_tes = date('Y-m-d H:i:s');

// Ambil semua soal dan kunci jawaban dari tabel soal_tes
$query_soal = mysqli_query($koneksi, "SELECT id_soal, jawaban FROM soal_tes ORDER BY id_soal");

if (!$query_soal) {
    $_SESSION['error'] = "Gagal mengambil data soal";
    header("Location: tes_online.php");
    exit;
}

// Hitung jawaban benar dan salah
$jumlah_benar = 0;      // Sesuai nama kolom: jumlah_benar
$jumlah_salah = 0;      // Sesuai nama kolom: jumlah_salah
$total_soal = 0;

while ($soal = mysqli_fetch_assoc($query_soal)) {
    $total_soal++;
    $id_soal = $soal['id_soal'];
    $kunci = $soal['jawaban']; // Kunci jawaban dari kolom 'jawaban'
    
    // Cek apakah soal ini dijawab
    if (isset($jawaban["jawaban[$id_soal]"])) {
        $jawaban_user = $jawaban["jawaban[$id_soal]"];
        
        // Cocokkan dengan kunci jawaban
        if ($jawaban_user == $kunci) {
            $jumlah_benar++;
        } else {
            $jumlah_salah++;
        }
    }
    // Kalau tidak dijawab, tidak masuk hitungan
}

// Hitung nilai (0-100)
if ($total_soal > 0) {
    $nilai = round(($jumlah_benar / $total_soal) * 100);
} else {
    $nilai = 0;
}

// SIMPAN KE DATABASE - STATUS_LULUS KITA KOSONGKAN DULU (NULL)
// Karena belum diumumkan, jadi NULL atau bisa diisi 'tidak_lulus' dulu
$query_insert = "INSERT INTO hasil_tes (
    id_maba, 
    tanggal_tes, 
    durasi_detik, 
    total_soal, 
    jumlah_benar, 
    jumlah_salah, 
    nilai, 
    status_lulus
) VALUES (
    '$id_maba',
    '$tanggal_tes',
    '$durasi_detik',
    '$total_soal',
    '$jumlah_benar',
    '$jumlah_salah',
    '$nilai',
    NULL
)";

if (mysqli_query($koneksi, $query_insert)) {
    $_SESSION['success'] = "Tes berhasil dikumpulkan! Hasil akan diumumkan besok jam 15:00 WIB.";
    header("Location: dashboard_maba.php");
    exit;
} else {
    $_SESSION['error'] = "Gagal menyimpan: " . mysqli_error($koneksi);
    header("Location: tes_online.php");
    exit;
}
?>