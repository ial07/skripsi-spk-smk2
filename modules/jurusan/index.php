<?php
session_start();
include '../../config/database.php';

// Proses update nilai default jurusan
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['simpan'])) {
    $berhasil = true;
    if (isset($_POST['nilai']) && is_array($_POST['nilai'])) {
        foreach ($_POST['nilai'] as $id_jurusan => $kriteria_nilai) {
            $id_jurusan = (int)$id_jurusan;
            foreach ($kriteria_nilai as $id_kriteria => $nilai) {
                $id_kriteria = (int)$id_kriteria;
                if ($nilai !== '' && is_numeric($nilai)) {
                    $nilai = (float)$nilai;
                    // Cek apakah sudah ada
                    $cek = mysqli_query($koneksi, "SELECT id_nilai_jurusan FROM tbl_nilai_jurusan 
                                                   WHERE id_jurusan = $id_jurusan AND id_kriteria = $id_kriteria");
                    if (mysqli_num_rows($cek) > 0) {
                        $q = "UPDATE tbl_nilai_jurusan SET nilai = $nilai 
                              WHERE id_jurusan = $id_jurusan AND id_kriteria = $id_kriteria";
                    } else {
                        $q = "INSERT INTO tbl_nilai_jurusan (id_jurusan, id_kriteria, nilai) 
                              VALUES ($id_jurusan, $id_kriteria, $nilai)";
                    }
                    if (!mysqli_query($koneksi, $q)) $berhasil = false;
                }
            }
        }
    }
    
    // Update nama/deskripsi jurusan
    if (isset($_POST['jurusan'])) {
        foreach ($_POST['jurusan'] as $id => $data) {
            $id = (int)$id;
            $nama = mysqli_real_escape_string($koneksi, $data['nama']);
            $deskripsi = mysqli_real_escape_string($koneksi, $data['deskripsi']);
            mysqli_query($koneksi, "UPDATE tbl_jurusan SET nama_jurusan = '$nama', deskripsi = '$deskripsi' WHERE id_jurusan = $id");
        }
    }

    $_SESSION[$berhasil ? 'success' : 'error'] = $berhasil 
        ? 'Data jurusan dan nilai default berhasil diperbarui.' 
        : 'Gagal memperbarui data.';
    header('Location: index.php');
    exit;
}

$kriteria = mysqli_query($koneksi, "SELECT * FROM tbl_kriteria ORDER BY id_kriteria ASC");
$jurusan = mysqli_query($koneksi, "SELECT * FROM tbl_jurusan ORDER BY id_jurusan ASC");

// Ambil nilai default
$nilai_default = [];
$nd = mysqli_query($koneksi, "SELECT id_jurusan, id_kriteria, nilai FROM tbl_nilai_jurusan");
while ($n = mysqli_fetch_assoc($nd)) {
    $nilai_default[$n['id_jurusan']][$n['id_kriteria']] = $n['nilai'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php include '../../includes/header.php'; ?>
    <style>
        .nilai-input { width: 70px; text-align: center; display: inline-block; }
    </style>
</head>
<body>
    <?php include '../../includes/sidebar.php'; ?>
    <div class="main-content">
        <div class="topbar">
            <h4><i class="fas fa-university me-2"></i>Master Data Jurusan</h4>
            <div>
                <i class="fas fa-user-circle me-2"></i>
                <span class="fw-semibold"><?= htmlspecialchars($_SESSION["nama_lengkap"] ?? "") ?></span>
            </div>
        </div>

        <div class="page-title">
            <h5>Kelola Jurusan & Nilai Default</h5>
            <small class="text-muted">
                <i class="fas fa-info-circle me-1"></i>
                Nilai default digunakan sebagai acuan dalam perhitungan SMART. 
                Setiap perubahan akan mempengaruhi hasil rekomendasi.
            </small>
        </div>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i><?= $_SESSION['success'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle me-2"></i><?= $_SESSION['error'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <form action="" method="POST">
            <?php while ($j = mysqli_fetch_assoc($jurusan)): 
                // Hitung skor default
                $total_bobot = 0;
                $skor_j = 0;
                $k_list = [];
                mysqli_data_seek($kriteria, 0);
                while ($k = mysqli_fetch_assoc($kriteria)) {
                    $k_list[] = $k;
                    $total_bobot += $k['bobot'];
                }
                foreach ($k_list as $k) {
                    $w = $total_bobot > 0 ? $k['bobot'] / $total_bobot : 0;
                    $nv = (float)($nilai_default[$j['id_jurusan']][$k['id_kriteria']] ?? 0);
                    $skor_j += $nv * $w;
                }
            ?>
            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>
                        <span class="badge bg-dark me-2"><?= htmlspecialchars($j['kode_jurusan']) ?></span>
                        <input type="text" name="jurusan[<?= $j['id_jurusan'] ?>][nama]" 
                               class="form-control form-control-sm d-inline-block" style="width:300px"
                               value="<?= htmlspecialchars($j['nama_jurusan']) ?>" required>
                    </span>
                    <span class="badge bg-info">Skor: <strong><?= number_format($skor_j, 2) ?></strong></span>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label small">Deskripsi Jurusan:</label>
                        <textarea name="jurusan[<?= $j['id_jurusan'] ?>][deskripsi]" 
                                  class="form-control form-control-sm" rows="2"><?= htmlspecialchars($j['deskripsi']) ?></textarea>
                    </div>
                    <label class="form-label small fw-bold">Nilai Default per Kriteria (0-100):</label>
                    <div class="d-flex flex-wrap gap-3">
                        <?php 
                        mysqli_data_seek($kriteria, 0);
                        while ($k = mysqli_fetch_assoc($kriteria)): 
                            $val = $nilai_default[$j['id_jurusan']][$k['id_kriteria']] ?? '';
                        ?>
                        <div class="text-center">
                            <label class="d-block small text-muted"><?= $k['kode_kriteria'] ?></label>
                            <input type="number" name="nilai[<?= $j['id_jurusan'] ?>][<?= $k['id_kriteria'] ?>]" 
                                   class="form-control nilai-input" min="0" max="100" 
                                   value="<?= $val ?>">
                        </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>

            <div class="card">
                <div class="card-body">
                    <button type="submit" name="simpan" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>Simpan Perubahan
                    </button>
                    <button type="button" class="btn btn-success ms-2" onclick="window.location.href='../perhitungan/index.php'">
                        <i class="fas fa-calculator me-1"></i>Jalankan Ulang Perhitungan SMART
                    </button>
                </div>
            </div>
        </form>
    </div>

    <?php include '../../includes/footer.php'; ?>
</body>
</html>
