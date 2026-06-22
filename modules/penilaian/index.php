<?php
session_start();
include '../../config/database.php';

// Proses simpan penilaian
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['simpan'])) {
    $id_siswa = (int)$_POST['id_siswa'];
    
    // Hapus nilai lama
    mysqli_query($koneksi, "DELETE FROM tbl_nilai WHERE id_siswa = $id_siswa");
    
    $berhasil = true;
    if (isset($_POST['nilai']) && is_array($_POST['nilai'])) {
        foreach ($_POST['nilai'] as $id_kriteria => $nilai) {
            $id_kriteria = (int)$id_kriteria;
            if ($nilai !== '' && is_numeric($nilai)) {
                $nilai = (float)$nilai;
                $query = "INSERT INTO tbl_nilai (id_siswa, id_kriteria, nilai) 
                          VALUES ($id_siswa, $id_kriteria, $nilai)";
                if (!mysqli_query($koneksi, $query)) {
                    $berhasil = false;
                }
            }
        }
    }
    
    if ($berhasil) {
        $_SESSION['success'] = 'Penilaian berhasil disimpan.';
    } else {
        $_SESSION['error'] = 'Gagal menyimpan penilaian: ' . mysqli_error($koneksi);
    }
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php include '../../includes/header.php'; ?>
    <style>
        .nilai-input { width: 80px; text-align: center; }
    </style>
</head>
<body>
    <?php include '../../includes/sidebar.php'; ?>
    <div class="main-content">
        <div class="topbar">
            <h4><i class="fas fa-edit me-2"></i>Penilaian Siswa</h4>
            <div>
                <i class="fas fa-user-circle me-2"></i>
                <span class="fw-semibold"><?= htmlspecialchars($_SESSION["nama_lengkap"] ?? "") ?></span>
            </div>
        </div>

        <div class="page-title">
            <h5>Input Nilai Siswa per Kriteria</h5>
            <small class="text-muted">Masukkan nilai siswa untuk kriteria C1 - C5 (skala 0-100)</small>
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

        <?php
        $kriteria = mysqli_query($koneksi, "SELECT * FROM tbl_kriteria ORDER BY id_kriteria ASC");
        ?>

        <!-- Input per Siswa -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-table me-2"></i>Daftar Penilaian Siswa
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-datatable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NISN</th>
                                <th>Nama Siswa</th>
                                <?php 
                                mysqli_data_seek($kriteria, 0);
                                while ($k = mysqli_fetch_assoc($kriteria)): 
                                ?>
                                <th class="text-center">
                                    <?= htmlspecialchars($k['kode_kriteria']) ?><br>
                                    <small><?= htmlspecialchars($k['nama_kriteria']) ?></small>
                                </th>
                                <?php endwhile; ?>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $siswa = mysqli_query($koneksi, "SELECT * FROM tbl_siswa ORDER BY nama_siswa ASC");
                            $no = 1;
                            while ($s = mysqli_fetch_assoc($siswa)):
                                $nilai_siswa = [];
                                $qn = mysqli_query($koneksi, "SELECT id_kriteria, nilai FROM tbl_nilai WHERE id_siswa = {$s['id_siswa']}");
                                while ($n = mysqli_fetch_assoc($qn)) {
                                    $nilai_siswa[$n['id_kriteria']] = $n['nilai'];
                                }
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($s['nisn']) ?></td>
                                <td><?= htmlspecialchars($s['nama_siswa']) ?></td>
                                <?php 
                                mysqli_data_seek($kriteria, 0);
                                while ($k = mysqli_fetch_assoc($kriteria)):
                                    $val = $nilai_siswa[$k['id_kriteria']] ?? '';
                                ?>
                                <td class="text-center">
                                    <span class="badge bg-<?= $val >= 80 ? 'success' : ($val >= 70 ? 'warning text-dark' : ($val ? 'danger' : 'light text-muted')) ?>">
                                        <?= $val ? number_format($val, 0) : '-' ?>
                                    </span>
                                </td>
                                <?php endwhile; ?>
                                <td class="text-center">
                                    <a href="edit.php?id=<?= $s['id_siswa'] ?>" class="btn btn-primary btn-sm">
                                        <i class="fas fa-edit me-1"></i>
                                        <?= $nilai_siswa ? 'Edit Nilai' : 'Input Nilai' ?>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <?php include '../../includes/footer.php'; ?>
</body>
</html>
