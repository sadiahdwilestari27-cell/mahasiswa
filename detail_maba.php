<?php
include "koneksi.php";

if (!isset($_GET['id'])) exit;

$id = intval($_GET['id']);
$q = mysqli_query($koneksi, "SELECT * FROM calon_maba WHERE id_maba = $id");
$maba = mysqli_fetch_assoc($q);

if (!$maba){
    echo "Data tidak ditemukan";
    exit;
}

// Tentukan warna status
$status_color = '';
$status_icon = '';
switch($maba['status']) {
    case 'pending':
        $status_color = '#f59e0b';
        $status_icon = 'bi bi-hourglass-split';
        break;
    case 'diterima':
        $status_color = '#22c55e';
        $status_icon = 'bi bi-check-circle-fill';
        break;
    case 'ditolak':
        $status_color = '#ef4444';
        $status_icon = 'bi bi-x-circle-fill';
        break;
    default:
        $status_color = '#64748b';
        $status_icon = 'bi bi-question-circle';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Calon Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0a0c15 0%, #0f172a 50%, #1a1e2f 100%);
            color: #f1f5f9;
            padding: 0;
            margin: 0;
        }

        /* Detail Content Styling */
        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .detail-card {
            background: linear-gradient(135deg, rgba(15,23,42,0.95), rgba(26,30,47,0.95));
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 20px;
            border: 1px solid rgba(34,197,94,0.2);
            transition: all 0.3s ease;
        }

        .detail-card:hover {
            border-color: rgba(34,197,94,0.4);
            transform: translateY(-2px);
        }

        .detail-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #22c55e;
            font-weight: 600;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
            border-bottom: 1px solid rgba(34,197,94,0.2);
            padding-bottom: 8px;
        }

        .detail-label i {
            font-size: 1rem;
        }

        .detail-value {
            font-size: 0.9rem;
            font-weight: 500;
            color: #f1f5f9;
            word-break: break-word;
            line-height: 1.5;
            margin-bottom: 12px;
        }

        .detail-row {
            margin-bottom: 16px;
            padding: 8px 0;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-row-label {
            font-size: 0.7rem;
            color: #94a3b8;
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .detail-row-label i {
            font-size: 0.7rem;
            color: #22c55e;
        }

        .detail-row-value {
            font-size: 0.9rem;
            font-weight: 500;
            color: #f1f5f9;
            padding-left: 20px;
        }

        /* Photo Container */
        .photo-container {
            text-align: center;
            margin-bottom: 20px;
        }

        .photo-preview {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid rgba(34,197,94,0.4);
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
            transition: all 0.3s ease;
        }

        .photo-preview:hover {
            transform: scale(1.05);
            border-color: #22c55e;
        }

        .photo-placeholder {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(34,197,94,0.1), rgba(16,185,129,0.05));
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            border: 2px dashed rgba(34,197,94,0.3);
        }

        .photo-placeholder i {
            font-size: 3rem;
            color: #22c55e;
            opacity: 0.5;
        }

        /* Status Badge */
        .status-badge-large {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 20px;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 10px;
        }

        .status-pending {
            background: linear-gradient(135deg, rgba(245,158,11,0.2), rgba(245,158,11,0.1));
            color: #fbbf24;
            border: 1px solid rgba(245,158,11,0.3);
        }

        .status-diterima {
            background: linear-gradient(135deg, rgba(34,197,94,0.2), rgba(16,185,129,0.1));
            color: #4ade80;
            border: 1px solid rgba(34,197,94,0.3);
        }

        .status-ditolak {
            background: linear-gradient(135deg, rgba(239,68,68,0.2), rgba(239,68,68,0.1));
            color: #f87171;
            border: 1px solid rgba(239,68,68,0.3);
        }

        /* File Items */
        .file-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            background: rgba(34,197,94,0.05);
            border-radius: 12px;
            margin-bottom: 10px;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }

        .file-item:hover {
            background: rgba(34,197,94,0.12);
            border-left-color: #22c55e;
            transform: translateX(5px);
        }

        .file-icon {
            width: 40px;
            height: 40px;
            background: rgba(34,197,94,0.15);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: #22c55e;
        }

        .file-info {
            flex: 1;
        }

        .file-name {
            font-size: 0.8rem;
            font-weight: 600;
            color: #f1f5f9;
            margin-bottom: 2px;
        }

        .file-status {
            font-size: 0.65rem;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px 8px;
            border-radius: 20px;
            background: rgba(34,197,94,0.15);
            color: #4ade80;
        }

        .file-status.missing {
            background: rgba(239,68,68,0.15);
            color: #f87171;
        }

        .file-link {
            color: #22c55e;
            text-decoration: none;
            font-size: 0.75rem;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: all 0.3s ease;
        }

        .file-link:hover {
            color: #4ade80;
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .detail-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            .detail-card {
                padding: 15px;
            }
            
            .photo-preview, .photo-placeholder {
                width: 120px;
                height: 120px;
            }
        }
    </style>
