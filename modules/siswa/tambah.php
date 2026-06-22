<?php
session_start();
include '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nisn = mysqli_real_escape_string($koneksi, $_POST['nisn']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_siswa']);
    $jk = $_POST['jenis_kelamin'];
    $tempat = mysqli_real_escape_string($koneksi, $_POST['tempat_lahir'] ?? '');
    $tgl = $_POST['tanggal_lahir'] ?? null;
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat'] ?? '');

    // Cek NISN duplikat
    $cek = mysqli_query($koneksi, "SELECT * FROM tbl_siswa WHERE nisn = '$nisn'");
    if (mysqli_num_rows($cek) > 0) {
        $_SESSION['error'] = 'NISN sudah terdaftar!';
        header('Location: tambah.php');
        exit;
    }

    $query = "INSERT INTO tbl_siswa (nisn, nama_siswa, jenis_kelamin, tempat_lahir, tanggal_lahir, alamat) 
              VALUES ('$nisn', '$nama', '$jk', '$tempat', " . ($tgl ? "'$tgl'" : "NULL") . ", '$alamat')";
    
    if (mysqli_query($koneksi, $query)) {
        $_SESSION['success'] = 'Data siswa berhasil ditambahkan.';
        header('Location: index.php');
        exit;
    } else {
        $_SESSION['error'] = 'Gagal menambahkan data: ' . mysqli_error($koneksi);
        header('Location: tambah.php');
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
            <h4><i class="fas fa-users me-2"></i>Tambah Siswa</h4>
            <div>
                <i class="fas fa-user-circle me-2"></i>
                <span class="fw-semibold"><?= htmlspecialchars($_SESSION['nama_lengkap']) ?></span>
            </div>
        </div>

        <div class="page-title">
            <h5>Tambah Data Siswa Baru</h5>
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
                        <input type="text" name="nisn" class="form-control" required maxlength="20" placeholder="Nomor Induk Siswa Nasional">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Siswa <span class="text-danger">*</span></label>
                        <input type="text" name="nama_siswa" class="form-control" required maxlength="100" placeholder="Nama lengkap siswa">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                        <select name="jenis_kelamin" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" class="form-control" placeholder="Kota kelahiran">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3" placeholder="Alamat lengkap"></textarea>
                    </div>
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
