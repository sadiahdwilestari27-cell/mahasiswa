<?php
session_start();
include "koneksi.php";

// CEK LOGIN
if (!isset($_SESSION['id_maba'])) {
    header("Location: login_maba.php");
    exit();
}

$id_maba = mysqli_real_escape_string($koneksi, $_SESSION['id_maba']);

// AMBIL SEMUA DATA DARI TABEL calon_maba
$query = mysqli_query($koneksi, "SELECT * FROM calon_maba WHERE id_maba='$id_maba'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "Data tidak ditemukan.";
    exit();
}

// FUNGSI UNTUK GENERATE NIM (jika belum ada)
function generateNIM($koneksi) {
    $tahun = date('Y');
    $acak = str_pad(mt_rand(1, 999999), 6, '0', STR_PAD_LEFT);
    $nim = $tahun . $acak;
    
    // Cek apakah NIM sudah ada di database
    $cek = mysqli_query($koneksi, "SELECT nim FROM calon_maba WHERE nim = '$nim'");
    if (mysqli_num_rows($cek) > 0) {
        return generateNIM($koneksi); // Generate ulang jika sudah ada
    }
    
    return $nim;
}

// CEK APAKAH SUDAH PUNYA NIM
$nim = $data['nim'] ?? '';
if (empty($nim)) {
    // Jika belum punya NIM, generate dan simpan
    $nim = generateNIM($koneksi);
    mysqli_query($koneksi, "UPDATE calon_maba SET nim = '$nim' WHERE id_maba = '$id_maba'");
    
    // Ambil ulang data setelah update
    $query = mysqli_query($koneksi, "SELECT * FROM calon_maba WHERE id_maba='$id_maba'");
    $data = mysqli_fetch_assoc($query);
    $nim = $data['nim'] ?? $nim;
}

// AMBIL SEMUA FIELD
$nama               = $data['nama'] ?? '-';
$kewarganegaraan    = $data['kewarganegaraan'] ?? '-';
$nik                = $data['nik'] ?? '-';
$jenis_kelamin      = $data['jenis_kelamin'] ?? '-';
$tempat_lahir       = $data['tempat_lahir'] ?? '-';
$tanggal_lahir      = $data['tanggal_lahir'] ?? null;
$agama              = $data['agama'] ?? '-';
$alamat             = $data['alamat'] ?? '-';
$asal_sekolah       = $data['asal_sekolah'] ?? '-';
$jurusan            = $data['jurusan'] ?? '-';
$username           = $data['username'] ?? '-';
$email              = $data['email'] ?? '-';
$status             = $data['status'] ?? 'pending';
$tanggal_daftar     = $data['tanggal_daftar'] ?? date('Y-m-d H:i:s');
$last_login         = $data['last_login'] ?? '-';

// DOKUMEN
$foto               = $data['foto'] ?? '';
$ijazah_pdf         = $data['ijazah_pdf'] ?? '';
$kartu_keluarga     = $data['kartu_keluarga'] ?? '';
$akte_kelahiran     = $data['akte_kelahiran'] ?? '';
$kartu_pelajar_ktp  = $data['kartu_pelajar_ktp'] ?? '';

// FORMAT NIM UNTUK DITAMPILKAN (langsung dari database)
$nim_formatted = $nim;

// FORMAT TANGGAL LAHIR
$tanggal_lahir_formatted = !empty($tanggal_lahir) ? date('d/m/Y', strtotime($tanggal_lahir)) : '-';

// CEK FILE EXISTS DENGAN PATH YANG BENAR
$foto_path = "uploads/foto/" . $foto;
$foto_exists = !empty($foto) && file_exists($foto_path);

$ijazah_path = "uploads/ijazah/" . $ijazah_pdf;
$ijazah_exists = !empty($ijazah_pdf) && file_exists($ijazah_path);

$kk_path = "uploads/kk/" . $kartu_keluarga;
$kk_exists = !empty($kartu_keluarga) && file_exists($kk_path);

$akte_path = "uploads/akte/" . $akte_kelahiran;
$akte_exists = !empty($akte_kelahiran) && file_exists($akte_path);

$ktp_path = "uploads/ktp/" . $kartu_pelajar_ktp;
$ktp_exists = !empty($kartu_pelajar_ktp) && file_exists($ktp_path);

