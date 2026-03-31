<?php
// File: koneksi.php - PORT 3306
$host = "localhost";
$user = "root";
$pass = "";  // Password kosong untuk XAMPP
$db   = "mahasiswa";
$port = 3306; // PASTIKAN INI 3306

// Koneksi sederhana TANPA port dulu
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Jika gagal, coba dengan port 3306
if (!$koneksi) {
    $koneksi = mysqli_connect($host, $user, $pass, $db, $port);
}

// Jika masih gagal, coba koneksi ke server dulu
if (!$koneksi) {
    $koneksi = mysqli_connect($host, $user, $pass);
    if ($koneksi) {
        // Pilih database setelah terkoneksi
        mysqli_select_db($koneksi, $db);
    }
}

if (!$koneksi) {
    // Tampilkan error yang SUPER JELAS
    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>ERROR MySQL Connection</title>
        <style>
            body { 
                font-family: Arial, sans-serif; 
                padding: 50px; 
                background: #ff6b6b; 
                color: white; 
            }
            .container { 
                background: white; 
                color: #333; 
                padding: 30px; 
                border-radius: 10px; 
                max-width: 800px; 
                margin: 0 auto;
            }
            h1 { color: #ff4757; }
            .step { 
                background: #f8f9fa; 
                padding: 15px; 
                margin: 10px 0; 
                border-left: 4px solid #0d6efd;
            }
            .btn {
                background: #0d6efd;
                color: white;
                padding: 10px 20px;
                border: none;
                border-radius: 5px;
                cursor: pointer;
                margin: 5px;
                display: inline-block;
                text-decoration: none;
            }
        </style>
    </head>
    <body>
        <div class='container'>
            <h1>❌ MYSQL CONNECTION ERROR</h1>
            
            <div class='step'>
                <h3>📍 DETAIL ERROR:</h3>
                <p><strong>Port yang digunakan:</strong> $port</p>
                <p><strong>Database:</strong> $db</p>
                <p><strong>Error:</strong> " . mysqli_connect_error() . "</p>
            </div>
            
            <div class='step'>
                <h3>🔧 LANGKAH PERBAIKAN:</h3>
                <p><strong>1. PASTIKAN MYSQL RUNNING di XAMPP</strong></p>
                <p>- Buka XAMPP Control Panel</p>
                <p>- Pastikan MySQL status HIJAU (Running)</p>
                
                <p><strong>2. CEK PORT MYSQL:</strong></p>
                <p>- Buka: C:\\xampp\\mysql\\bin\\my.ini</p>
                <p>- Cari baris: <code>port = 3306</code></p>
                <p>- Pastikan portnya 3306</p>
                
                <p><strong>3. CEK DI PHPMyAdmin:</strong></p>
                <p>- Buka: <a href='http://localhost/phpmyadmin' target='_blank'>http://localhost/phpmyadmin</a></p>
                <p>- Lihat apakah bisa login</p>
            </div>
            
            <div>
                <a href='http://localhost/dashboard/' class='btn' target='_blank'>XAMPP Dashboard</a>
                <a href='check_mysql.php' class='btn'>Check MySQL Status</a>
                <button onclick='location.reload()' class='btn'>Refresh</button>
            </div>
        </div>
    </body>
    </html>";
    exit();
}

date_default_timezone_set("Asia/Jakarta");
?>