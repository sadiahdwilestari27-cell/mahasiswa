<?php
include "koneksi.php";

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    // Query hapus soal
    $hapus = mysqli_query($koneksi, "DELETE FROM soal_tes WHERE id_soal='$id'");

    if ($hapus) {
        header("Location: soal_tes.php?hapus=success");
        exit();
    } else {
        echo "Gagal menghapus soal: " . mysqli_error($koneksi);
    }
} else {
    echo "ID soal tidak ditemukan!";
}
?>
