<?php
session_start();
include '../../config/database.php';

// Proses Edit Bobot
if (isset($_GET['id']) && isset($_GET['bobot'])) {
    $id = (int)$_GET['id'];
    $bobot = (float)$_GET['bobot'];
    if ($bobot < 0 || $bobot > 100) {
        $_SESSION['error'] = 'Bobot harus antara 0 - 100!';
        header('Location: index.php');
        exit;
    }

    $total = mysqli_query($koneksi, "SELECT SUM(bobot) as total FROM tbl_kriteria WHERE id_kriteria != $id");
    $total = mysqli_fetch_assoc($total)['total'];
    if (($total + $bobot) > 100) {
        $_SESSION['error'] = 'Total bobot tidak boleh melebihi 100%!';
        header('Location: index.php');
        exit;
    }

    mysqli_query($koneksi, "UPDATE tbl_kriteria SET bobot = $bobot WHERE id_kriteria = $id");
    $_SESSION['success'] = 'Bobot kriteria berhasil diperbarui.';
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
            <h4><i class="fas fa-list me-2"></i>Data Kriteria</h4>
            <div>
                <i class="fas fa-user-circle me-2"></i>
                <span class="fw-semibold"><?= htmlspecialchars($_SESSION["nama_lengkap"] ?? "") ?></span>
            </div>
        </div>

        <div class="page-title">
            <h5>Kelola Data Kriteria & Bobot</h5>
            <small class="text-muted">Metode SMART - Simple Multi Attribute Rating Technique</small>
        </div>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show"><?= $_SESSION['success'] ?>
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
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-table me-2"></i>Daftar Kriteria
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Kode</th>
                                        <th>Nama Kriteria</th>
                                        <th>Bobot (%)</th>
                                        <th>Bobot Normalisasi</th>
                                        <th>Jenis</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $query = mysqli_query($koneksi, "SELECT * FROM tbl_kriteria ORDER BY id_kriteria ASC");
                                    $kriterias = [];
                                    $total_bobot = 0;
                                    while ($row = mysqli_fetch_assoc($query)) {
                                        $kriterias[] = $row;
                                        $total_bobot += $row['bobot'];
                                    }
                                    foreach ($kriterias as $row):
                                        $bobot_normalisasi = $total_bobot > 0 ? $row['bobot'] / $total_bobot : 0;
                                    ?>
                                    <tr>
                                        <td><span class="badge bg-dark"><?= htmlspecialchars($row['kode_kriteria']) ?></span></td>
                                        <td><?= htmlspecialchars($row['nama_kriteria']) ?></td>
                                        <td>
                                            <form action="" method="GET" class="d-flex align-items-center gap-2">
                                                <input type="hidden" name="id" value="<?= $row['id_kriteria'] ?>">
                                                <input type="number" name="bobot" class="form-control form-control-sm" 
                                                       style="width:80px" step="0.01" min="0" max="100" value="<?= $row['bobot'] ?>" required>
                                                <button type="submit" class="btn btn-sm btn-primary" title="Update Bobot">
                                                    <i class="fas fa-sync-alt"></i>
                                                </button>
                                            </form>
                                        </td>
                                        <td><?= number_format($bobot_normalisasi, 4) ?></td>
                                        <td>
                                            <?php if ($row['jenis'] == 'benefit'): ?>
                                                <span class="badge bg-success">Benefit</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Cost</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot class="table-light">
                                    <tr>
                                        <th colspan="2" class="text-end">Total Bobot:</th>
                                        <th><?= number_format($total_bobot, 2) ?>%</th>
                                        <th><?= number_format($total_bobot / 100, 4) ?></th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-info-circle me-2"></i>Informasi
                    </div>
                    <div class="card-body">
                        <h6 class="fw-bold">Metode SMART</h6>
                        <hr>
                        <p class="small">Bobot kriteria ditentukan dengan skala 0-100%. Normalisasi bobot dilakukan dengan rumus:</p>
                        <div class="bg-light p-3 rounded mb-3">
                            <code>wj = bobot_j / &sum; bobot</code>
                        </div>
                        <h6 class="fw-bold">Kriteria:</h6>
                        <ol class="small">
                            <li><strong>C1</strong> - Minat dan Bakat (25%)</li>
                            <li><strong>C2</strong> - Nilai Akademik (20%)</li>
                            <li><strong>C3</strong> - Tes Bakat (20%)</li>
                            <li><strong>C4</strong> - Dukungan Orang Tua (15%)</li>
                            <li><strong>C5</strong> - Peluang Kerja (20%)</li>
                        </ol>
                        <p class="small text-muted mb-0">
                            <i class="fas fa-info-circle me-1"></i>
                            Total bobot harus = 100% untuk perhitungan yang valid.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../../includes/footer.php'; ?>
</body>
</html>
