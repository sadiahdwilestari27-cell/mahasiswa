<?php
include "auth_admin.php";
include "koneksi.php";

/* =========================================
   AMBIL ID SOAL
========================================= */
if (!isset($_GET['id'])) {
    header("Location: soal_tes.php");
    exit();
}

$id = $_GET['id'];

/* =========================================
   AMBIL DATA SOAL DARI DATABASE
========================================= */
$data = mysqli_query($koneksi, "SELECT * FROM soal_tes WHERE id_soal='$id'");

if (mysqli_num_rows($data) == 0) {
    echo "Soal tidak ditemukan!";
    exit();
}

$row = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Soal Tes</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

<style>
:root {
    --primary: #0f172a;
    --primary-dark: #0a0c15;
    --secondary: #14532d;
    --accent: #22c55e;
    --accent-dark: #16a34a;
    --accent-light: #4ade80;
    --text-light: #f1f5f9;
    --text-gray: #94a3b8;
}

html,body{
    margin:0;
    padding:0;
}
body{
    min-height:100vh;
    font-family:'Inter','Segoe UI',Arial,sans-serif;
    background: linear-gradient(135deg, #0a0c15 0%, #0f172a 50%, #1a1e2f 100%);
    color: #f1f5f9;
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

/* SIDEBAR */
.sidebar {
    background: linear-gradient(180deg, #0a0c15 0%, #0f172a 70%, #1a1e2f 100%) !important;
    backdrop-filter: blur(10px);
    border-right: 1px solid rgba(34,197,94,0.2);
    position: fixed;
    z-index: 100;
}

.sidebar .nav-link {
    color: #94a3b8 !important;
    transition: all 0.3s ease;
    margin: 5px 0;
    border-radius: 12px;
}

.sidebar .nav-link:hover {
    color: #22c55e !important;
    transform: translateX(5px);
    background: rgba(34,197,94,0.1);
}

.sidebar .nav-link.active {
    background: linear-gradient(90deg, rgba(34,197,94,0.2), rgba(34,197,94,0.05)) !important;
    color: #22c55e !important;
    border-left: 3px solid #22c55e;
}

.content{
    margin-left: 280px;
    padding: 30px 35px 50px;
    position: relative;
    z-index: 1;
    min-height: 100vh;
}

/* CONTAINER UTAMA - DI TENGAH */
.form-container {
    max-width: 1000px;
    margin: 0 auto;
}

.box{
    background: linear-gradient(135deg, rgba(15,23,42,0.95), rgba(26,30,47,0.95));
    backdrop-filter: blur(10px);
    border-radius: 28px;
    padding: 35px 40px;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.4);
    border: 1px solid rgba(34,197,94,0.3);
    transition: all 0.3s ease;
}

.box:hover {
    border-color: rgba(34,197,94,0.5);
    box-shadow: 0 30px 60px rgba(34,197,94,0.1);
}

.page-title{
    font-weight: 900;
    font-size: 1.8rem;
    margin-bottom: 5px;
    background: linear-gradient(135deg, #22c55e, #10b981);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}
.page-sub{
    font-size: 0.85rem;
    opacity: .7;
    margin-bottom: 25px;
    color: #94a3b8;
}

/* FORM GROUP */
.form-group {
    margin-bottom: 1.25rem;
}

.form-label {
    color: #22c55e;
    font-weight: 600;
    font-size: 0.85rem;
    letter-spacing: 0.3px;
    margin-bottom: 0.5rem;
    display: block;
}

/* ===== FIX AUTOCOMPLETE/AUTOFILL TIDAK PUTIH ===== */
input:-webkit-autofill,
input:-webkit-autofill:hover,
input:-webkit-autofill:focus,
input:-webkit-autofill:active,
textarea:-webkit-autofill,
textarea:-webkit-autofill:hover,
textarea:-webkit-autofill:focus,
select:-webkit-autofill,
select:-webkit-autofill:hover,
select:-webkit-autofill:focus {
    -webkit-box-shadow: 0 0 0px 1000px #0f172a inset !important;
    -webkit-text-fill-color: #f1f5f9 !important;
    transition: background-color 5000s ease-in-out 0s;
    caret-color: #22c55e;
}

.form-control, textarea {
    border-radius: 14px;
    padding: 12px 16px;
    font-size: 0.9rem;
    background: rgba(34,197,94,0.08);
    border: 1px solid rgba(34,197,94,0.3);
    color: #f1f5f9;
    transition: all 0.3s ease;
    width: 100%;
}

.form-control:focus, textarea:focus {
    border-color: #22c55e;
    box-shadow: 0 0 0 3px rgba(34,197,94,0.2);
    background: rgba(34,197,94,0.15);
    color: #f1f5f9;
    outline: none;
}

.form-control::placeholder, textarea::placeholder {
    color: #64748b;
}

textarea {
    min-height: 120px;
    resize: vertical;
}

/* ===== SELECT DROPDOWN - TIDAK PUTIH ===== */
select.form-select {
    background-color: #0f172a !important;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%2322c55e' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e") !important;
    background-repeat: no-repeat !important;
    background-position: right 1rem center !important;
    background-size: 16px 12px !important;
    color: #f1f5f9 !important;
    cursor: pointer;
    border: 1px solid rgba(34,197,94,0.4) !important;
    padding: 12px 16px !important;
    border-radius: 14px !important;
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    width: 100%;
    transition: all 0.3s ease;
}

select.form-select:focus {
    border-color: #22c55e;
    outline: none;
    box-shadow: 0 0 0 3px rgba(34,197,94,0.2);
    background-color: #0f172a !important;
}

/* Styling untuk option yang muncul saat dropdown diklik */
select.form-select option {
    background-color: #0f172a !important;
    color: #f1f5f9 !important;
    padding: 12px 16px !important;
    border: none !important;
    border-bottom: 1px solid #1e293b !important;
}

select.form-select option:checked {
    background: linear-gradient(135deg, #22c55e, #10b981) !important;
    color: white !important;
}

select.form-select option:hover {
    background: #22c55e !important;
    color: white !important;
}

/* OPSI ROW */
.options-row {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1.25rem;
    margin-bottom: 1.25rem;
}

@media (max-width: 768px) {
    .options-row {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
}

/* PREVIEW GAMBAR */
.preview-img {
    max-width: 200px;
    border-radius: 12px;
    margin-top: 10px;
    border: 1px solid rgba(34,197,94,0.3);
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

.img-label {
    font-size: 0.75rem;
    color: #94a3b8;
    margin-top: 8px;
    display: inline-block;
}

/* DIVIDER */
hr {
    border-color: rgba(34,197,94,0.2);
    margin: 1.8rem 0;
}

/* BUTTONS */
.btn-main {
    background: linear-gradient(135deg, #22c55e, #10b981);
    color: white;
    font-weight: 700;
    border-radius: 40px;
    padding: 12px 28px;
    border: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
    font-size: 0.9rem;
    cursor: pointer;
}

.btn-main:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(34,197,94,0.4);
    background: linear-gradient(135deg, #16a34a, #15803d);
}

.btn-back {
    background: rgba(34,197,94,0.15);
    color: #22c55e;
    font-weight: 700;
    border-radius: 40px;
    padding: 12px 28px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    border: 1px solid rgba(34,197,94,0.3);
    transition: all 0.3s ease;
    font-size: 0.9rem;
}

.btn-back:hover {
    background: rgba(34,197,94,0.25);
    color: #4ade80;
    transform: translateY(-2px);
    border-color: #22c55e;
}

.button-group {
    display: flex;
    gap: 1rem;
    margin-top: 1.5rem;
}

/* Scrollbar */
::-webkit-scrollbar {
    width: 8px;
}
::-webkit-scrollbar-track {
    background: #0f172a;
    border-radius: 10px;
}
::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, #22c55e, #10b981);
    border-radius: 10px;
}
::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(135deg, #10b981, #059669);
}

/* Responsive */
@media (max-width: 992px) {
    .content {
        margin-left: 0;
        padding: 20px;
    }
    .form-container {
        padding: 0 15px;
    }
    .box {
        padding: 25px;
    }
}

@media (max-width: 768px) {
    .content {
        padding: 15px;
    }
    .box {
        padding: 20px;
    }
    .page-title {
        font-size: 1.5rem;
    }
    .button-group {
        flex-direction: column;
    }
    .btn-main, .btn-back {
        justify-content: center;
        width: 100%;
    }
    .preview-img {
        max-width: 150px;
    }
}
</style>
</head>

<body>

<?php include "sidebar.php"; ?>

<div class="content">
    <div class="form-container">
        <div class="box">

            <div class="mb-3">
                <div class="page-title">✏️ Edit Soal Tes</div>
                <div class="page-sub">Perbarui pertanyaan, pilihan jawaban, dan kunci jawaban</div>
            </div>

            <!-- FORM EDIT -->
            <form action="proses_soal.php" method="POST" enctype="multipart/form-data">

                <!-- ID SOAL -->
                <input type="hidden" name="id" value="<?= $row['id_soal']; ?>">
                <input type="hidden" name="edit" value="1">

                <!-- Pertanyaan -->
                <div class="form-group">
                    <label class="form-label">Pertanyaan</label>
                    <textarea name="pertanyaan" class="form-control" required><?= htmlspecialchars($row['pertanyaan']); ?></textarea>
                </div>

                <!-- Upload Gambar -->
                <div class="form-group">
                    <label class="form-label">Gambar Soal (Opsional)</label>
                    <input type="file" name="gambar" class="form-control" accept="image/*">
                    
                    <?php if (!empty($row['gambar'])): ?>
                        <div class="mt-2">
                            <div class="img-label">
                                <i class="bi bi-image me-1"></i> Gambar saat ini:
                            </div>
                            <img src="uploads/<?= htmlspecialchars($row['gambar']); ?>" class="preview-img">
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Opsi Jawaban -->
                <label class="form-label mb-3">Opsi Jawaban</label>
                <div class="options-row">
                    <div class="form-group">
                        <label class="form-label">Opsi A</label>
                        <input type="text" name="a" class="form-control" value="<?= htmlspecialchars($row['a']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Opsi B</label>
                        <input type="text" name="b" class="form-control" value="<?= htmlspecialchars($row['b']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Opsi C</label>
                        <input type="text" name="c" class="form-control" value="<?= htmlspecialchars($row['c']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Opsi D</label>
                        <input type="text" name="d" class="form-control" value="<?= htmlspecialchars($row['d']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Opsi E</label>
                        <input type="text" name="e" class="form-control" value="<?= htmlspecialchars($row['e']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jawaban Benar</label>
                        <select name="jawaban" class="form-select" required>
                            <option value="">-- Pilih Jawaban --</option>
                            <option value="a" <?= ($row['jawaban'] == 'a') ? 'selected' : ''; ?>>A</option>
                            <option value="b" <?= ($row['jawaban'] == 'b') ? 'selected' : ''; ?>>B</option>
                            <option value="c" <?= ($row['jawaban'] == 'c') ? 'selected' : ''; ?>>C</option>
                            <option value="d" <?= ($row['jawaban'] == 'd') ? 'selected' : ''; ?>>D</option>
                            <option value="e" <?= ($row['jawaban'] == 'e') ? 'selected' : ''; ?>>E</option>
                        </select>
                    </div>
                </div>

                <hr>

                <!-- Tombol -->
                <div class="button-group">
                    <button type="submit" name="edit" class="btn-main">
                        <i class="bi bi-check-circle-fill"></i> Update Soal
                    </button>
                    <a href="soal_tes.php" class="btn-back">
                        <i class="bi bi-arrow-left-circle-fill"></i> Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>

</body>
</html>