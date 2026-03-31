<?php
// logout_maba.php
session_start();

// Hapus semua data session mahasiswa
session_unset();
session_destroy();

// Redirect langsung ke index.php
header("Location: dashboard_utama.php");
exit();
?>