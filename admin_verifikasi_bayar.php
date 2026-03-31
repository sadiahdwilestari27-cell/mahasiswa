<?php
session_start();
include "koneksi.php";

// Cek login admin
if (!isset($_SESSION['admin'])) {
    header("Location: login_admin.php");
    exit;
}

// Ambil data mahasiswa yang sudah upload bukti
$query = mysqli_query($koneksi, "
    SELECT id_maba, nama, jurusan, bukti_transfer, status_daftar_ulang, 
           tanggal_daftar_ulang, tanggal_transfer, nominal_bayar, bank_tujuan
    FROM calon_maba 
    WHERE bukti_transfer IS NOT NULL AND bukti_transfer != ''
    ORDER BY tanggal_daftar_ulang DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Verifikasi Pembayaran - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #0a0c15 0%, #0f172a 50%, #1a1e2f 100%);
            font-family: 'Inter', sans-serif;
        }
        .card {
            background: linear-gradient(135deg, rgba(15,23,42,0.95), rgba(26,30,47,0.95));
            border: 1px solid rgba(34,197,94,0.3);
            border-radius: 20px;
        }
        .table {
            color: #f1f5f9;
        }
        .table thead th {
            background: rgba(34,197,94,0.1);
            color: #22c55e;
            border-bottom: 1px solid rgba(34,197,94,0.3);
        }
        .btn-verif {
            background: linear-gradient(135deg, #22c55e, #10b981);
            color: white;
            border: none;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
        }
        .btn-tolak {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            border: none;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <h2 class="text-success mb-4">Verifikasi Bukti Pembayaran</h2>
        
        <div class="card p-4">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Jurusan</th>
                            <th>Bank Tujuan</th>
                            <th>Nominal</th>
                            <th>Tanggal Transfer</th>
                            <th>Bukti</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; while($row = mysqli_fetch_assoc($query)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= htmlspecialchars($row['jurusan']) ?></td>
                            <td><?= htmlspecialchars($row['bank_tujuan'] ?? '-') ?></td>
                            <td>Rp <?= number_format($row['nominal_bayar'] ?? 5000000, 0, ',', '.') ?></td>
                            <td><?= $row['tanggal_transfer'] ?? '-' ?></td>
                            <td>
                                <?php if(!empty($row['bukti_transfer'])): ?>
                                    <a href="uploads/bukti_bayar/<?= $row['bukti_transfer'] ?>" target="_blank" class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-eye"></i> Lihat
                                    </a>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge bg-warning text-dark">
                                    <?= strtoupper($row['status_daftar_ulang'] ?? 'menunggu') ?>
                                </span>
                            </td>
                            <td>
                                <form action="proses_verifikasi_bayar.php" method="POST" style="display: inline-block;">
                                    <input type="hidden" name="id_maba" value="<?= $row['id_maba'] ?>">
                                    <input type="hidden" name="status" value="diterima">
                                    <button type="submit" class="btn-verif" onclick="return confirm('Verifikasi pembayaran ini?')">
                                        <i class="bi bi-check-circle"></i> Terima
                                    </button>
                                </form>
                                <form action="proses_verifikasi_bayar.php" method="POST" style="display: inline-block;">
                                    <input type="hidden" name="id_maba" value="<?= $row['id_maba'] ?>">
                                    <input type="hidden" name="status" value="ditolak">
                                    <button type="submit" class="btn-tolak" onclick="return confirm('Tolak pembayaran ini?')">
                                        <i class="bi bi-x-circle"></i> Tolak
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>