<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['id_maba'])){
    header("Location: login_maba.php");
    exit;
}

$id_maba = $_SESSION['id_maba'];

// Ambil data mahasiswa
$query_maba = mysqli_query($koneksi, "SELECT nama, jurusan FROM calon_maba WHERE id_maba='$id_maba'");
$maba = mysqli_fetch_assoc($query_maba);

// Cek status pembayaran
$query_bayar = mysqli_query($koneksi, "SELECT status_daftar_ulang FROM daftar_ulang WHERE id_maba='$id_maba'");
$bayar = mysqli_fetch_assoc($query_bayar);

// Batas pembayaran
$batas = strtotime("2026-03-30 23:59:59");
$sisa_hari = floor(($batas - time()) / 86400);
$sisa_hari = $sisa_hari < 0 ? 0 : $sisa_hari;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Universitas Mitra Pendidikan Nusantara</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0a0c15 0%, #0f172a 50%, #1a1e2f 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }

        .payment-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .payment-card {
            background: linear-gradient(135deg, rgba(15,23,42,0.95), rgba(26,30,47,0.95));
            backdrop-filter: blur(10px);
            border-radius: 28px;
            border: 1px solid rgba(34,197,94,0.3);
            overflow: hidden;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
        }

        .payment-header {
            background: linear-gradient(135deg, #14532d, #1b5e20);
            padding: 30px 28px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .payment-header .icon {
            width: 70px;
            height: 70px;
            background: rgba(255,255,255,0.15);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
        }

        .payment-header .icon i {
            font-size: 32px;
            color: white;
        }

        .payment-header h2 {
            font-size: 24px;
            font-weight: 800;
            color: white;
            margin-bottom: 6px;
        }

        .payment-header p {
            font-size: 14px;
            color: rgba(255,255,255,0.8);
            margin: 0;
        }

        .payment-body {
            padding: 28px;
        }

        .info-mahasiswa {
            background: rgba(34,197,94,0.08);
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 24px;
            border-left: 4px solid #22c55e;
        }

        .info-mahasiswa .label {
            font-size: 11px;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .info-mahasiswa .value {
            font-size: 16px;
            font-weight: 600;
            color: #f1f5f9;
            margin-bottom: 12px;
        }

        .info-mahasiswa .value:last-child {
            margin-bottom: 0;
        }

        .timer-box {
            background: rgba(34,197,94,0.1);
            border-radius: 20px;
            padding: 18px;
            text-align: center;
            margin-bottom: 24px;
            border: 1px solid rgba(34,197,94,0.2);
        }

        .timer-box .label {
            font-size: 12px;
            color: #94a3b8;
            margin-bottom: 8px;
        }

        .timer-box .date {
            font-size: 20px;
            font-weight: 700;
            color: #22c55e;
            margin-bottom: 4px;
        }

        .timer-box .sisa {
            font-size: 13px;
            color: #94a3b8;
        }

        .section {
            background: rgba(34,197,94,0.05);
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid rgba(34,197,94,0.15);
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 16px;
            font-weight: 700;
            color: #22c55e;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid rgba(34,197,94,0.2);
        }

        .section-title i {
            font-size: 20px;
        }

        .steps-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .steps-list li {
            display: flex;
            gap: 12px;
            margin-bottom: 14px;
            color: #cbd5e1;
            font-size: 13px;
            line-height: 1.5;
        }

        .steps-list li i {
            color: #22c55e;
            font-size: 16px;
            margin-top: 2px;
        }

        .steps-list li:last-child {
            margin-bottom: 0;
        }

        .bank-items {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .bank-item {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px;
            background: rgba(255,255,255,0.03);
            border-radius: 16px;
            transition: all 0.3s ease;
        }

        .bank-item:hover {
            background: rgba(34,197,94,0.08);
            transform: translateX(5px);
        }

        .bank-icon {
            width: 52px;
            height: 52px;
            background: rgba(34,197,94,0.15);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            color: #22c55e;
        }

        .bank-info {
            flex: 1;
        }

        .bank-name {
            font-size: 16px;
            font-weight: 700;
            color: #f1f5f9;
            margin-bottom: 4px;
        }

        .bank-owner {
            font-size: 11px;
            color: #94a3b8;
            margin-bottom: 4px;
        }

        .bank-number {
            font-size: 18px;
            font-weight: 700;
            color: #22c55e;
            font-family: monospace;
            letter-spacing: 1px;
        }

        .nominal-box {
            background: linear-gradient(135deg, rgba(34,197,94,0.2), rgba(16,185,129,0.1));
            border-radius: 20px;
            padding: 24px;
            text-align: center;
            margin-bottom: 20px;
            border: 1px solid rgba(34,197,94,0.3);
        }

        .nominal-label {
            font-size: 12px;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        .nominal-amount {
            font-size: 36px;
            font-weight: 800;
            color: #22c55e;
            margin-bottom: 6px;
        }

        .nominal-terbilang {
            font-size: 12px;
            color: #94a3b8;
        }

        .alert-custom {
            background: rgba(34,197,94,0.1);
            border: 1px solid rgba(34,197,94,0.2);
            border-radius: 16px;
            padding: 14px 18px;
            margin-bottom: 20px;
            font-size: 13px;
            color: #4ade80;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-custom i {
            font-size: 18px;
        }

        .alert-danger {
            background: rgba(239,68,68,0.1);
            border-color: rgba(239,68,68,0.3);
            color: #f87171;
        }

        .alert-warning {
            background: rgba(245,158,11,0.1);
            border-color: rgba(245,158,11,0.3);
            color: #fbbf24;
        }

        .btn-submit {
            width: 100%;
            background: linear-gradient(135deg, #22c55e, #10b981);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 40px;
            font-weight: 700;
            font-size: 14px;
            transition: all 0.3s ease;
            margin-bottom: 16px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(34,197,94,0.4);
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: rgba(34,197,94,0.1);
            border: 1px solid rgba(34,197,94,0.3);
            color: #22c55e;
            padding: 12px 24px;
            border-radius: 40px;
            font-weight: 600;
            font-size: 13px;
            text-decoration: none;
            transition: all 0.3s ease;
            width: 100%;
        }

        .btn-back:hover {
            background: rgba(34,197,94,0.2);
            transform: translateY(-2px);
        }

        .btn-lanjut {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, #22c55e, #10b981);
            color: white;
            padding: 12px 28px;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-lanjut:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(34,197,94,0.3);
            color: white;
        }

        .status-card {
            text-align: center;
            padding: 40px 24px;
        }

        .status-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            font-size: 36px;
        }

        .status-waiting .status-icon {
            background: rgba(245,158,11,0.2);
            color: #fbbf24;
        }

        .status-success .status-icon {
            background: rgba(34,197,94,0.2);
            color: #4ade80;
        }

        .status-title {
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .status-waiting .status-title {
            color: #fbbf24;
        }

        .status-success .status-title {
            color: #4ade80;
        }

        .status-message {
            color: #94a3b8;
            font-size: 14px;
            margin-bottom: 24px;
        }

        @media (max-width: 576px) {
            .payment-body {
                padding: 20px;
            }
            .bank-item {
                flex-direction: column;
                text-align: center;
            }
            .nominal-amount {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>
    <div class="payment-container">
        <div class="payment-card">
            <div class="payment-header">
                <div class="icon">
                    <i class="bi bi-cash-coin"></i>
                </div>
                <h2>Pembayaran Uang Gedung</h2>
                <p>Universitas Mitra Pendidikan Nusantara</p>
            </div>

            <div class="payment-body">
                <!-- Info Mahasiswa -->
                <div class="info-mahasiswa">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="label">Nama Lengkap</div>
                            <div class="value"><?= htmlspecialchars($maba['nama'] ?? '-') ?></div>
                        </div>
                        <div class="col-md-6">
                            <div class="label">Program Studi</div>
                            <div class="value"><?= htmlspecialchars($maba['jurusan'] ?? '-') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Timer Batas Pembayaran -->
                <div class="timer-box">
                    <div class="label">Batas Akhir Pembayaran</div>
                    <div class="date">30 Maret 2026, 23:59 WIB</div>
                    <div class="sisa">Sisa waktu: <?= $sisa_hari ?> hari</div>
                </div>

                <?php if(!$bayar || $bayar['status_daftar_ulang'] == 'ditolak'): ?>
                    
                    <!-- PANDUAN PEMBAYARAN -->
                    <div class="section">
                        <div class="section-title">
                            <i class="bi bi-info-circle-fill"></i>
                            Panduan Pembayaran
                        </div>
                        <ul class="steps-list">
                            <li><i class="bi bi-1-circle-fill"></i> Transfer sesuai nominal ke rekening resmi universitas di bawah</li>
                            <li><i class="bi bi-2-circle-fill"></i> Simpan bukti transfer (screenshot/foto/scan) dengan jelas</li>
                            <li><i class="bi bi-3-circle-fill"></i> Setelah transfer berhasil, lanjutkan ke tahap Daftar Ulang</li>
                            <li><i class="bi bi-4-circle-fill"></i> Pada form daftar ulang, upload bukti pembayaran yang sudah disimpan</li>
                            <li><i class="bi bi-5-circle-fill"></i> Tunggu verifikasi dari admin (maksimal 1x24 jam)</li>
                            <li><i class="bi bi-6-circle-fill"></i> Setelah diverifikasi, status pendaftaran Anda akan berubah menjadi "Terdaftar"</li>
                        </ul>
                    </div>

                    <!-- REKENING BANK -->
                    <div class="section">
                        <div class="section-title">
                            <i class="bi bi-bank2"></i>
                            Rekening Resmi Universitas
                        </div>
                        <div class="bank-items">
                            <div class="bank-item">
                                <div class="bank-icon">
                                    <i class="bi bi-bank"></i>
                                </div>
                                <div class="bank-info">
                                    <div class="bank-name">Bank Central Asia (BCA)</div>
                                    <div class="bank-owner">a.n Yayasan Mitra Pendidikan Nusantara</div>
                                    <div class="bank-number">123 456 7890</div>
                                </div>
                            </div>
                            
                            <div class="bank-item">
                                <div class="bank-icon">
                                    <i class="bi bi-bank2"></i>
                                </div>
                                <div class="bank-info">
                                    <div class="bank-name">Bank Mandiri</div>
                                    <div class="bank-owner">a.n Universitas Mitra Pendidikan Nusantara</div>
                                    <div class="bank-number">987 654 3210</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- NOMINAL PEMBAYARAN -->
                    <div class="nominal-box">
                        <div class="nominal-label">Nominal yang Harus Ditransfer</div>
                        <div class="nominal-amount">Rp 5.000.000</div>
                        <div class="nominal-terbilang">Lima Juta Rupiah</div>
                    </div>

                    <!-- Alert Penting -->
                    <div class="alert-custom">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <span><strong>Penting!</strong> Transfer sesuai nominal yang tertera. Kelebihan/kekurangan pembayaran tidak dapat diproses.</span>
                    </div>
                    
                    <!-- Alert Cara Upload -->
                    <div class="alert-custom alert-warning">
                        <i class="bi bi-info-circle-fill"></i>
                        <span><strong>Informasi:</strong> Setelah melakukan transfer, silakan lanjut ke menu <strong>Daftar Ulang</strong> untuk mengunggah bukti pembayaran.</span>
                    </div>

                    <!-- Tombol Lanjut Daftar Ulang -->
                    <a href="daftarulang_maba.php" class="btn-submit" style="display: flex; align-items: center; justify-content: center; text-decoration: none;">
                        <i class="bi bi-pencil-square"></i> Lanjut ke Daftar Ulang
                    </a>

                    <?php if($bayar && $bayar['status_daftar_ulang'] == 'ditolak'): ?>
                        <div class="alert-custom alert-danger">
                            <i class="bi bi-x-circle-fill"></i>
                            <span>Bukti pembayaran Anda ditolak. Silakan upload ulang bukti yang valid pada form daftar ulang.</span>
                        </div>
                    <?php endif; ?>

                <?php elseif($bayar['status_daftar_ulang'] == 'menunggu'): ?>
                    
                    <!-- STATUS MENUNGGU -->
                    <div class="status-card status-waiting">
                        <div class="status-icon">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <h3 class="status-title">Menunggu Verifikasi</h3>
                        <p class="status-message">
                            Bukti pembayaran Anda sedang diverifikasi oleh admin.<br>
                            Proses verifikasi maksimal 1x24 jam.
                        </p>
                        <div class="alert-custom">
                            <i class="bi bi-info-circle"></i>
                            <span>Silakan cek secara berkala untuk melihat status verifikasi.</span>
                        </div>
                    </div>

                <?php elseif($bayar['status_daftar_ulang'] == 'diterima'): ?>
                    
                    <!-- STATUS DITERIMA -->
                    <div class="status-card status-success">
                        <div class="status-icon">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>
                        <h3 class="status-title">Pembayaran Diterima</h3>
                        <p class="status-message">
                            Terima kasih, pembayaran Anda telah diverifikasi dan dinyatakan valid.<br>
                            Status Anda telah terdaftar sebagai mahasiswa baru.
                        </p>
                        <a href="dashboard_maba.php" class="btn-lanjut">
                            <i class="bi bi-house-door"></i> Kembali ke Dashboard
                        </a>
                    </div>

                <?php endif; ?>

                <!-- TOMBOL KEMBALI -->
                <a href="dashboard_maba.php" class="btn-back">
                    <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</body>
</html>