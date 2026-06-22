<?php
session_start();
include '../../config/database.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php include '../../includes/header.php'; ?>
    <style>
        @media print {
            .sidebar, .topbar, .btn, .no-print { display: none !important; }
            .main-content { margin-left: 0 !important; }
            body { background: #fff; }
            .card { box-shadow: none; border: 1px solid #ddd; }
        }
    </style>
</head>
<body>
    <?php include '../../includes/sidebar.php'; ?>
    <div class="main-content">
        <div class="topbar">
            <h4><i class="fas fa-print me-2"></i>Laporan</h4>
            <div>
                <i class="fas fa-user-circle me-2"></i>
                <span class="fw-semibold"><?= htmlspecialchars($_SESSION["nama_lengkap"] ?? "") ?></span>
            </div>
        </div>

        <div class="page-title">
            <h5>Cetak Laporan Hasil Perhitungan SMART</h5>
            <small class="text-muted">SMK Negeri 2 Rejang Lebong</small>
        </div>

        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card h-100 text-center">
                    <div class="card-body">
                        <i class="fas fa-trophy fa-3x text-warning mb-3"></i>
                        <h6>Laporan Hasil Akhir</h6>
                        <p class="small text-muted">Rekomendasi jurusan terbaik untuk setiap siswa</p>
                        <a href="laporan_hasil.php" class="btn btn-primary" target="_blank">
                            <i class="fas fa-eye me-1"></i>Lihat & Cetak
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card h-100 text-center">
                    <div class="card-body">
                        <i class="fas fa-calculator fa-3x text-info mb-3"></i>
                        <h6>Detail Perhitungan</h6>
                        <p class="small text-muted">Rincian nilai utility dan kontribusi tiap kriteria</p>
                        <a href="laporan_detail.php" class="btn btn-info text-white" target="_blank">
                            <i class="fas fa-eye me-1"></i>Lihat & Cetak
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card h-100 text-center">
                    <div class="card-body">
                        <i class="fas fa-users fa-3x text-success mb-3"></i>
                        <h6>Data Siswa</h6>
                        <p class="small text-muted">Seluruh data siswa yang terdaftar di sistem</p>
                        <a href="laporan_siswa.php" class="btn btn-success" target="_blank">
                            <i class="fas fa-eye me-1"></i>Lihat & Cetak
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-table me-2"></i>Preview Rekomendasi Jurusan</span>
                <div class="no-print">
                    <button class="btn btn-sm btn-danger" onclick="window.print()">
                        <i class="fas fa-print me-1"></i>Cetak
                    </button>
                </div>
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
                ");
                ?>
                <?php if (mysqli_num_rows($hasil) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NISN</th>
                                <th>Nama Siswa</th>
                                <th>Jurusan Rekomendasi</th>
                                <th>Skor Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; while ($h = mysqli_fetch_assoc($hasil)): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($h['nisn']) ?></td>
                                <td><?= htmlspecialchars($h['nama_siswa']) ?></td>
                                <td>
                                    <span class="badge bg-success"><?= htmlspecialchars($h['kode_jurusan']) ?></span>
                                    <?= htmlspecialchars($h['nama_jurusan']) ?>
                                </td>
                                <td><strong><?= number_format($h["skor_total"], 2) ?></strong></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                    <p class="text-muted">Belum ada data hasil perhitungan.</p>
                    <a href="../perhitungan/index.php" class="btn btn-primary">
                        <i class="fas fa-calculator me-1"></i>Hitung Sekarang
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php include '../../includes/footer.php'; ?>
</body>
</html>
