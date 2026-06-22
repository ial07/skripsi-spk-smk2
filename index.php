<?php
session_start();
include 'config/database.php';

$total_siswa = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tbl_siswa"))['total'];
$total_jurusan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tbl_jurusan"))['total'];
$total_kriteria = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tbl_kriteria"))['total'];
$total_dinilai = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(DISTINCT id_siswa) as total FROM tbl_nilai"))['total'];
$total_hasil = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tbl_hasil"))['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php include 'includes/header.php'; ?>
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    <div class="main-content">
        <div class="topbar">
            <h4><i class="fas fa-tachometer-alt me-2"></i>Dashboard</h4>
            <div>
                <i class="fas fa-user-circle me-2"></i>
                <span class="fw-semibold"><?= htmlspecialchars($_SESSION["nama_lengkap"] ?? "") ?></span>
                <span class="badge bg-secondary ms-2"><?= htmlspecialchars($_SESSION["level"] ?? "admin") ?></span>
            </div>
        </div>

        <div class="page-title">
            <h5>Sistem Pendukung Keputusan Penentuan Jurusan</h5>
            <small class="text-muted">SMK Negeri 2 Rejang Lebong — Metode SMART</small>
        </div>

        <!-- Stat Cards -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="stat-card bg-primary">
                    <div class="stat-number"><?= $total_siswa ?></div>
                    <div class="stat-label">Total Siswa</div>
                    <i class="fas fa-users stat-icon"></i>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card bg-success">
                    <div class="stat-number"><?= $total_jurusan ?></div>
                    <div class="stat-label">Total Jurusan</div>
                    <i class="fas fa-layer-group stat-icon"></i>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card bg-info">
                    <div class="stat-number"><?= $total_kriteria ?></div>
                    <div class="stat-label">Total Kriteria</div>
                    <i class="fas fa-check-double stat-icon"></i>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card bg-warning">
                    <div class="stat-number"><?= $total_dinilai ?></div>
                    <div class="stat-label">Siswa Dinilai</div>
                    <i class="fas fa-file-invoice stat-icon"></i>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <!-- Info Sistem -->
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header">
                        <i class="fas fa-info-circle me-2"></i>Informasi Sistem
                    </div>
                    <div class="card-body">
                        <table class="table table-sm">
                            <tr>
                                <td style="width:130px; color:#718096;">Metode</td>
                                <td><strong>SMART</strong> <span class="badge bg-success ms-1">Simple Multi Attribute Rating Technique</span></td>
                            </tr>
                            <tr>
                                <td style="color:#718096;">Jumlah Kriteria</td>
                                <td><?= $total_kriteria ?> kriteria</td>
                            </tr>
                            <tr>
                                <td style="color:#718096;">Jumlah Jurusan</td>
                                <td><?= $total_jurusan ?> jurusan</td>
                            </tr>
                            <tr>
                                <td style="color:#718096;">Total Siswa</td>
                                <td><?= $total_siswa ?> siswa</td>
                            </tr>
                            <tr>
                                <td style="color:#718096;">Bobot Kriteria</td>
                                <td>
                                    <span class="badge bg-dark me-1">C1: 25%</span>
                                    <span class="badge bg-dark me-1">C2: 20%</span>
                                    <span class="badge bg-dark me-1">C3: 20%</span>
                                    <span class="badge bg-dark me-1">C4: 15%</span>
                                    <span class="badge bg-dark">C5: 20%</span>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Daftar Jurusan -->
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header">
                        <i class="fas fa-university me-2"></i>Daftar Jurusan
                    </div>
                    <div class="card-body">
                        <table class="table table-sm">
                            <thead class="table-light">
                                <tr><th>#</th><th>Kode</th><th>Nama Jurusan</th><th>Deskripsi</th></tr>
                            </thead>
                            <tbody>
                                <?php 
                                $jurusan = mysqli_query($koneksi, "SELECT * FROM tbl_jurusan ORDER BY id_jurusan");
                                $no = 1; 
                                while ($j = mysqli_fetch_assoc($jurusan)): 
                                ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><span class="badge bg-primary"><?= htmlspecialchars($j['kode_jurusan']) ?></span></td>
                                    <td><?= htmlspecialchars($j['nama_jurusan']) ?></td>
                                    <td style="font-size:12px; color:#718096;"><?= htmlspecialchars($j['deskripsi']) ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Hasil Terakhir -->
        <div class="card mt-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-trophy me-2"></i>Hasil Perangkingan Terakhir</span>
                <?php if ($total_hasil > 0): ?>
                <a href="modules/laporan/index.php" class="btn btn-success btn-sm">
                    <i class="fas fa-print me-1"></i>Cetak Laporan
                </a>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <?php
                $hasil = mysqli_query($koneksi, "
                    SELECT h.*, s.nama_siswa, s.nisn, j.nama_jurusan, j.kode_jurusan
                    FROM tbl_hasil h
                    JOIN tbl_siswa s ON h.id_siswa = s.id_siswa
                    JOIN tbl_jurusan j ON h.id_jurusan = j.id_jurusan
                    WHERE h.peringkat = 1
                    ORDER BY h.skor_total DESC
                    LIMIT 10
                ");
                ?>
                <?php if (mysqli_num_rows($hasil) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>#</th><th>NISN</th><th>Nama Siswa</th>
                                <th>Skor</th><th>Rekomendasi Jurusan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; while ($h = mysqli_fetch_assoc($hasil)): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($h['nisn']) ?></td>
                                <td><?= htmlspecialchars($h['nama_siswa']) ?></td>
                                <td><strong><?= number_format($h["skor_total"], 2) ?></strong></td>
                                <td>
                                    <span class="badge bg-success"><?= htmlspecialchars($h['kode_jurusan']) ?></span>
                                    <?= htmlspecialchars($h['nama_jurusan']) ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                    <p class="text-muted">Belum ada hasil perhitungan SMART.</p>
                    <a href="modules/perhitungan/index.php" class="btn btn-primary">
                        <i class="fas fa-calculator me-1"></i>Jalankan Perhitungan
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
