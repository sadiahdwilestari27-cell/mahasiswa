<?php
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // =========================
    // IMPORT CSV
    // =========================
    if (!empty($_FILES['csv_file']['name'])) {

        $file = fopen($_FILES['csv_file']['tmp_name'], "r");
        $no = 0;

        while (($data = fgetcsv($file, 1000, ",")) !== FALSE) {
            if ($no == 0) { $no++; continue; }

            mysqli_query($koneksi, "INSERT INTO soal_tes
            (pertanyaan, a, b, c, d, e, jawaban)
            VALUES (
                '".mysqli_real_escape_string($koneksi,$data[0])."',
                '".mysqli_real_escape_string($koneksi,$data[1])."',
                '".mysqli_real_escape_string($koneksi,$data[2])."',
                '".mysqli_real_escape_string($koneksi,$data[3])."',
                '".mysqli_real_escape_string($koneksi,$data[4])."',
                '".mysqli_real_escape_string($koneksi,$data[5])."',
                '".mysqli_real_escape_string($koneksi,$data[6])."'
            )");
        }

        fclose($file);
        header("Location: soal_tes.php");
        exit();
    }

    // =========================
    // TAMBAH SOAL MANUAL
    // =========================
    if (!empty($_POST['pertanyaan']) && !isset($_POST['edit'])) {

        $gambar = NULL;

        if (!empty($_FILES['gambar']['name'])) {

            $folder = "uploads/";
            if (!is_dir($folder)) mkdir($folder, 0777, true);

            $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
            $gambar = time()."_".rand(1000,9999).".".$ext;

            move_uploaded_file($_FILES['gambar']['tmp_name'], $folder.$gambar);
        }

        mysqli_query($koneksi, "INSERT INTO soal_tes
        (pertanyaan, a, b, c, d, e, jawaban, gambar)
        VALUES (
            '".mysqli_real_escape_string($koneksi,$_POST['pertanyaan'])."',
            '".mysqli_real_escape_string($koneksi,$_POST['a'])."',
            '".mysqli_real_escape_string($koneksi,$_POST['b'])."',
            '".mysqli_real_escape_string($koneksi,$_POST['c'])."',
            '".mysqli_real_escape_string($koneksi,$_POST['d'])."',
            '".mysqli_real_escape_string($koneksi,$_POST['e'])."',
            '".mysqli_real_escape_string($koneksi,$_POST['jawaban'])."',
            ".($gambar ? "'$gambar'" : "NULL")."
        )");

        header("Location: soal_tes.php");
        exit();
    }
}

// =========================
// EDIT SOAL
// =========================
if (isset($_POST['edit'])) {

    $id = intval($_POST['id']);

    // ambil gambar lama
    $old = mysqli_fetch_assoc(
        mysqli_query($koneksi, "SELECT gambar FROM soal_tes WHERE id_soal='$id'")
    );
    $gambar = $old['gambar'];

    // upload gambar baru kalau ada
    if (!empty($_FILES['gambar']['name'])) {

        $folder = "uploads/";
        if (!is_dir($folder)) mkdir($folder, 0777, true);

        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        $gambar = time()."_".rand(1000,9999).".".$ext;

        move_uploaded_file($_FILES['gambar']['tmp_name'], $folder.$gambar);
    }

    mysqli_query($koneksi, "UPDATE soal_tes SET
        pertanyaan='".mysqli_real_escape_string($koneksi,$_POST['pertanyaan'])."',
        a='".mysqli_real_escape_string($koneksi,$_POST['a'])."',
        b='".mysqli_real_escape_string($koneksi,$_POST['b'])."',
        c='".mysqli_real_escape_string($koneksi,$_POST['c'])."',
        d='".mysqli_real_escape_string($koneksi,$_POST['d'])."',
        e='".mysqli_real_escape_string($koneksi,$_POST['e'])."',
        jawaban='".mysqli_real_escape_string($koneksi,$_POST['jawaban'])."',
        gambar=".($gambar ? "'$gambar'" : "NULL")."
        WHERE id_soal='$id'
    ");

    header("Location: soal_tes.php");
    exit();
}

// =========================
// HAPUS SOAL
// =========================
if (isset($_GET['hapus'])) {

    $id = intval($_GET['hapus']);

    // ambil gambar untuk dihapus dari folder
    $old = mysqli_fetch_assoc(
        mysqli_query($koneksi, "SELECT gambar FROM soal_tes WHERE id_soal='$id'")
    );

    if (!empty($old['gambar']) && file_exists("uploads/".$old['gambar'])) {
        unlink("uploads/".$old['gambar']);
    }

    mysqli_query($koneksi, "DELETE FROM soal_tes WHERE id_soal='$id'");

    header("Location: soal_tes.php");
    exit();
}
?>