</head>
<body>

<div class="detail-grid">
    <!-- KOLOM KIRI - BIODATA -->
    <div class="detail-card">
        <div class="detail-label">
            <i class="bi bi-person-badge-fill"></i> BIODATA MAHASISWA
        </div>
        
        <div class="detail-row">
            <div class="detail-row-label">
                <i class="bi bi-person-fill"></i> Nama Lengkap
            </div>
            <div class="detail-row-value"><?= htmlspecialchars($maba['nama']) ?></div>
        </div>
        
        <div class="detail-row">
            <div class="detail-row-label">
                <i class="bi bi-envelope-fill"></i> Email
            </div>
            <div class="detail-row-value"><?= htmlspecialchars($maba['email']) ?></div>
        </div>
        
        <div class="detail-row">
            <div class="detail-row-label">
                <i class="bi bi-person-circle"></i> Username
            </div>
            <div class="detail-row-value"><?= htmlspecialchars($maba['username']) ?></div>
        </div>
        
        <div class="detail-row">
            <div class="detail-row-label">
                <i class="bi bi-credit-card"></i> NIK
            </div>
            <div class="detail-row-value"><?= htmlspecialchars($maba['nik']) ?></div>
        </div>
        
        <div class="detail-row">
            <div class="detail-row-label">
                <i class="bi bi-gender-ambiguous"></i> Jenis Kelamin
            </div>
            <div class="detail-row-value"><?= $maba['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan' ?></div>
        </div>
        
        <div class="detail-row">
            <div class="detail-row-label">
                <i class="bi bi-geo-alt-fill"></i> Tempat, Tanggal Lahir
            </div>
            <div class="detail-row-value"><?= htmlspecialchars($maba['tempat_lahir']) ?>, <?= htmlspecialchars($maba['tanggal_lahir']) ?></div>
        </div>
        
        <div class="detail-row">
            <div class="detail-row-label">
                <i class="bi bi-globe"></i> Kewarganegaraan
            </div>
            <div class="detail-row-value"><?= $maba['kewarganegaraan'] ?: 'Indonesia' ?></div>
        </div>
        
        <div class="detail-row">
            <div class="detail-row-label">
                <i class="bi bi-building"></i> Agama
            </div>
            <div class="detail-row-value"><?= $maba['agama'] ?: '-' ?></div>
        </div>
        
        <div class="detail-row">
            <div class="detail-row-label">
                <i class="bi bi-house-door-fill"></i> Alamat
            </div>
            <div class="detail-row-value"><?= nl2br(htmlspecialchars($maba['alamat'])) ?></div>
        </div>
        
        <div class="detail-row">
            <div class="detail-row-label">
                <i class="bi bi-backpack-fill"></i> Asal Sekolah
            </div>
            <div class="detail-row-value"><?= htmlspecialchars($maba['asal_sekolah']) ?></div>
        </div>
        
        <div class="detail-row">
            <div class="detail-row-label">
                <i class="bi bi-mortarboard-fill"></i> Jurusan Pilihan
            </div>
            <div class="detail-row-value"><?= htmlspecialchars($maba['jurusan']) ?></div>
        </div>
        
        <div class="detail-row">
            <div class="detail-row-label">
                <i class="bi bi-calendar3"></i> Tanggal Pendaftaran
            </div>
            <div class="detail-row-value"><?= date('d F Y', strtotime($maba['tanggal_daftar'])) ?></div>
        </div>
        
        <div class="detail-row">
            <div class="detail-row-label">
                <i class="bi bi-tag-fill"></i> Status Pendaftaran
            </div>
            <div class="detail-row-value">
                <span class="status-badge-large status-<?= $maba['status'] ?>">
                    <i class="<?= $status_icon ?>"></i>
                    <?= strtoupper($maba['status']) ?>
                </span>
            </div>
        </div>
    </div>
    
    <!-- KOLOM KANAN - FOTO & DOKUMEN -->
    <div class="detail-card">
        <div class="detail-label">
            <i class="bi bi-camera-fill"></i> FOTO PROFIL
        </div>
        
        <div class="photo-container">
            <?php if(!empty($maba['foto']) && file_exists("uploads/foto/" . $maba['foto'])): ?>
                <img src="uploads/foto/<?= htmlspecialchars($maba['foto']) ?>?t=<?= time() ?>" class="photo-preview" alt="Foto Profil">
            <?php else: ?>
                <div class="photo-placeholder">
                    <i class="bi bi-person-circle"></i>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="detail-label" style="margin-top: 20px;">
            <i class="bi bi-folder2-open"></i> DOKUMEN PENDUKUNG
        </div>
        
        <!-- Ijazah -->
        <div class="file-item">
            <div class="file-icon">
                <i class="bi bi-filetype-pdf"></i>
            </div>
            <div class="file-info">
                <div class="file-name">Ijazah / Surat Keterangan Lulus</div>
                <?php if(!empty($maba['ijazah_pdf']) && file_exists("uploads/ijazah/" . $maba['ijazah_pdf'])): ?>
                    <a href="uploads/ijazah/<?= htmlspecialchars($maba['ijazah_pdf']) ?>" target="_blank" class="file-link">
                        <i class="bi bi-eye-fill"></i> Lihat Dokumen
                    </a>
                    <span class="file-status"><i class="bi bi-check-circle-fill"></i> Tersedia</span>
                <?php else: ?>
                    <span class="file-status missing"><i class="bi bi-clock-fill"></i> Belum diupload</span>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Kartu Keluarga -->
        <div class="file-item">
            <div class="file-icon">
                <i class="bi bi-filetype-pdf"></i>
            </div>
            <div class="file-info">
                <div class="file-name">Kartu Keluarga (KK)</div>
                <?php if(!empty($maba['kartu_keluarga']) && file_exists("uploads/kk/" . $maba['kartu_keluarga'])): ?>
                    <a href="uploads/kk/<?= htmlspecialchars($maba['kartu_keluarga']) ?>" target="_blank" class="file-link">
                        <i class="bi bi-eye-fill"></i> Lihat Dokumen
                    </a>
                    <span class="file-status"><i class="bi bi-check-circle-fill"></i> Tersedia</span>
                <?php else: ?>
                    <span class="file-status missing"><i class="bi bi-clock-fill"></i> Belum diupload</span>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Akte Kelahiran -->
        <div class="file-item">
            <div class="file-icon">
                <i class="bi bi-filetype-pdf"></i>
            </div>
            <div class="file-info">
                <div class="file-name">Akte Kelahiran</div>
                <?php if(!empty($maba['akte_kelahiran']) && file_exists("uploads/akte/" . $maba['akte_kelahiran'])): ?>
                    <a href="uploads/akte/<?= htmlspecialchars($maba['akte_kelahiran']) ?>" target="_blank" class="file-link">
                        <i class="bi bi-eye-fill"></i> Lihat Dokumen
                    </a>
                    <span class="file-status"><i class="bi bi-check-circle-fill"></i> Tersedia</span>
                <?php else: ?>
                    <span class="file-status missing"><i class="bi bi-clock-fill"></i> Belum diupload</span>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- KTP / Kartu Pelajar -->
        <div class="file-item">
            <div class="file-icon">
                <i class="bi bi-filetype-pdf"></i>
            </div>
            <div class="file-info">
                <div class="file-name">KTP / Kartu Pelajar</div>
                <?php if(!empty($maba['kartu_pelajar_ktp']) && file_exists("uploads/ktp/" . $maba['kartu_pelajar_ktp'])): ?>
                    <a href="uploads/ktp/<?= htmlspecialchars($maba['kartu_pelajar_ktp']) ?>" target="_blank" class="file-link">
                        <i class="bi bi-eye-fill"></i> Lihat Dokumen
                    </a>
                    <span class="file-status"><i class="bi bi-check-circle-fill"></i> Tersedia</span>
                <?php else: ?>
                    <span class="file-status missing"><i class="bi bi-clock-fill"></i> Belum diupload</span>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Pas Foto (opsional) -->
        <?php if(!empty($maba['pas_foto']) && file_exists("uploads/pas_foto/" . $maba['pas_foto'])): ?>
        <div class="file-item">
            <div class="file-icon">
                <i class="bi bi-image-fill"></i>
            </div>
            <div class="file-info">
                <div class="file-name">Pas Foto</div>
                <a href="uploads/pas_foto/<?= htmlspecialchars($maba['pas_foto']) ?>" target="_blank" class="file-link">
                    <i class="bi bi-eye-fill"></i> Lihat Foto
                </a>
                <span class="file-status"><i class="bi bi-check-circle-fill"></i> Tersedia</span>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
// Fungsi untuk menutup modal (dipanggil dari parent)
function closeModal() {
    if (window.parent && window.parent.closeModal) {
        window.parent.closeModal();
    }
}
</script>

</body>
</html>