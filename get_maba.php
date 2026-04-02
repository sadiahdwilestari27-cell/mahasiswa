<?php
include "koneksi.php";

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    $query = mysqli_query($koneksi, "SELECT * FROM calon_maba WHERE id_maba='$id'");
    $data = mysqli_fetch_assoc($query);
    echo json_encode($data);
}
?>