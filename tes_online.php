<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['id_maba'])) {
    header("Location: login.php");
    exit;
}

$id_maba = $_SESSION['id_maba'];

// FORMAT ID SAMA DENGAN DASHBOARD: PMB + 5 digit
$id_maba_formatted = "PMB" . str_pad($id_maba, 5, '0', STR_PAD_LEFT);

// Ambil nama user dari database
$query_biodata = mysqli_query($koneksi, "SELECT nama FROM calon_maba WHERE id_maba='$id_maba'");
$biodata = mysqli_fetch_assoc($query_biodata);
$nama_user = $biodata['nama'] ?? 'User';

// ===== CEK APAKAH SUDAH PERNAH MENGERJAKAN TES =====
$query_cek = mysqli_query($koneksi, "SELECT * FROM hasil_tes WHERE id_maba='$id_maba'");
if (mysqli_num_rows($query_cek) > 0) {
    // TAMPILKAN POPUP "TES SUDAH DIKERJAKAN"
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tes Sudah Dikerjakan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body {
    font-family: 'Plus Jakarta Sans', sans-serif;
    min-height: 100vh;
    background: linear-gradient(135deg, #0a0c15 0%, #0f172a 50%, #1a1e2f 100%);
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
}
.card-main {
    background: linear-gradient(135deg, rgba(15,23,42,0.95), rgba(26,30,47,0.95));
    backdrop-filter: blur(10px);
    border-radius: 26px;
    padding: 40px 36px;
    width: 520px;
    max-width: 95%;
    box-shadow: 0 30px 80px rgba(0,0,0,0.35);
    text-align: center;
    border: 1px solid rgba(34,197,94,0.3);
}
.icon-wrapper {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: rgba(34,197,94,0.15);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
}
.icon-wrapper i { font-size: 36px; color: #22c55e; }
h4 { font-weight: 800; color: #22c55e; margin-bottom: 12px; font-size: 24px; }
.content {
    background: rgba(34,197,94,0.05);
    border-radius: 16px;
    padding: 20px;
    margin: 24px 0;
    text-align: left;
    border: 1px solid rgba(34,197,94,0.2);
}
.content-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 0;
    border-bottom: 1px solid rgba(34,197,94,0.2);
}
.content-item:last-child { border-bottom: none; }
.content-item i { color: #22c55e; font-size: 18px; width: 24px; }
.content-item span { font-size: 14px; color: #cbd5e1; }
.highlight-text { color: #22c55e; font-weight: 700; }
.button-group { display: flex; gap: 12px; margin-top: 24px; }
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 24px;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none;
    border-radius: 12px;
    transition: 0.25s;
    flex: 1;
}
.btn-primary {
    background: linear-gradient(135deg, #22c55e, #10b981);
    color: white;
}
.btn-primary:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(34,197,94,0.4); color: white; }
.btn-secondary {
    background: rgba(34,197,94,0.1);
    color: #22c55e;
    border: 1px solid rgba(34,197,94,0.3);
}
.btn-secondary:hover { background: rgba(34,197,94,0.2); transform: translateY(-2px); color: #4ade80; }
.footer-note { margin-top: 20px; font-size: 12px; color: #94a3b8; }
@media (max-width: 576px) {
    .card-main { padding: 30px 20px; }
    .button-group { flex-direction: column; }
    .btn { width: 100%; }
}
</style>
</head>
<body>
<div class="card-main">
    <div class="icon-wrapper"><i class="bi bi-check-circle"></i></div>
    <h4>Tes Sudah Dikerjakan</h4>
    <div class="content">
        <div class="content-item"><i class="bi bi-check-lg"></i><span>Tes telah <span class="highlight-text">selesai dikerjakan</span></span></div>
        <div class="content-item"><i class="bi bi-clock"></i><span>Hasil tes dapat dilihat setelah <span class="highlight-text">1 hari</span> setelah pengerjaan</span></div>
        <div class="content-item"><i class="bi bi-eye"></i><span>Anda dapat melihat hasil di menu <span class="highlight-text">"Hasil Tes"</span></span></div>
    </div>
    <div class="button-group">
        <a href="dashboard_maba.php" class="btn btn-secondary"><i class="bi bi-house"></i> Dashboard</a>
        <a href="hasil_tes_maba.php" class="btn btn-primary"><i class="bi bi-graph-up"></i> Lihat Hasil</a>
    </div>
    <div class="footer-note"><i class="bi bi-info-circle"></i> Tes hanya dapat dikerjakan satu kali</div>
</div>
</body>
</html>
<?php
    exit;
}

// ===== JIKA BELUM PERNAH MENGERJAKAN, LANJUT KE TAMPILAN SOAL =====

$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

$totalData = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM soal_tes"));
$totalPage = ceil($totalData / $limit);
$currentSoal = $start + 1;

// Ambil semua ID soal untuk mapping
$query_ids = mysqli_query($koneksi, "SELECT id_soal FROM soal_tes ORDER BY id_soal");
$soal_ids = [];
while ($row_id = mysqli_fetch_assoc($query_ids)) {
    $soal_ids[] = $row_id['id_soal'];
}

// Ambil soal
$soal = mysqli_query($koneksi, "SELECT id_soal, pertanyaan, gambar, a, b, c, d, e, jawaban FROM soal_tes ORDER BY id_soal LIMIT $start,$limit");
?>

<!DOCTYPE html>
<html>
<head>
<title>Tes Online PMB</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #0a0c15 0%, #0f172a 50%, #1a1e2f 100%);
    min-height: 100vh;
    padding: 0;
}

/* NAVBAR - FIXED */
.navbar {
    background: linear-gradient(90deg, #0f172a 0%, #1a1e2f 100%);
    padding: 12px 30px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.3);
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 1000;
    display: flex;
    justify-content: space-between;
    align-items: center;
    height: 65px;
    border-bottom: 1px solid rgba(34,197,94,0.3);
}

.nav-left { display: flex; align-items: center; gap: 20px; }
.logo { color: white; font-size: 22px; font-weight: 700; display: flex; align-items: center; gap: 8px; }
.logo i { color: #22c55e; font-size: 24px; }
.timer-section { display: flex; align-items: center; gap: 15px; }
.preview-btn {
    background: rgba(34,197,94,0.15);
    color: #22c55e;
    border: 1px solid rgba(34,197,94,0.3);
    padding: 8px 20px;
    border-radius: 25px;
    cursor: pointer;
    font-weight: 600;
    font-size: 13px;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}
.preview-btn:hover { background: rgba(34,197,94,0.25); transform: translateY(-2px); }
.timer-container {
    background: linear-gradient(135deg, #22c55e, #10b981);
    padding: 8px 20px;
    border-radius: 30px;
    display: flex;
    align-items: center;
    gap: 10px;
    color: white;
    font-weight: 700;
}
.timer-display { font-size: 20px; font-family: monospace; letter-spacing: 1px; }
.user-id {
    background: rgba(34,197,94,0.15);
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    border: 1px solid rgba(34,197,94,0.3);
    color: white;
}

/* MAIN CONTENT - DENGAN PADDING TOP UNTUK NAVBAR FIXED */
.main-content {
    max-width: 1000px;
    margin: 0 auto;
    padding: 85px 20px 40px;
}

/* PROGRESS SECTION */
.progress-section {
    background: rgba(34,197,94,0.05);
    border-radius: 16px;
    padding: 15px 20px;
    margin-bottom: 25px;
    border: 1px solid rgba(34,197,94,0.2);
}
.progress-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 12px;
}
.progress-text { font-size: 14px; color: #cbd5e1; font-weight: 500; }
.soal-counter {
    background: linear-gradient(135deg, #22c55e, #10b981);
    color: white;
    padding: 5px 15px;
    border-radius: 30px;
    font-weight: 600;
    font-size: 13px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.progress-bar {
    height: 8px;
    background: rgba(34,197,94,0.1);
    border-radius: 10px;
    overflow: hidden;
}
.progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #22c55e, #10b981);
    border-radius: 10px;
    transition: width 0.3s ease;
}

/* SOAL CARD */
.soal-card {
    background: rgba(34,197,94,0.05);
    border-radius: 20px;
    padding: 20px;
    margin-bottom: 20px;
    border: 1px solid rgba(34,197,94,0.2);
    transition: all 0.2s ease;
}
.soal-card:hover { border-color: rgba(34,197,94,0.4); }
.soal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    padding-bottom: 12px;
    border-bottom: 1px solid rgba(34,197,94,0.2);
}
.soal-number { color: #22c55e; font-size: 18px; font-weight: 700; }
.ragu-btn-soal {
    background: rgba(34,197,94,0.15);
    color: #22c55e;
    border: 1px solid rgba(34,197,94,0.3);
    padding: 6px 14px;
    border-radius: 20px;
    cursor: pointer;
    font-weight: 600;
    font-size: 12px;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s ease;
}
.ragu-btn-soal:hover { background: rgba(34,197,94,0.25); transform: translateY(-1px); }
.ragu-btn-soal.active { background: #f59e0b; color: white; border-color: #f59e0b; }
.soal-text { font-size: 16px; line-height: 1.6; color: #f1f5f9; margin-bottom: 15px; }
.soal-gambar-container { text-align: center; margin: 15px 0; }
.soal-gambar { max-width: 100%; max-height: 250px; border-radius: 12px; }

/* OPSI JAWABAN */
.opsi-container { display: flex; flex-direction: column; gap: 10px; margin-top: 5px; }
.opsi-item { position: relative; }
.opsi-item input[type="radio"] { position: absolute; opacity: 0; }
.opsi-label {
    display: flex;
    align-items: center;
    padding: 12px 15px;
    background: rgba(34,197,94,0.03);
    border: 1px solid rgba(34,197,94,0.2);
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.2s ease;
    gap: 12px;
}
.opsi-label:hover { background: rgba(34,197,94,0.08); border-color: rgba(34,197,94,0.4); }
.opsi-circle {
    width: 20px;
    height: 20px;
    border-radius: 50%;
    border: 2px solid #22c55e;
    background: transparent;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.opsi-item input[type="radio"]:checked + .opsi-label {
    background: rgba(34,197,94,0.12);
    border-color: #22c55e;
}
.opsi-item input[type="radio"]:checked + .opsi-label .opsi-circle {
    background: #22c55e;
}
.opsi-item input[type="radio"]:checked + .opsi-label .opsi-circle::after {
    content: '';
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: white;
}
.opsi-text { flex: 1; font-size: 14px; color: #cbd5e1; line-height: 1.4; }
.opsi-letter { color: #22c55e; font-weight: 700; margin-right: 6px; }

/* NAVIGATION BUTTONS */
.nav-buttons {
    display: flex;
    justify-content: space-between;
    margin-top: 30px;
    gap: 15px;
}
.nav-btn {
    padding: 12px 25px;
    border-radius: 40px;
    border: none;
    font-weight: 600;
    font-size: 14px;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    gap: 8px;
}
.btn-prev {
    background: rgba(34,197,94,0.15);
    color: #22c55e;
    border: 1px solid rgba(34,197,94,0.3);
}
.btn-next { background: linear-gradient(135deg, #22c55e, #10b981); color: white; }
.btn-submit { background: linear-gradient(135deg, #ef4444, #dc2626); color: white; }
.nav-btn:hover { transform: translateY(-2px); }

/* PREVIEW MODAL */
.preview-modal {
    display: none;
    position: fixed;
    top: 0;
    right: 0;
    width: 350px;
    height: 100vh;
    background: linear-gradient(180deg, #0f172a 0%, #1a1e2f 100%);
    box-shadow: -5px 0 25px rgba(0,0,0,0.3);
    z-index: 1001;
    overflow-y: auto;
    padding: 20px;
    border-left: 1px solid rgba(34,197,94,0.3);
}
.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 1px solid rgba(34,197,94,0.2);
}
.modal-title { font-size: 18px; font-weight: 700; color: #22c55e; display: flex; align-items: center; gap: 8px; }
.close-modal {
    background: rgba(34,197,94,0.15);
    border: none;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    cursor: pointer;
    color: #22c55e;
    transition: all 0.2s ease;
}
.close-modal:hover { background: #22c55e; color: white; transform: rotate(90deg); }
.preview-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 10px;
    margin-bottom: 20px;
}
.preview-item {
    aspect-ratio: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(34,197,94,0.05);
    border-radius: 10px;
    cursor: pointer;
    font-weight: 600;
    color: #cbd5e1;
    border: 1px solid rgba(34,197,94,0.2);
    font-size: 14px;
    transition: all 0.2s ease;
}
.preview-item:hover { background: rgba(34,197,94,0.15); border-color: #22c55e; }
.preview-item.answered { background: #22c55e; color: white; border-color: #22c55e; }
.preview-item.ragu { background: #f59e0b; color: white; border-color: #f59e0b; }
.preview-status {
    margin-top: 15px;
    padding: 12px;
    background: rgba(34,197,94,0.05);
    border-radius: 10px;
}
.status-item { display: flex; align-items: center; gap: 8px; margin-bottom: 6px; font-size: 12px; color: #cbd5e1; }
.status-color { width: 12px; height: 12px; border-radius: 3px; }
.overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.6);
    backdrop-filter: blur(4px);
    z-index: 1000;
}
.loader {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.9);
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 9999;
    flex-direction: column;
    gap: 15px;
}
.spinner {
    width: 50px;
    height: 50px;
    border: 4px solid rgba(34,197,94,0.2);
    border-top: 4px solid #22c55e;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}
.loader-text { font-size: 16px; color: #22c55e; font-weight: 600; }
@keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

/* RESPONSIVE */
@media (max-width: 768px) {
    .navbar { padding: 10px 15px; height: 55px; }
    .logo span { display: none; }
    .timer-section { gap: 8px; }
    .preview-btn span { display: none; }
    .preview-btn { padding: 6px 12px; }
    .timer-container { padding: 5px 12px; }
    .timer-display { font-size: 16px; }
    .main-content { padding: 70px 12px 30px; }
    .soal-card { padding: 15px; }
    .opsi-label { padding: 10px 12px; }
    .opsi-text { font-size: 13px; }
    .preview-modal { width: 280px; }
    .preview-grid { gap: 6px; }
    .preview-item { font-size: 12px; }
}
</style>

<script>
let id_maba = <?= $id_maba ?>;
let totalSeconds = 7200;
let timerInterval;
let allAnswers = {};
let storageKey = 'tes_answers_' + id_maba;
let raguPrefix = 'ragu_' + id_maba + '_';

function startTimer() {
    updateTimerDisplay();
    timerInterval = setInterval(updateTimer, 1000);
}

function updateTimer() {
    if (totalSeconds <= 0) {
        clearInterval(timerInterval);
        submitTes();
        return;
    }
    totalSeconds--;
    updateTimerDisplay();
}

function updateTimerDisplay() {
    let h = Math.floor(totalSeconds / 3600);
    let m = Math.floor((totalSeconds % 3600) / 60);
    let s = totalSeconds % 60;
    document.getElementById("timer").innerHTML = `${h}:${m.toString().padStart(2,'0')}:${s.toString().padStart(2,'0')}`;
    
    if (totalSeconds <= 300) {
        document.querySelector(".timer-container").style.background = "linear-gradient(135deg, #ef4444, #dc2626)";
    } else if (totalSeconds <= 600) {
        document.querySelector(".timer-container").style.background = "linear-gradient(135deg, #f59e0b, #d97706)";
    }
}

function countAllAnswered() {
    let savedAnswers = localStorage.getItem(storageKey);
    if (savedAnswers) {
        try {
            let parsedAnswers = JSON.parse(savedAnswers);
            allAnswers = parsedAnswers;
            return Object.keys(parsedAnswers).length;
        } catch(e) { return 0; }
    }
    return 0;
}

function updateProgress() {
    let answered = countAllAnswered();
    let total = <?= $totalData ?>;
    let percent = Math.round((answered / total) * 100);
    let progressFill = document.getElementById("progressFill");
    if (progressFill) progressFill.style.width = percent + "%";
    let progressText = document.getElementById("progressText");
    if (progressText) progressText.innerText = `Progress: ${answered} dari ${total} soal (${percent}%)`;
    updateSoalCounter();
    updatePreviewItems();
}

function updateSoalCounter() {
    let currentSoalSpan = document.getElementById('currentSoal');
    if (currentSoalSpan) currentSoalSpan.innerText = <?= $currentSoal ?>;
}

function toggleRaguSoal(soalId, btn) {
    if (!btn) return;
    let isActive = btn.classList.contains('active');
    if (!isActive) {
        btn.classList.add('active');
        btn.innerHTML = '<i class="fas fa-flag"></i> Ragu';
    } else {
        btn.classList.remove('active');
        btn.innerHTML = '<i class="far fa-flag"></i> Tandai Ragu';
    }
    localStorage.setItem(raguPrefix + soalId, !isActive);
    updatePreviewItems();
}

function updatePreviewItems() {
    let items = document.querySelectorAll('.preview-item');
    items.forEach((item, index) => {
        let soalNumber = index + 1;
        let soalId = getSoalIdByNumber(soalNumber);
        item.classList.remove('answered', 'ragu');
        if (checkIfAnswered(soalId)) item.classList.add('answered');
        if (localStorage.getItem(raguPrefix + soalId) === 'true') {
            item.classList.remove('answered');
            item.classList.add('ragu');
        }
    });
}

function checkIfAnswered(soalId) {
    let savedAnswers = localStorage.getItem(storageKey);
    if (savedAnswers) {
        try {
            let answers = JSON.parse(savedAnswers);
            return answers[`jawaban[${soalId}]`] !== undefined && answers[`jawaban[${soalId}]`] !== '';
        } catch(e) { return false; }
    }
    return false;
}

function getSoalIdByNumber(soalNumber) {
    try {
        let soalIds = <?= json_encode($soal_ids) ?>;
        if (soalIds && soalIds.length >= soalNumber) return soalIds[soalNumber - 1];
    } catch(e) {}
    return 0;
}

function saveAnswersToLocalStorage() {
    let currentAnswers = {};
    document.querySelectorAll('input[type="radio"]:checked').forEach(input => {
        if (input.name && input.value) currentAnswers[input.name] = input.value;
    });
    let savedAnswers = localStorage.getItem(storageKey);
    if (savedAnswers) {
        try {
            let existingAnswers = JSON.parse(savedAnswers);
            allAnswers = {...existingAnswers, ...currentAnswers};
        } catch(e) { allAnswers = currentAnswers; }
    } else { allAnswers = currentAnswers; }
    localStorage.setItem(storageKey, JSON.stringify(allAnswers));
    return allAnswers;
}

function togglePreview() {
    saveAnswersToLocalStorage();
    updatePreviewItems();
    document.getElementById('previewModal').style.display = 'block';
    document.getElementById('overlay').style.display = 'block';
}

function closePreview() {
    document.getElementById('previewModal').style.display = 'none';
    document.getElementById('overlay').style.display = 'none';
}

function goToPage(page) {
    saveAnswersToLocalStorage();
    if (page >= 1 && page <= <?= $totalPage ?>) {
        document.getElementById('loader').style.display = 'flex';
        window.location.href = `?page=${page}`;
    }
}

function submitTes() {
    if (confirm('Apakah Anda yakin ingin mengumpulkan tes ini?\nPastikan semua soal sudah terjawab.')) {
        document.getElementById('loader').style.display = 'flex';
        let finalAnswers = saveAnswersToLocalStorage();
        localStorage.removeItem(storageKey);
        for (let i = 0; i < localStorage.length; i++) {
            let key = localStorage.key(i);
            if (key && key.startsWith(raguPrefix)) localStorage.removeItem(key);
        }
        let sisaWaktuInput = document.createElement('input');
        sisaWaktuInput.type = 'hidden';
        sisaWaktuInput.name = 'sisa_waktu';
        sisaWaktuInput.value = totalSeconds;
        let formTes = document.getElementById('formTes');
        if (formTes) formTes.appendChild(sisaWaktuInput);
        let jawabanJson = document.getElementById('jawabanJson');
        if (jawabanJson) jawabanJson.value = JSON.stringify(finalAnswers);
        setTimeout(() => { if (formTes) formTes.submit(); }, 500);
    }
}

function loadSavedAnswersForCurrentPage() {
    let savedAnswers = localStorage.getItem(storageKey);
    if (savedAnswers) {
        try {
            let answers = JSON.parse(savedAnswers);
            document.querySelectorAll('input[type="radio"]').forEach(input => {
                if (answers[input.name] === input.value) input.checked = true;
            });
        } catch(e) {}
    }
}

function loadRaguStatusForCurrentPage() {
    document.querySelectorAll('.ragu-btn-soal').forEach(btn => {
        let soalId = btn.id.replace('ragu-btn-', '');
        if (soalId && localStorage.getItem(raguPrefix + soalId) === 'true') {
            btn.classList.add('active');
            btn.innerHTML = '<i class="fas fa-flag"></i> Ragu';
        }
    });
}

document.addEventListener('DOMContentLoaded', function() {
    countAllAnswered();
    startTimer();
    loadSavedAnswersForCurrentPage();
    loadRaguStatusForCurrentPage();
    updateProgress();
    setInterval(() => { saveAnswersToLocalStorage(); updateProgress(); }, 3000);
    document.querySelectorAll('input[type="radio"]').forEach(input => {
        input.addEventListener('change', () => { saveAnswersToLocalStorage(); updateProgress(); });
    });
});
</script>
</head>
<body>

<div class="loader" id="loader">
    <div class="spinner"></div>
    <div class="loader-text">Memproses...</div>
</div>

<div class="navbar">
    <div class="nav-left">
        <div class="logo"><i class="fas fa-graduation-cap"></i><span>PMB ONLINE</span></div>
        <div class="user-id"><i class="fas fa-user"></i> ID: <?= htmlspecialchars($id_maba_formatted) ?></div>
    </div>
    <div class="timer-section">
        <button class="preview-btn" onclick="togglePreview()"><i class="fas fa-th-large"></i><span>Daftar Soal</span></button>
        <div class="timer-container"><i class="fas fa-clock"></i><div class="timer-display" id="timer">2:00:00</div></div>
    </div>
</div>

<div class="main-content">
    <div class="progress-section">
        <div class="progress-info">
            <div class="progress-text" id="progressText">Progress: 0 dari <?= $totalData ?> soal (0%)</div>
            <div class="soal-counter"><i class="fas fa-file-alt"></i> Soal <span id="currentSoal"><?= $currentSoal ?></span>/<?= $totalData ?></div>
        </div>
        <div class="progress-bar"><div id="progressFill" class="progress-fill" style="width: 0%"></div></div>
    </div>

    <form method="POST" action="submit_tes.php" id="formTes">
        <input type="hidden" name="jawaban_json" id="jawabanJson">
        
        <?php $no = $start + 1; while ($row = mysqli_fetch_assoc($soal)) { ?>
        <div class="soal-card">
            <div class="soal-header">
                <div class="soal-number">Soal <?= $no ?></div>
                <button type="button" class="ragu-btn-soal" onclick="toggleRaguSoal(<?= $row['id_soal'] ?>, this)" id="ragu-btn-<?= $row['id_soal'] ?>">
                    <i class="far fa-flag"></i><span>Tandai Ragu</span>
                </button>
            </div>
            <div class="soal-text"><?= nl2br(htmlspecialchars($row['pertanyaan'])) ?></div>
            <?php if (!empty($row['gambar'])): ?>
            <div class="soal-gambar-container">
                <img src="uploads/<?= htmlspecialchars($row['gambar']) ?>" alt="Gambar Soal <?= $no ?>" class="soal-gambar" onerror="this.style.display='none'">
            </div>
            <?php endif; ?>
            <div class="opsi-container">
                <?php 
                $options = ['a', 'b', 'c', 'd', 'e'];
                $optionLetters = ['A', 'B', 'C', 'D', 'E'];
                foreach($options as $index => $option) { 
                    $optionLetter = $optionLetters[$index];
                    $optionText = isset($row[$option]) ? trim($row[$option]) : '';
                    if (!empty($optionText)) {
                ?>
                <div class="opsi-item">
                    <input type="radio" name="jawaban[<?= $row['id_soal'] ?>]" value="<?= strtoupper($option) ?>" id="jawaban_<?= $row['id_soal'] ?>_<?= $option ?>">
                    <label class="opsi-label" for="jawaban_<?= $row['id_soal'] ?>_<?= $option ?>">
                        <div class="opsi-circle"></div>
                        <div class="opsi-text"><span class="opsi-letter"><?= $optionLetter ?>.</span> <?= nl2br(htmlspecialchars($optionText)) ?></div>
                    </label>
                </div>
                <?php } } ?>
            </div>
        </div>
        <?php $no++; } ?>
        
        <div class="nav-buttons">
            <?php if ($page > 1): ?>
            <button type="button" class="nav-btn btn-prev" onclick="goToPage(<?= $page-1 ?>)"><i class="fas fa-arrow-left"></i> Kembali</button>
            <?php else: ?>
            <div></div>
            <?php endif; ?>
            <?php if ($page < $totalPage): ?>
            <button type="button" class="nav-btn btn-next" onclick="goToPage(<?= $page+1 ?>)">Lanjut <i class="fas fa-arrow-right"></i></button>
            <?php else: ?>
            <button type="button" class="nav-btn btn-submit" onclick="submitTes()"><i class="fas fa-paper-plane"></i> Submit Tes</button>
            <?php endif; ?>
        </div>
    </form>
</div>

<div class="overlay" id="overlay" onclick="closePreview()"></div>
<div class="preview-modal" id="previewModal">
    <div class="modal-header">
        <div class="modal-title"><i class="fas fa-list-ol"></i> Daftar Soal</div>
        <button class="close-modal" onclick="closePreview()">&times;</button>
    </div>
    <div class="preview-grid">
        <?php for($i = 1; $i <= $totalData; $i++) { ?>
        <div class="preview-item" onclick="goToPage(<?= ceil($i/$limit) ?>)"><?= $i ?></div>
        <?php } ?>
    </div>
    <div class="preview-status">
        <div class="status-item"><div class="status-color" style="background: #22c55e;"></div><span>Sudah Dijawab</span></div>
        <div class="status-item"><div class="status-color" style="background: #f59e0b;"></div><span>Ragu-Ragu</span></div>
        <div class="status-item"><div class="status-color" style="background: rgba(34,197,94,0.05); border: 1px solid rgba(34,197,94,0.2);"></div><span>Belum Dijawab</span></div>
    </div>
</div>

</body>
</html>