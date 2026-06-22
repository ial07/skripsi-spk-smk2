<?php
session_start();
include '../../config/database.php';

$id = (int)$_SESSION['id_pengguna'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM tbl_pengguna WHERE id_pengguna = $id"));

// Update profile
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    mysqli_query($koneksi, "UPDATE tbl_pengguna SET nama_lengkap = '$nama', username = '$username' WHERE id_pengguna = $id");
    $_SESSION['nama_lengkap'] = $nama;
    $_SESSION['success'] = 'Profil berhasil diperbarui.';
    header('Location: index.php');
    exit;
}

// Update password
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_password'])) {
    $pass_lama = md5($_POST['password_lama']);
    $pass_baru = md5($_POST['password_baru']);
    
    $cek = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM tbl_pengguna WHERE id_pengguna = $id AND password = '$pass_lama'"));
    if ($cek) {
        mysqli_query($koneksi, "UPDATE tbl_pengguna SET password = '$pass_baru' WHERE id_pengguna = $id");
        $_SESSION['success'] = 'Password berhasil diubah.';
    } else {
        $_SESSION['error'] = 'Password lama tidak sesuai!';
    }
    header('Location: index.php');
    exit;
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
            <h4><i class="fas fa-user-cog me-2"></i>Pengaturan</h4>
            <div>
                <i class="fas fa-user-circle me-2"></i>
                <span class="fw-semibold"><?= htmlspecialchars($_SESSION["nama_lengkap"] ?? "") ?></span>
            </div>
        </div>

        <div class="page-title">
            <h5>Profil & Pengaturan Akun</h5>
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

        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-header"><i class="fas fa-user-edit me-2"></i>Edit Profil</div>
                    <div class="card-body">
                        <form action="" method="POST">
                            <input type="hidden" name="update_profile" value="1">
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($data['username']) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($data['nama_lengkap']) ?>" required>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>Simpan Perubahan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-header"><i class="fas fa-key me-2"></i>Ubah Password</div>
                    <div class="card-body">
                        <form action="" method="POST">
                            <input type="hidden" name="update_password" value="1">
                            <div class="mb-3">
                                <label class="form-label">Password Lama</label>
                                <input type="password" name="password_lama" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password Baru</label>
                                <input type="password" name="password_baru" class="form-control" required minlength="6">
                            </div>
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-key me-1"></i>Ubah Password
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../../includes/footer.php'; ?>
</body>
</html>
