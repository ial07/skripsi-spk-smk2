<?php
// Pastikan constants ter-load
if (!defined('BASE_URL')) {
    require_once __DIR__ . '/../config/constants.php';
}

if (!isset($_SESSION['id_pengguna']) && basename($_SERVER['PHP_SELF']) != 'login.php') {
    header('Location: ' . BASE_URL . '/auth/login.php');
    exit;
}

// Skip sidebar kalo di halaman login
$current_page = basename($_SERVER['PHP_SELF']);
if ($current_page == 'login.php') return;

// Ambil current path dari URL
$current_url = $_SERVER['REQUEST_URI'];
?>
<div class="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-graduation-cap fa-2x mb-2"></i>
        <h5 class="mb-0">SPK Jurusan</h5>
        <small class="text-white-50">SMK N 2 Rejang Lebong</small>
    </div>

    <div class="sidebar-menu">
        <a href="<?= BASE_URL ?>/index.php" class="sidebar-link <?= strpos($current_url, '/index.php') !== false && strpos($current_url, '/modules/') === false ? 'active' : '' ?>">
            <i class="fas fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>

        <div class="sidebar-label">DATA MASTER</div>

        <a href="<?= BASE_URL ?>/modules/siswa/index.php" class="sidebar-link <?= strpos($current_url, 'siswa') !== false ? 'active' : '' ?>">
            <i class="fas fa-users"></i>
            <span>Data Siswa</span>
        </a>

        <a href="<?= BASE_URL ?>/modules/jurusan/index.php" class="sidebar-link <?= strpos($current_url, 'jurusan') !== false ? 'active' : '' ?>">
            <i class="fas fa-university"></i>
            <span>Data Jurusan</span>
        </a>

        <a href="<?= BASE_URL ?>/modules/kriteria/index.php" class="sidebar-link <?= strpos($current_url, 'kriteria') !== false ? 'active' : '' ?>">
            <i class="fas fa-balance-scale"></i>
            <span>Data Kriteria</span>
        </a>

        <div class="sidebar-label">TRANSAKSI</div>

        <a href="<?= BASE_URL ?>/modules/penilaian/index.php" class="sidebar-link <?= strpos($current_url, 'penilaian') !== false ? 'active' : '' ?>">
            <i class="fas fa-edit"></i>
            <span>Penilaian</span>
        </a>

        <div class="sidebar-label">PROSES</div>

        <a href="<?= BASE_URL ?>/modules/perhitungan/index.php" class="sidebar-link <?= strpos($current_url, 'perhitungan') !== false ? 'active' : '' ?>">
            <i class="fas fa-calculator"></i>
            <span>Perhitungan SMART</span>
        </a>

        <div class="sidebar-label">LAPORAN</div>

        <a href="<?= BASE_URL ?>/modules/laporan/index.php" class="sidebar-link <?= strpos($current_url, 'laporan') !== false ? 'active' : '' ?>">
            <i class="fas fa-print"></i>
            <span>Laporan</span>
        </a>

        <div class="sidebar-label">PENGATURAN</div>

        <a href="<?= BASE_URL ?>/modules/pengguna/index.php" class="sidebar-link <?= strpos($current_url, 'pengguna') !== false ? 'active' : '' ?>">
            <i class="fas fa-user-cog"></i>
            <span>Pengaturan Akun</span>
        </a>

        <a href="<?= BASE_URL ?>/auth/logout.php" class="sidebar-link">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </div>
</div>
