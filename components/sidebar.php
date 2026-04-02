<?php
// sidebar.php - Versi dengan ikon lengkap untuk semua menu
// File ini akan di-include di semua halaman admin
?>

<div class="sidebar" style="width: 280px; height: 100vh; position: fixed; top: 0; left: 0; overflow-y: auto;">
    <div class="sidebar-brand p-4 border-bottom border-success">
        <h4 class="mb-0" style="background: linear-gradient(135deg, #22c55e, #10b981); -webkit-background-clip: text; background-clip: text; color: transparent;">
            <i class="bi bi-mortarboard-fill me-2"></i>PMB Admin
        </h4>
        <small class="text-secondary">Universitas Mitra Pendidikan</small>
    </div>
    
    <ul class="nav flex-column p-3">
        <!-- Dashboard -->
        <li class="nav-item mb-1">
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'dashboard_admin.php' ? 'active' : '' ?>" 
               href="dashboard_admin.php">
                <i class="bi bi-speedometer2 me-3"></i>
                <span>Dashboard</span>
            </a>
        </li>
        
        <!-- Kelola Mahasiswa -->
        <li class="nav-item mb-1">
            <a class="nav-link <?= (basename($_SERVER['PHP_SELF']) == 'kelola_maba.php' || basename($_SERVER['PHP_SELF']) == 'detail_maba.php') ? 'active' : '' ?>" 
               href="kelola_maba.php">
                <i class="bi bi-people-fill me-3"></i>
                <span>Kelola Mahasiswa</span>
            </a>
        </li>
        
        <!-- SOAL TES - IKON TELAH DITAMBAHKAN -->
        <li class="nav-item mb-1">
            <a class="nav-link <?= (basename($_SERVER['PHP_SELF']) == 'soal_tes.php' || basename($_SERVER['PHP_SELF']) == 'tambah_soal.php' || basename($_SERVER['PHP_SELF']) == 'edit_soal.php') ? 'active' : '' ?>" 
               href="soal_tes.php">
                <i class="bi bi-file-text-fill me-3"></i>
                <span>Soal Tes</span>
            </a>
        </li>
        
        <!-- Hasil Tes -->
        <li class="nav-item mb-1">
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'hasil_tes.php' ? 'active' : '' ?>" 
               href="hasil_tes.php">
                <i class="bi bi-clipboard-data-fill me-3"></i>
                <span>Hasil Tes</span>
            </a>
        </li>
        
        <!-- Verifikasi Daftar Ulang -->
        <li class="nav-item mb-1">
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'daftar_ulang.php' ? 'active' : '' ?>" 
               href="daftar_ulang.php">
                <i class="bi bi-check2-circle me-3"></i>
                <span>Verifikasi Daftar Ulang</span>
            </a>
        </li>
        
        <!-- Logout -->
        <li class="nav-item mt-2">
            <a class="nav-link text-danger" href="auth/logout_admin.php">
                <i class="bi bi-box-arrow-right me-3"></i>
                <span>Logout</span>
            </a>
        </li>
    </ul>
</div>

<style>
/* Style tambahan untuk sidebar */
.sidebar {
    background: linear-gradient(180deg, #0a0c15 0%, #0f172a 70%, #1a1e2f 100%);
    backdrop-filter: blur(10px);
    border-right: 1px solid rgba(34,197,94,0.2);
    transition: all 0.3s ease;
}

.sidebar .nav-link {
    color: #94a3b8 !important;
    transition: all 0.3s ease;
    padding: 12px 16px;
    border-radius: 12px;
    font-weight: 500;
    display: flex;
    align-items: center;
}

.sidebar .nav-link i {
    font-size: 1.2rem;
    width: 24px;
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

/* Responsive untuk mobile */
@media (max-width: 992px) {
    .sidebar {
        transform: translateX(-100%);
        transition: transform 0.3s ease;
        z-index: 1050;
    }
    
    .sidebar.show {
        transform: translateX(0);
    }
    
    .content {
        margin-left: 0 !important;
    }
}
</style>

<script>
// Fungsi untuk toggle sidebar di mobile
function toggleSidebar() {
    const sidebar = document.querySelector('.sidebar');
    if (sidebar) {
        sidebar.classList.toggle('show');
    }
}

// Tambahkan tombol hamburger menu untuk mobile
document.addEventListener('DOMContentLoaded', function() {
    if (window.innerWidth <= 992) {
        const topbar = document.querySelector('.topbar');
        if (topbar && !document.querySelector('.menu-toggle-btn')) {
            const menuBtn = document.createElement('button');
            menuBtn.className = 'menu-toggle-btn';
            menuBtn.innerHTML = '<i class="bi bi-list fs-3"></i>';
            menuBtn.style.cssText = `
                background: linear-gradient(135deg, #22c55e, #10b981);
                border: none;
                border-radius: 12px;
                padding: 8px 12px;
                margin-right: 15px;
                cursor: pointer;
                transition: all 0.3s;
            `;
            menuBtn.onclick = toggleSidebar;
            topbar.insertBefore(menuBtn, topbar.firstChild);
        }
    }
    
    // Tutup sidebar saat klik di luar (mobile)
    document.addEventListener('click', function(e) {
        if (window.innerWidth <= 992) {
            const sidebar = document.querySelector('.sidebar');
            const menuBtn = document.querySelector('.menu-toggle-btn');
            if (sidebar && sidebar.classList.contains('show') && 
                !sidebar.contains(e.target) && 
                !menuBtn?.contains(e.target)) {
                sidebar.classList.remove('show');
            }
        }
    });
});

window.addEventListener('resize', function() {
    const sidebar = document.querySelector('.sidebar');
    const menuBtn = document.querySelector('.menu-toggle-btn');
    if (window.innerWidth > 992) {
        if (sidebar) sidebar.classList.remove('show');
        if (menuBtn) menuBtn.remove();
    } else {
        const topbar = document.querySelector('.topbar');
        if (topbar && !document.querySelector('.menu-toggle-btn')) {
            const newMenuBtn = document.createElement('button');
            newMenuBtn.className = 'menu-toggle-btn';
            newMenuBtn.innerHTML = '<i class="bi bi-list fs-3"></i>';
            newMenuBtn.style.cssText = `
                background: linear-gradient(135deg, #22c55e, #10b981);
                border: none;
                border-radius: 12px;
                padding: 8px 12px;
                margin-right: 15px;
                cursor: pointer;
                transition: all 0.3s;
            `;
            newMenuBtn.onclick = toggleSidebar;
            topbar.insertBefore(newMenuBtn, topbar.firstChild);
        }
    }
});
</script>