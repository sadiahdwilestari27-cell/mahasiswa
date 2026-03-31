<?php
include "koneksi.php";
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $nik = str_replace(' ', '', $_POST['nik']);
    $nik = mysqli_real_escape_string($koneksi, $nik);
    $jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
    $tempat_lahir = mysqli_real_escape_string($koneksi, $_POST['tempat_lahir']);
    $tanggal_lahir = $_POST['tanggal_lahir_tahun'] . '-' . $_POST['tanggal_lahir_bulan'] . '-' . $_POST['tanggal_lahir_hari'];
    $tanggal_lahir = mysqli_real_escape_string($koneksi, $tanggal_lahir);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $asal_sekolah = mysqli_real_escape_string($koneksi, $_POST['asal_sekolah']);
    $jurusan = mysqli_real_escape_string($koneksi, $_POST['jurusan']);
    $kewarganegaraan = mysqli_real_escape_string($koneksi, $_POST['kewarganegaraan']);
    $agama = mysqli_real_escape_string($koneksi, $_POST['agama']);

    $check_email = mysqli_query($koneksi, "SELECT * FROM calon_maba WHERE email='$email'");
    if (mysqli_num_rows($check_email) > 0) {
        $_SESSION['popup'] = [
            'type' => 'error',
            'title' => 'Email Sudah Terdaftar',
            'message' => 'Silakan gunakan email lain untuk melanjutkan pendaftaran.'
        ];
        header("Location: Pendaftaran_User.php");
        exit;
    } else {
        $username = strtok($email, '@');
        $password = substr(md5(rand()), 0, 8);
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO calon_maba (
            nama, kewarganegaraan, nik, jenis_kelamin, tempat_lahir, tanggal_lahir, alamat,
            asal_sekolah, jurusan, email, username, password_hash, agama, status
        ) VALUES (
            '$nama', '$kewarganegaraan', '$nik', '$jenis_kelamin', '$tempat_lahir', '$tanggal_lahir',
            '$alamat', '$asal_sekolah', '$jurusan', '$email', '$username', '$password_hash', '$agama', 'pending'
        )";

        if (mysqli_query($koneksi, $query)) {
            $id_maba = mysqli_insert_id($koneksi);
            $result = mysqli_query($koneksi, "SELECT * FROM calon_maba WHERE id_maba='$id_maba'");
            $row = mysqli_fetch_assoc($result);

            $_SESSION['daftar_success'] = true;
            $_SESSION['daftar_data'] = $row;
            $_SESSION['daftar_data']['password'] = $password;

            header("Location: daftar_success.php");
            exit();
        } else {
            $_SESSION['popup'] = [
                'type' => 'error',
                'title' => 'Gagal Mendaftar',
                'message' => 'Terjadi kesalahan saat menyimpan data. Silakan coba lagi.'
            ];
            header("Location: Pendaftaran_User.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Formulir Pendaftaran - Universitas Mitra Pendidikan Nusantara</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<style>
/* ===== STYLING HIJAU GELAP KEREN ===== */
:root {
  --primary-color: #0f172a;
  --primary-dark: #0a0c15;
  --secondary-color: #14532d;
  --accent-color: #22c55e;
  --accent-dark: #16a34a;
  --accent-light: #4ade80;
  --text-light: #f1f5f9;
  --text-gray: #94a3b8;
}

body {
  font-family: 'Inter', sans-serif;
  background: linear-gradient(135deg, #0a0c15 0%, #0f172a 50%, #1a1e2f 100%);
  min-height: 100vh;
  padding: 40px 0;
  position: relative;
}

body::before {
  content: '';
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: radial-gradient(circle at 20% 50%, rgba(34,197,94,0.08) 0%, transparent 50%),
              radial-gradient(circle at 80% 80%, rgba(16,185,129,0.08) 0%, transparent 50%);
  pointer-events: none;
  z-index: 0;
}

.register-container {
  max-width: 900px;
  margin: 0 auto;
  position: relative;
  z-index: 1;
}

.register-card {
  background: linear-gradient(135deg, rgba(15,23,42,0.95), rgba(26,30,47,0.95));
  backdrop-filter: blur(10px);
  border-radius: 28px;
  box-shadow: 0 25px 50px rgba(0, 0, 0, 0.4);
  overflow: hidden;
  margin-bottom: 30px;
  border: 1px solid rgba(34,197,94,0.3);
  transition: all 0.3s ease;
}

.register-card:hover {
  border-color: rgba(34,197,94,0.5);
  box-shadow: 0 30px 60px rgba(34,197,94,0.1);
}

.register-header {
  background: linear-gradient(135deg, #14532d, #1b5e20);
  color: white;
  padding: 2rem;
  text-align: center;
  border-bottom: 1px solid rgba(255,255,255,0.1);
}

.register-title {
  font-weight: 900;
  margin-bottom: 0.5rem;
  font-size: 1.8rem;
}

.register-header p {
  opacity: 0.9;
  font-size: 0.9rem;
}

.register-body {
  padding: 2.5rem;
}

.form-label {
  font-weight: 600;
  color: #22c55e;
  margin-bottom: 0.5rem;
  font-size: 0.85rem;
  letter-spacing: 0.3px;
}

.form-control, .form-select {
  border-radius: 12px;
  padding: 0.75rem 1rem;
  border: 1px solid rgba(34,197,94,0.3);
  background: rgba(34,197,94,0.08);
  color: #f1f5f9;
  transition: all 0.3s ease;
}

.form-control:focus, .form-select:focus {
  border-color: #22c55e;
  box-shadow: 0 0 0 3px rgba(34,197,94,0.2);
  background: rgba(34,197,94,0.15);
  color: #f1f5f9;
}

.form-control::placeholder {
  color: #64748b;
}

/* ===== FIX AUTOCOMPLETE ===== */
input:-webkit-autofill,
input:-webkit-autofill:hover,
input:-webkit-autofill:focus,
input:-webkit-autofill:active {
  -webkit-box-shadow: 0 0 0px 1000px #0f172a inset !important;
  -webkit-text-fill-color: #f1f5f9 !important;
  caret-color: #22c55e;
}

/* ===== SELECT DROPDOWN ===== */
select.form-select {
  background-color: #0f172a !important;
  background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%2322c55e' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
  background-repeat: no-repeat;
  background-position: right 1rem center;
  background-size: 16px 12px;
  color: #f1f5f9 !important;
  cursor: pointer;
}

select.form-select option {
  background-color: #0f172a !important;
  color: #f1f5f9 !important;
  padding: 12px;
}

select.form-select option:checked {
  background: linear-gradient(135deg, #22c55e, #10b981) !important;
  color: white !important;
}

/* ===== INPUT TANGGAL TERPISAH ===== */
.date-group {
  display: flex;
  gap: 10px;
}

.date-group .form-select {
  flex: 1;
  text-align: center;
}

.btn-submit {
  background: linear-gradient(135deg, #22c55e, #10b981);
  color: white;
  font-weight: 700;
  padding: 1rem 2rem;
  border-radius: 40px;
  border: none;
  width: 100%;
  font-size: 1.1rem;
  transition: all 0.3s ease;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
}

.btn-submit:hover {
  transform: translateY(-2px);
  box-shadow: 0 12px 30px rgba(34,197,94,0.4);
}

.back-home {
  text-decoration: none;
  color: #22c55e;
  font-weight: 600;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  transition: all 0.3s ease;
  background: rgba(34,197,94,0.1);
  padding: 8px 20px;
  border-radius: 40px;
  border: 1px solid rgba(34,197,94,0.3);
  margin-bottom: 20px;
}

.back-home:hover {
  color: #4ade80;
  transform: translateX(-5px);
  background: rgba(34,197,94,0.2);
}

/* ===== STEP INDICATOR ===== */
.step-indicator {
  display: flex;
  justify-content: space-between;
  margin-bottom: 2rem;
  position: relative;
}

.step-indicator::before {
  content: '';
  position: absolute;
  top: 22px;
  left: 0;
  right: 0;
  height: 3px;
  background: rgba(34,197,94,0.2);
  z-index: 1;
}

.step {
  display: flex;
  flex-direction: column;
  align-items: center;
  position: relative;
  z-index: 2;
  cursor: pointer;
  transition: all 0.3s ease;
}

.step:hover {
  transform: translateY(-3px);
}

.step-circle {
  width: 48px;
  height: 48px;
  border-radius: 50%;
  background: rgba(34,197,94,0.15);
  border: 2px solid rgba(34,197,94,0.3);
  color: #94a3b8;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  font-size: 1.2rem;
  margin-bottom: 0.5rem;
  transition: all 0.3s ease;
}

.step.active .step-circle {
  background: linear-gradient(135deg, #22c55e, #10b981);
  border-color: transparent;
  color: white;
  box-shadow: 0 5px 15px rgba(34,197,94,0.3);
}

.step.completed .step-circle {
  background: rgba(34,197,94,0.2);
  border-color: #22c55e;
  color: #22c55e;
}

.step.completed .step-circle::after {
  content: '✓';
  font-size: 1rem;
}

.step-label {
  font-size: 0.8rem;
  font-weight: 600;
  color: #94a3b8;
}

.step.active .step-label {
  color: #22c55e;
}

.step.completed .step-label {
  color: #22c55e;
}

/* ===== FORM SECTION ===== */
.form-section {
  display: none;
  animation: fadeIn 0.4s ease;
}

.form-section.active-section {
  display: block;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}

.section-title {
  color: #22c55e;
  font-weight: 800;
  margin-bottom: 1.5rem;
  font-size: 1.3rem;
  display: flex;
  align-items: center;
  gap: 10px;
}

.nav-buttons {
  display: flex;
  justify-content: space-between;
  margin-top: 2rem;
  gap: 1rem;
}

.btn-nav {
  background: rgba(34,197,94,0.15);
  border: 1px solid rgba(34,197,94,0.3);
  color: #22c55e;
  padding: 0.75rem 1.5rem;
  border-radius: 40px;
  font-weight: 600;
  transition: all 0.3s ease;
  display: inline-flex;
  align-items: center;
  gap: 8px;
}

.btn-nav:hover {
  background: rgba(34,197,94,0.25);
  transform: translateY(-2px);
  color: #4ade80;
}

.btn-submit-section {
  background: linear-gradient(135deg, #22c55e, #10b981);
  color: white;
  font-weight: 700;
  padding: 0.75rem 1.5rem;
  border-radius: 40px;
  border: none;
  transition: all 0.3s ease;
  display: inline-flex;
  align-items: center;
  gap: 8px;
}

.btn-submit-section:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(34,197,94,0.4);
}

.info-box {
  background: rgba(34,197,94,0.08);
  border-left: 4px solid #22c55e;
  padding: 1rem;
  border-radius: 12px;
  margin-bottom: 1.5rem;
  color: #94a3b8;
}

.required::after {
  content: " *";
  color: #ef4444;
}

.form-control.is-invalid {
  border-color: #ef4444;
}

.invalid-feedback {
  display: none;
  color: #ef4444;
  font-size: 0.75rem;
  margin-top: 0.25rem;
}

hr {
  border-color: rgba(34,197,94,0.2);
  margin: 1.5rem 0;
}

.text-muted {
  color: #64748b !important;
}

/* ===== POPUP ===== */
.popup-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.7);
  backdrop-filter: blur(8px);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 9999;
  opacity: 0;
  pointer-events: none;
  transition: 0.35s ease;
}

.popup-overlay.show {
  opacity: 1;
  pointer-events: auto;
}

.popup-box {
  min-width: 340px;
  max-width: 440px;
  border-radius: 28px;
  padding: 32px 28px;
  text-align: center;
  color: white;
  transform: translateY(-40px) scale(0.92);
  opacity: 0;
  transition: 0.45s cubic-bezier(0.34, 1.56, 0.64, 1);
  box-shadow: 0 30px 70px rgba(0, 0, 0, 0.5);
  border: 1px solid rgba(255,255,255,0.2);
}

.popup-overlay.show .popup-box {
  transform: translateY(0) scale(1);
  opacity: 1;
}

.popup-success {
  background: linear-gradient(135deg, #14532d, #1b5e20);
}

.popup-error {
  background: linear-gradient(135deg, #7c0a02, #dc3545);
}

.popup-warning {
  background: linear-gradient(135deg, #14532d, #2e7d32);
}

.popup-icon {
  font-size: 64px;
  margin-bottom: 14px;
  animation: popIcon 0.6s ease;
}

@keyframes popIcon {
  0% { transform: scale(0.3); opacity: 0; }
  70% { transform: scale(1.15); }
  100% { transform: scale(1); }
}

.popup-title {
  font-weight: 800;
  font-size: 1.3rem;
  margin-bottom: 8px;
}

.popup-message {
  font-size: 0.9rem;
  opacity: 0.9;
}

.popup-btn {
  margin-top: 20px;
  background: white;
  color: #14532d;
  border: none;
  padding: 10px 26px;
  border-radius: 40px;
  font-weight: 700;
  transition: all 0.2s ease;
}

.popup-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(255,255,255,0.3);
}

#popupBtnCancel {
  background: rgba(255,255,255,0.2);
  color: white;
}

/* Responsive */
@media (max-width: 768px) {
  .register-body {
    padding: 1.5rem;
  }
  .register-title {
    font-size: 1.4rem;
  }
  .step-circle {
    width: 36px;
    height: 36px;
    font-size: 0.9rem;
  }
  .step-indicator::before {
    top: 18px;
  }
  .step-label {
    font-size: 0.65rem;
  }
  .date-group {
    flex-wrap: wrap;
  }
  .nav-buttons {
    flex-direction: column;
  }
  .btn-nav, .btn-submit-section {
    justify-content: center;
  }
}
</style>
</head>
<body>

<div class="container register-container">
  <a href="dashboard_utama.php" class="back-home mb-4 d-inline-block"><i class="bi bi-arrow-left"></i> Kembali ke Beranda</a>
  <div class="register-card">
    <div class="register-header">
      <h1 class="register-title">Formulir Pendaftaran Mahasiswa Baru</h1>
      <p>Universitas Mitra Pendidikan Nusantara - Tahun Akademik 2024/2025</p>
    </div>
    <div class="register-body">
      <div class="info-box"><p><i class="bi bi-info-circle me-2"></i>Harap isi semua kolom yang bertanda (*).</p></div>
      
      <!-- STEP INDICATOR -->
      <div class="step-indicator">
        <div class="step" data-step="1" onclick="goToStep(1)">
          <div class="step-circle">1</div>
          <div class="step-label">Data Diri</div>
        </div>
        <div class="step" data-step="2" onclick="goToStep(2)">
          <div class="step-circle">2</div>
          <div class="step-label">Pendidikan</div>
        </div>
        <div class="step" data-step="3" onclick="goToStep(3)">
          <div class="step-circle">3</div>
          <div class="step-label">Program Studi</div>
        </div>
      </div>

      <form action="" method="POST" id="registrationForm">
        <!-- SECTION 1: DATA DIRI -->
        <div id="step1" class="form-section active-section">
          <h4 class="section-title"><i class="bi bi-person-circle me-2"></i>Data Pribadi Calon Mahasiswa</h4>
          <div class="row g-3 mb-4">
            <div class="col-md-6">
              <label class="form-label required">Nama Lengkap</label>
              <input type="text" class="form-control" name="nama" required placeholder="Masukkan nama lengkap">
            </div>
            <div class="col-md-6">
              <label class="form-label required">Kewarganegaraan</label>
              <select class="form-select" name="kewarganegaraan" required>
                <option value="">Pilih Kewarganegaraan</option>
                <option value="WNI">WNI</option>
                <option value="WNA">WNA</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label required">NIK</label>
              <input type="text" class="form-control" name="nik" id="nik" required placeholder="16 digit NIK" maxlength="19">
              <small class="text-muted">Contoh: 3275 0101 0101 0001</small>
              <div class="invalid-feedback" id="nik-error">NIK harus 16 digit angka</div>
            </div>
            <div class="col-md-6">
              <label class="form-label required">Email</label>
              <input type="email" class="form-control" name="email" required placeholder="nama@gmail.com">
            </div>
            <div class="col-md-6">
              <label class="form-label required">Jenis Kelamin</label>
              <select class="form-select" name="jenis_kelamin" required>
                <option value="">Pilih</option>
                <option value="L">Laki-laki</option>
                <option value="P">Perempuan</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label required">Tempat Lahir</label>
              <input type="text" class="form-control" name="tempat_lahir" required placeholder="Kota lahir">
            </div>
            <div class="col-md-12">
              <label class="form-label required">Tanggal Lahir</label>
              <div class="date-group">
                <select class="form-select" name="tanggal_lahir_hari" id="tanggal_hari" required>
                  <option value="">Tanggal</option>
                  <?php for($i=1; $i<=31; $i++): ?>
                    <option value="<?= str_pad($i,2,'0',STR_PAD_LEFT) ?>"><?= $i ?></option>
                  <?php endfor; ?>
                </select>
                <select class="form-select" name="tanggal_lahir_bulan" id="tanggal_bulan" required>
                  <option value="">Bulan</option>
                  <option value="01">Januari</option>
                  <option value="02">Februari</option>
                  <option value="03">Maret</option>
                  <option value="04">April</option>
                  <option value="05">Mei</option>
                  <option value="06">Juni</option>
                  <option value="07">Juli</option>
                  <option value="08">Agustus</option>
                  <option value="09">September</option>
                  <option value="10">Oktober</option>
                  <option value="11">November</option>
                  <option value="12">Desember</option>
                </select>
                <select class="form-select" name="tanggal_lahir_tahun" id="tanggal_tahun" required>
                  <option value="">Tahun</option>
                  <?php for($i=date('Y'); $i>=1950; $i--): ?>
                    <option value="<?= $i ?>"><?= $i ?></option>
                  <?php endfor; ?>
                </select>
              </div>
              <small class="text-muted">Contoh: 15 Januari 2000</small>
            </div>
            <div class="col-md-6">
              <label class="form-label required">Agama</label>
              <select class="form-select" name="agama" required>
                <option value="">Pilih Agama</option>
                <option value="Islam">Islam</option>
                <option value="Kristen">Kristen</option>
                <option value="Katolik">Katolik</option>
                <option value="Hindu">Hindu</option>
                <option value="Buddha">Buddha</option>
                <option value="Konghucu">Konghucu</option>
              </select>
            </div>
            <div class="col-12">
              <label class="form-label required">Alamat Lengkap</label>
              <textarea class="form-control" name="alamat" rows="3" required placeholder="Alamat lengkap"></textarea>
            </div>
          </div>
          <div class="nav-buttons">
            <div></div>
            <button type="button" class="btn-nav btn-nav-next" onclick="nextStep()">
              Selanjutnya <i class="bi bi-arrow-right"></i>
            </button>
          </div>
        </div>

        <!-- SECTION 2: PENDIDIKAN -->
        <div id="step2" class="form-section">
          <h4 class="section-title"><i class="bi bi-mortarboard me-2"></i>Data Pendidikan</h4>
          <div class="row g-3 mb-4">
            <div class="col-md-12">
              <label class="form-label required">Asal Sekolah</label>
              <input type="text" class="form-control" name="asal_sekolah" required placeholder="Nama sekolah">
            </div>
          </div>
          <div class="nav-buttons">
            <button type="button" class="btn-nav btn-nav-prev" onclick="prevStep()">
              <i class="bi bi-arrow-left"></i> Sebelumnya
            </button>
            <button type="button" class="btn-nav btn-nav-next" onclick="nextStep()">
              Selanjutnya <i class="bi bi-arrow-right"></i>
            </button>
          </div>
        </div>

        <!-- SECTION 3: PROGRAM STUDI -->
        <div id="step3" class="form-section">
          <h4 class="section-title"><i class="bi bi-book me-2"></i>Pilih Program Studi</h4>
          <div class="row g-3 mb-4">
            <div class="col-md-12">
              <label class="form-label required">Program Studi</label>
              <select class="form-select" name="jurusan" required>
                <option value="">Pilih Program Studi</option>
                <option value="Teknik Informatika">Teknik Informatika</option>
                <option value="Sistem Informasi">Sistem Informasi</option>
                <option value="Manajemen">Manajemen</option>
                <option value="Akuntansi">Akuntansi</option>
                <option value="Hukum">Hukum</option>
                <option value="Kedokteran">Kedokteran</option>
              </select>
            </div>
          </div>
          
          <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" required id="agreeTerms" style="border-color: #22c55e;">
            <label class="form-check-label" for="agreeTerms" style="color: #94a3b8;">Saya menyatakan data yang saya berikan benar.</label>
          </div>
          
          <div class="nav-buttons">
            <button type="button" class="btn-nav btn-nav-prev" onclick="prevStep()">
              <i class="bi bi-arrow-left"></i> Sebelumnya
            </button>
            <button type="submit" class="btn-submit-section">
              <i class="bi bi-send-check"></i> Kirim Pendaftaran
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <div class="text-center text-muted mt-3">
    <small><i class="bi bi-shield-check me-1"></i>Data Anda aman dan terlindungi.</small>
  </div>
</div>

<!-- ===== POPUP ===== -->
<div class="popup-overlay" id="popupOverlay">
  <div class="popup-box" id="popupBox">
    <div class="popup-icon" id="popupIcon"></div>
    <div class="popup-title" id="popupTitle"></div>
    <div class="popup-message" id="popupMessage"></div>
    <div style="margin-top:20px; display:flex; justify-content:center; gap:10px;">
      <button class="popup-btn" id="popupBtnCancel" style="background:rgba(255,255,255,0.2); color:white;">Batal</button>
      <button class="popup-btn" id="popupBtnOk">Oke</button>
    </div>
  </div>
</div>

<script>
let currentStep = 1;
const totalSteps = 3;

function updateStepIndicator() {
  for (let i = 1; i <= totalSteps; i++) {
    const stepElement = document.querySelector(`.step[data-step="${i}"]`);
    const circle = stepElement.querySelector('.step-circle');
    
    if (i < currentStep) {
      stepElement.classList.add('completed');
      stepElement.classList.remove('active');
      circle.innerHTML = '✓';
    } else if (i === currentStep) {
      stepElement.classList.add('active');
      stepElement.classList.remove('completed');
      circle.innerHTML = i;
    } else {
      stepElement.classList.remove('active', 'completed');
      circle.innerHTML = i;
    }
  }
}

function showStep() {
  for (let i = 1; i <= totalSteps; i++) {
    const section = document.getElementById(`step${i}`);
    if (section) section.classList.remove('active-section');
  }
  const activeSection = document.getElementById(`step${currentStep}`);
  if (activeSection) activeSection.classList.add('active-section');
  updateStepIndicator();
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function nextStep() {
  if (currentStep === 1) {
    const nama = document.querySelector('input[name="nama"]').value.trim();
    const email = document.querySelector('input[name="email"]').value.trim();
    const nik = document.getElementById('nik').value.trim();
    const tempatLahir = document.querySelector('input[name="tempat_lahir"]').value.trim();
    const alamat = document.querySelector('textarea[name="alamat"]').value.trim();
    const hari = document.getElementById('tanggal_hari').value;
    const bulan = document.getElementById('tanggal_bulan').value;
    const tahun = document.getElementById('tanggal_tahun').value;
    
    if (!nama) { alert('Harap isi nama lengkap!'); return; }
    if (!email) { alert('Harap isi email!'); return; }
    if (!nik) { alert('Harap isi NIK!'); return; }
    if (!tempatLahir) { alert('Harap isi tempat lahir!'); return; }
    if (!alamat) { alert('Harap isi alamat!'); return; }
    if (!hari || !bulan || !tahun) { alert('Harap isi tanggal lahir lengkap (hari, bulan, tahun)!'); return; }
    
    if (nik.replace(/\s/g, '').length !== 16) { alert('NIK harus 16 digit angka!'); return; }
    
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email)) { alert('Format email tidak sesuai!'); return; }
    
    const tgl = new Date(tahun, bulan-1, hari);
    const today = new Date();
    today.setHours(0,0,0,0);
    if (tgl > today) { alert('Tanggal lahir tidak boleh lebih dari hari ini!'); return; }
  }
  
  if (currentStep === 2) {
    const asalSekolah = document.querySelector('input[name="asal_sekolah"]').value.trim();
    if (!asalSekolah) { alert('Harap isi asal sekolah!'); return; }
  }
  
  if (currentStep < totalSteps) {
    currentStep++;
    showStep();
  }
}

function prevStep() {
  if (currentStep > 1) {
    currentStep--;
    showStep();
  }
}

function goToStep(step) {
  if (step >= 1 && step <= totalSteps) {
    if (step > currentStep) {
      if (currentStep === 1) {
        const nama = document.querySelector('input[name="nama"]').value.trim();
        if (!nama) { alert('Harap isi nama lengkap terlebih dahulu!'); return; }
      }
      if (currentStep === 2 && step > 2) {
        const asalSekolah = document.querySelector('input[name="asal_sekolah"]').value.trim();
        if (!asalSekolah) { alert('Harap isi asal sekolah terlebih dahulu!'); return; }
      }
    }
    currentStep = step;
    showStep();
  }
}

// Format NIK
function formatNIK(value) {
  let digits = value.replace(/\D/g,'').substring(0,16);
  return digits.replace(/(.{4})/g,'$1 ').trim();
}

document.getElementById('nik').addEventListener('input', function() {
  this.value = formatNIK(this.value);
  const digits = this.value.replace(/\s/g,'');
  if (digits.length !== 16 && digits.length > 0) {
    this.classList.add('is-invalid');
    document.getElementById('nik-error').textContent = 'NIK harus 16 digit angka';
  } else {
    this.classList.remove('is-invalid');
  }
});

// Popup dari session
<?php if(isset($_SESSION['popup'])): ?>
showPopup("<?= $_SESSION['popup']['type'] ?>","<?= $_SESSION['popup']['title'] ?>","<?= $_SESSION['popup']['message'] ?>");
<?php unset($_SESSION['popup']); endif; ?>

function showPopup(type, title, message) {
  const overlay = document.getElementById('popupOverlay');
  const box = document.getElementById('popupBox');
  const icon = document.getElementById('popupIcon');
  const btnOk = document.getElementById('popupBtnOk');
  const btnCancel = document.getElementById('popupBtnCancel');

  box.className = 'popup-box popup-' + type;
  if(type==='success') icon.innerHTML='<i class="bi bi-check-circle-fill"></i>';
  if(type==='error') icon.innerHTML='<i class="bi bi-x-circle-fill"></i>';
  if(type==='warning') icon.innerHTML='<i class="bi bi-exclamation-circle-fill"></i>';

  document.getElementById('popupTitle').innerText = title;
  document.getElementById('popupMessage').innerText = message;
  overlay.classList.add('show');

  btnOk.onclick = ()=>{ overlay.classList.remove('show'); };
  btnCancel.onclick = ()=>{ overlay.classList.remove('show'); };
}
</script>

</body>
</html>