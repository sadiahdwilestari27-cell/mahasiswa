<?php
session_start();
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = $_POST['username'];
    $password = $_POST['password'];

    // ambil data admin berdasarkan username
    $stmt = mysqli_prepare(
        $koneksi,
        "SELECT id_admin, username, password_hash FROM admin WHERE username = ?"
    );
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($data = mysqli_fetch_assoc($result)) {
        // verifikasi password hash
        if (password_verify($password, $data['password_hash'])) {
            $_SESSION['admin'] = $data['username'];
            $_SESSION['id_admin'] = $data['id_admin'];
            header("Location: ../dashboard_admin.php");
            exit();
        } else {
            header("Location: login_admin.php?error=1");
            exit();
        }
    } else {
        header("Location: login_admin.php?error=1");
        exit();
    }
} else {
    header("Location: login_admin.php");
    exit();
}
?>