// Tentukan warna status
$status_color = '';
$status_icon = '';
switch($status) {
    case 'pending':
        $status_color = '#f59e0b';
        $status_icon = 'fas fa-clock';
        break;
    case 'diterima':
        $status_color = '#22c55e';
        $status_icon = 'fas fa-check-circle';
        break;
    case 'ditolak':
        $status_color = '#ef4444';
        $status_icon = 'fas fa-times-circle';
        break;
    default:
        $status_color = '#64748b';
        $status_icon = 'fas fa-question-circle';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Daftar Ulang - NIM: <?php echo $nim_formatted; ?></title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #0f172a;
            --primary-dark: #0a0c15;
            --accent: #22c55e;
            --accent-light: #4ade80;
            --accent-dark: #10b981;
            --gold: #22c55e;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0a0c15 0%, #0f172a 50%, #1a1e2f 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 10px;
        }

        /* CARD UTAMA */
        .card {
            width: 750px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            overflow: hidden;
            border: 2px solid var(--gold);
        }

        /* HEADER */
        .header {
            background: var(--primary);
            padding: 15px 20px;
            text-align: center;
            position: relative;
            border-bottom: 3px solid var(--gold);
        }

        .header h1 {
            background: linear-gradient(135deg, #22c55e, #10b981);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            font-size: 1.6rem;
            font-weight: 700;
            margin: 0;
            letter-spacing: 2px;
        }

        .header p {
            color: #94a3b8;
            font-size: 0.8rem;
            margin: 3px 0 0;
            opacity: 0.9;
            letter-spacing: 1px;
        }

        .ribbon {
            position: absolute;
            top: 10px;
            right: -30px;
            width: 120px;
            height: 25px;
            background: var(--gold);
            transform: rotate(45deg);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 0.7rem;
            box-shadow: 0 3px 5px rgba(0,0,0,0.2);
        }

        /* BODY */
        .body {
            padding: 20px;
        }

        /* FOTO SECTION */
        .foto-section {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
            background: #f5f7fa;
            padding: 12px;
            border-radius: 12px;
        }

        .foto-wrapper {
            width: 100px;
            height: 120px;
            border-radius: 10px;
            overflow: hidden;
            border: 3px solid var(--gold);
            flex-shrink: 0;
        }

        .foto-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .nim-info {
            flex: 1;
        }

        .nim-label {
            font-size: 0.7rem;
            color: #666;
            letter-spacing: 1px;
            margin-bottom: 2px;
        }

        .nim-number {
            font-size: 1.3rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), var(--gold));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 3px;
            font-family: monospace;
            letter-spacing: 1px;
        }

        .nim-status {
            display: inline-block;
            padding: 3px 12px;
            background: linear-gradient(135deg, #22c55e, #10b981);
            color: white;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        /* GRID INFO - 3 KOLOM */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            margin-bottom: 15px;
        }

        .info-item {
            background: #f8fafc;
            padding: 8px 10px;
            border-radius: 8px;
            border-left: 3px solid var(--gold);
            font-size: 0.8rem;
            line-height: 1.4;
        }

        .info-item i {
            color: var(--gold);
            width: 16px;
            font-size: 0.8rem;
        }

        .info-item strong {
            font-size: 0.7rem;
            display: block;
            color: #555;
            margin-bottom: 2px;
        }

        /* GRID DOKUMEN */
        .dokumen-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
            margin-bottom: 15px;
        }

        .dokumen-item {
            background: #f0fdf4;
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 0.75rem;
            border: 1px solid rgba(34,197,94,0.2);
        }

        .dokumen-item i {
            color: var(--gold);
            margin-right: 5px;
        }

        .dokumen-item .status {
            float: right;
            font-size: 0.9rem;
        }

        /* SIGNATURE */
        .signature {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 2px dashed var(--gold);
        }

        .qr {
            width: 50px;
            height: 50px;
            background: var(--primary);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gold);
            font-size: 1.5rem;
        }

        .signature-text {
            text-align: center;
        }

        .signature-text p {
            font-size: 0.75rem;
            margin: 2px 0;
        }

        .signature-line {
            width: 150px;
            height: 2px;
            background: linear-gradient(135deg, var(--gold), var(--primary));
            margin: 3px auto;
        }

        .stamp {
            width: 45px;
            height: 45px;
            border: 2px solid var(--gold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gold);
            font-size: 1.2rem;
            opacity: 0.7;
        }

        /* FOOTER */
        .footer {
            background: #f5f7fa;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #ddd;
            font-size: 0.7rem;
        }

        .print-btn {
            background: linear-gradient(135deg, #22c55e, #10b981);
            color: white;
            border: none;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
        }

        .print-btn:hover {
            background: #16a34a;
        }

        /* ===== PRINT STYLES - 1 LEMBAR ===== */
        @media print {
            @page {
                size: A4 portrait;
                margin: 0.3cm;
            }

            body {
                background: white;
                padding: 0;
                margin: 0;
                display: flex;
                align-items: center;
                justify-content: center;
                min-height: 100vh;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .card {
                width: 100%;
                max-width: 100%;
                box-shadow: none;
                border: 2px solid var(--gold);
                page-break-inside: avoid;
                break-inside: avoid;
                margin: 0 auto;
                transform: none;
                height: auto !important;
                overflow: visible !important;
            }

            .header, .foto-section, .footer, .info-item, .dokumen-item {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .header {
                background: var(--primary) !important;
            }

            .header h1 {
                background: linear-gradient(135deg, #22c55e, #10b981) !important;
                -webkit-background-clip: text !important;
                background-clip: text !important;
                color: transparent !important;
                -webkit-text-fill-color: transparent !important;
            }

            .ribbon {
                background: var(--gold) !important;
                color: white !important;
                display: flex !important;
            }

            .nim-number {
                background: linear-gradient(135deg, var(--primary), var(--gold)) !important;
                -webkit-background-clip: text !important;
                -webkit-text-fill-color: transparent !important;
            }

            .print-btn {
                display: none !important;
            }

            /* PASTIKAN TIDAK PECAH */
            .info-grid, .dokumen-grid, .signature, .foto-section {
                page-break-inside: avoid;
                break-inside: avoid;
            }

            /* PERKECIL FONT SEDIKIT */
            .info-item {
                font-size: 0.75rem;
                padding: 5px 8px;
            }
            
            .info-item strong {
                font-size: 0.65rem;
            }
            
            .dokumen-item {
                font-size: 0.7rem;
                padding: 4px 8px;
            }
            
            .info-grid {
                gap: 4px;
            }
            
            .body {
                padding: 15px;
            }
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .info-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .dokumen-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<div class="card">
    <!-- HEADER -->
    <div class="header">
        <div class="ribbon">
            <i class="fas fa-star"></i> RESMI <i class="fas fa-star"></i>
        </div>
        <h1>BUKTI DAFTAR ULANG</h1>
        <p>MAHASISWA BARU 2025/2026</p>
    </div>

    <!-- BODY -->
    <div class="body">
        <!-- FOTO DAN NIM -->
        <div class="foto-section">
            <div class="foto-wrapper">
                <?php if ($foto_exists) { ?>
                    <img src="<?php echo $foto_path; ?>?t=<?php echo time(); ?>" alt="Foto">
                <?php } else { ?>
                    <div style="width:100%; height:100%; background: linear-gradient(135deg, #0f172a, #1a1e2f); display: flex; align-items: center; justify-content: center; color: #22c55e;">
                        <i class="fas fa-user-graduate fa-3x"></i>
                    </div>
                <?php } ?>
            </div>
            <div class="nim-info">
                <div class="nim-label"><i class="fas fa-id-card"></i> NOMOR INDUK MAHASISWA (NIM)</div>
                <div class="nim-number"><?php echo $nim_formatted; ?></div>
                <div class="nim-status"><i class="<?php echo $status_icon; ?>"></i> <?php echo ucfirst($status); ?></div>
            </div>
        </div>

        <!-- INFO GRID 3 KOLOM -->
        <div class="info-grid">
            <div class="info-item">
                <i class="fas fa-user"></i>
                <strong>Nama Lengkap</strong>
                <?php echo htmlspecialchars($nama); ?>
            </div>
            <div class="info-item">
                <i class="fas fa-flag"></i>
                <strong>Kewarganegaraan</strong>
                <?php echo htmlspecialchars($kewarganegaraan); ?>
            </div>
            <div class="info-item">
                <i class="fas fa-id-card"></i>
                <strong>NIK</strong>
                <?php echo htmlspecialchars($nik); ?>
            </div>
            <div class="info-item">
                <i class="fas fa-venus-mars"></i>
                <strong>Jenis Kelamin</strong>
                <?php echo $jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan'; ?>
            </div>
            <div class="info-item">
                <i class="fas fa-map-marker-alt"></i>
                <strong>Tempat Lahir</strong>
                <?php echo htmlspecialchars($tempat_lahir); ?>
            </div>
            <div class="info-item">
                <i class="fas fa-calendar-alt"></i>
                <strong>Tanggal Lahir</strong>
                <?php echo $tanggal_lahir_formatted; ?>
            </div>
            <div class="info-item">
                <i class="fas fa-pray"></i>
                <strong>Agama</strong>
                <?php echo htmlspecialchars($agama); ?>
            </div>
            <div class="info-item">
                <i class="fas fa-home"></i>
                <strong>Alamat</strong>
                <?php echo htmlspecialchars($alamat); ?>
            </div>
            <div class="info-item">
                <i class="fas fa-school"></i>
                <strong>Asal Sekolah</strong>
                <?php echo htmlspecialchars($asal_sekolah); ?>
            </div>
            <div class="info-item">
                <i class="fas fa-graduation-cap"></i>
                <strong>Jurusan</strong>
                <?php echo htmlspecialchars($jurusan); ?>
            </div>
            <div class="info-item">
                <i class="fas fa-envelope"></i>
                <strong>Email</strong>
                <?php echo htmlspecialchars($email); ?>
            </div>
            <div class="info-item">
                <i class="fas fa-calendar-check"></i>
                <strong>Tanggal Daftar</strong>
                <?php echo date('d/m/Y H:i', strtotime($tanggal_daftar)); ?>
            </div>
            <div class="info-item">
                <i class="fas fa-clock"></i>
                <strong>Last Login</strong>
                <?php echo $last_login != '-' ? date('d/m/Y H:i', strtotime($last_login)) : '-'; ?>
            </div>
            <div class="info-item">
                <i class="fas fa-user-circle"></i>
                <strong>Username</strong>
                <?php echo htmlspecialchars($username); ?>
            </div>
        </div>

        <!-- DOKUMEN YANG DIUPLOAD -->
        <div class="dokumen-grid">
            <div class="dokumen-item">
                <i class="fas fa-file-pdf"></i> Ijazah
                <span class="status">
                    <?php if ($ijazah_exists) { ?>
                        <i class="fas fa-check-circle" style="color:#22c55e" title="Sudah upload: <?php echo $ijazah_pdf; ?>"></i>
                    <?php } else { ?>
                        <i class="fas fa-times-circle" style="color:#ef4444" title="Belum upload"></i>
                    <?php } ?>
                </span>
            </div>
            
            <div class="dokumen-item">
                <i class="fas fa-file-pdf"></i> Kartu Keluarga
                <span class="status">
                    <?php if ($kk_exists) { ?>
                        <i class="fas fa-check-circle" style="color:#22c55e" title="Sudah upload: <?php echo $kartu_keluarga; ?>"></i>
                    <?php } else { ?>
                        <i class="fas fa-times-circle" style="color:#ef4444" title="Belum upload"></i>
                    <?php } ?>
                </span>
            </div>
            
            <div class="dokumen-item">
                <i class="fas fa-file-pdf"></i> Akte Kelahiran
                <span class="status">
                    <?php if ($akte_exists) { ?>
                        <i class="fas fa-check-circle" style="color:#22c55e" title="Sudah upload: <?php echo $akte_kelahiran; ?>"></i>
                    <?php } else { ?>
                        <i class="fas fa-times-circle" style="color:#ef4444" title="Belum upload"></i>
                    <?php } ?>
                </span>
            </div>
            
            <div class="dokumen-item">
                <i class="fas fa-file-pdf"></i> Kartu Pelajar / KTP
                <span class="status">
                    <?php if ($ktp_exists) { ?>
                        <i class="fas fa-check-circle" style="color:#22c55e" title="Sudah upload: <?php echo $kartu_pelajar_ktp; ?>"></i>
                    <?php } else { ?>
                        <i class="fas fa-times-circle" style="color:#ef4444" title="Belum upload"></i>
                    <?php } ?>
                </span>
            </div>
        </div>

        <!-- SIGNATURE SECTION -->
        <div class="signature">
            <div class="qr">
                <i class="fas fa-qrcode"></i>
            </div>
            <div class="signature-text">
                <p>Bandung, <?php echo date('d/m/Y'); ?></p>
                <div class="signature-line"></div>
                <p><strong>Prof. Dr. H. Ahmad Riansyah, M.Sc.</strong></p>
                <p style="font-size: 0.65rem;">Rektor</p>
            </div>
            <div class="stamp">
                <i class="fas fa-stamp"></i>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        <div>
            <i class="fas fa-shield-alt"></i> Terverifikasi Elektronik
        </div>
        <div>
            <small>NIM: <?php echo $nim_formatted; ?></small>
        </div>
        <button class="print-btn" onclick="window.print()">
            <i class="fas fa-print"></i> Cetak
        </button>
    </div>
</div>

</body>
</html>