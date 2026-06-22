<?php
session_start();
include '../../config/database.php';

// Proses Hapus
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM tbl_nilai WHERE id_siswa = $id");
    mysqli_query($koneksi, "DELETE FROM tbl_hasil WHERE id_siswa = $id");
    mysqli_query($koneksi, "DELETE FROM tbl_siswa WHERE id_siswa = $id");
    $_SESSION['success'] = 'Data siswa berhasil dihapus.';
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
            <h4><i class="fas fa-users me-2"></i>Data Siswa</h4>
            <div>
                <i class="fas fa-user-circle me-2"></i>
                <span class="fw-semibold"><?= htmlspecialchars($_SESSION["nama_lengkap"] ?? "") ?></span>
            </div>
        </div>

        <div class="page-title">
            <h5>Kelola Data Siswa</h5>
            <small class="text-muted">Input, ubah, dan hapus data siswa</small>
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

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-table me-2"></i>Daftar Siswa</span>
                <a href="tambah.php" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus me-1"></i>Tambah Siswa
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-datatable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NISN</th>
                                <th>Nama Siswa</th>
                                <th>Jenis Kelamin</th>
                                <th>Tempat Lahir</th>
                                <th>Tanggal Lahir</th>
                                <th>Alamat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = mysqli_query($koneksi, "SELECT * FROM tbl_siswa ORDER BY nama_siswa ASC");
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($query)):
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><span class="badge bg-secondary"><?= htmlspecialchars($row['nisn']) ?></span></td>
                                <td><?= htmlspecialchars($row['nama_siswa']) ?></td>
                                <td><?= $row['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
                                <td><?= htmlspecialchars($row['tempat_lahir'] ?: '-') ?></td>
                                <td><?= $row['tanggal_lahir'] ? date('d/m/Y', strtotime($row['tanggal_lahir'])) : '-' ?></td>
                                <td><?= htmlspecialchars(substr($row['alamat'] ?? '', 0, 50)) ?: '-' ?></td>
                                <td class="text-nowrap">
                                    <a href="edit.php?id=<?= $row['id_siswa'] ?>" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="?hapus=<?= $row['id_siswa'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini? Semua nilai dan hasil perangkingan siswa ini juga akan dihapus.')">
                                        <i class="fas fa-trash"></i>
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
