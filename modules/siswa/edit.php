<?php
session_start();
include '../../config/database.php';

$id = (int)($_GET['id'] ?? 0);
$data = mysqli_query($koneksi, "SELECT * FROM tbl_siswa WHERE id_siswa = $id");
$row = mysqli_fetch_assoc($data);

if (!$row) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nisn = mysqli_real_escape_string($koneksi, $_POST['nisn']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_siswa']);
    $jk = $_POST['jenis_kelamin'];
    $tempat = mysqli_real_escape_string($koneksi, $_POST['tempat_lahir'] ?? '');
    $tgl = $_POST['tanggal_lahir'] ?? null;
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat'] ?? '');

    // Cek NISN duplikat (kecuali id sendiri)
    $cek = mysqli_query($koneksi, "SELECT * FROM tbl_siswa WHERE nisn = '$nisn' AND id_siswa != $id");
    if (mysqli_num_rows($cek) > 0) {
        $_SESSION['error'] = 'NISN sudah terdaftar oleh siswa lain!';
        header("Location: edit.php?id=$id");
        exit;
    }

    $query = "UPDATE tbl_siswa SET 
              nisn = '$nisn',
              nama_siswa = '$nama',
              jenis_kelamin = '$jk',
              tempat_lahir = '$tempat',
              tanggal_lahir = " . ($tgl ? "'$tgl'" : "NULL") . ",
              alamat = '$alamat'
              WHERE id_siswa = $id";
    
    if (mysqli_query($koneksi, $query)) {
        $_SESSION['success'] = 'Data siswa berhasil diperbarui.';
        header('Location: index.php');
        exit;
    } else {
        $_SESSION['error'] = 'Gagal memperbarui data: ' . mysqli_error($koneksi);
        header("Location: edit.php?id=$id");
        exit;
    }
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
            <h4><i class="fas fa-users me-2"></i>Edit Siswa</h4>
            <div>
                <i class="fas fa-user-circle me-2"></i>
                <span class="fw-semibold"><?= htmlspecialchars($_SESSION['nama_lengkap']) ?></span>
            </div>
        </div>

        <div class="page-title">
            <h5>Edit Data Siswa</h5>
        </div>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle me-2"></i><?= $_SESSION['error'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <form action="" method="POST">
                    <div class="mb-3">
                        <label class="form-label">NISN <span class="text-danger">*</span></label>
                        <input type="text" name="nisn" class="form-control" required maxlength="20" value="<?= htmlspecialchars($row['nisn']) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Siswa <span class="text-danger">*</span></label>
                        <input type="text" name="nama_siswa" class="form-control" required maxlength="100" value="<?= htmlspecialchars($row['nama_siswa']) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                        <select name="jenis_kelamin" class="form-select" required>
                            <option value="L" <?= $row['jenis_kelamin'] == 'L' ? 'selected' : '' ?>>Laki-laki</option>
                            <option value="P" <?= $row['jenis_kelamin'] == 'P' ? 'selected' : '' ?>>Perempuan</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" class="form-control" value="<?= htmlspecialchars($row['tempat_lahir'] ?? '') ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" class="form-control" value="<?= $row['tanggal_lahir'] ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3"><?= htmlspecialchars($row['alamat'] ?? '') ?></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Simpan Perubahan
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
