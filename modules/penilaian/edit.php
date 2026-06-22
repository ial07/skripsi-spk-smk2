<?php
session_start();
include '../../config/database.php';

$id_siswa = (int)($_GET['id'] ?? 0);
$siswa = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM tbl_siswa WHERE id_siswa = $id_siswa"));
if (!$siswa) {
    header('Location: index.php');
    exit;
}

// Proses simpan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    mysqli_query($koneksi, "DELETE FROM tbl_nilai WHERE id_siswa = $id_siswa");
    
    $berhasil = true;
    foreach ($_POST['nilai'] as $id_kriteria => $nilai) {
        $id_kriteria = (int)$id_kriteria;
        if ($nilai !== '' && is_numeric($nilai)) {
            $nilai = (float)$nilai;
            $q = "INSERT INTO tbl_nilai (id_siswa, id_kriteria, nilai) VALUES ($id_siswa, $id_kriteria, $nilai)";
            if (!mysqli_query($koneksi, $q)) $berhasil = false;
        }
    }
    
    $_SESSION[$berhasil ? 'success' : 'error'] = $berhasil 
        ? 'Nilai berhasil disimpan.' 
        : 'Gagal menyimpan: ' . mysqli_error($koneksi);
    header('Location: index.php');
    exit;
}

$kriteria = mysqli_query($koneksi, "SELECT * FROM tbl_kriteria ORDER BY id_kriteria ASC");
$nilai_siswa = [];
$qn = mysqli_query($koneksi, "SELECT id_kriteria, nilai FROM tbl_nilai WHERE id_siswa = $id_siswa");
while ($n = mysqli_fetch_assoc($qn)) {
    $nilai_siswa[$n['id_kriteria']] = $n['nilai'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php include '../../includes/header.php'; ?>
</head>
<body>
    <?php include '../../includes/sidebar.php'; ?>
    <div class="main-content">
        <div class="topbar">
            <h4><i class="fas fa-edit me-2"></i>Input Nilai</h4>
            <div>
                <i class="fas fa-user-circle me-2"></i>
                <span class="fw-semibold"><?= htmlspecialchars($_SESSION["nama_lengkap"] ?? "") ?></span>
            </div>
        </div>

        <div class="page-title">
            <h5>Penilaian: <?= htmlspecialchars($siswa['nama_siswa']) ?> (<?= htmlspecialchars($siswa['nisn']) ?>)</h5>
        </div>

        <div class="card">
            <div class="card-body">
                <form action="" method="POST">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Kriteria</th>
                                <th>Bobot</th>
                                <th>Nilai (0-100)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($k = mysqli_fetch_assoc($kriteria)): ?>
                            <tr>
                                <td><span class="badge bg-dark"><?= htmlspecialchars($k['kode_kriteria']) ?></span></td>
                                <td><?= htmlspecialchars($k['nama_kriteria']) ?></td>
                                <td><?= $k['bobot'] ?>%</td>
                                <td style="width:150px">
                                    <input type="number" name="nilai[<?= $k['id_kriteria'] ?>]" 
                                           class="form-control" min="0" max="100" step="0.01"
                                           value="<?= $nilai_siswa[$k['id_kriteria']] ?? '' ?>"
                                           placeholder="0-100" required>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Simpan
                        </button>
                        <a href="index.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include '../../includes/footer.php'; ?>
</body>
</html>
