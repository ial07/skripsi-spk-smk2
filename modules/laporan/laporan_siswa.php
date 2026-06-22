<?php
session_start();
include '../../config/database.php';

$sekarang = date('d/m/Y');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Siswa - SPK Jurusan SMKN 2 Rejang Lebong</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print { .btn, .no-print { display: none !important; } }
        body { font-family: 'Times New Roman', serif; padding: 20px; }
        .kop-surat { text-align: center; border-bottom: 3px double #000; padding-bottom: 15px; margin-bottom: 20px; }
        .kop-surat h4 { margin: 0; font-weight: bold; }
        .kop-surat p { margin: 2px 0; }
    </style>
</head>
<body>
    <div class="no-print text-end mb-3">
        <button class="btn btn-primary" onclick="window.print()"><i class="fas fa-print"></i> Cetak</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="kop-surat">
        <h4>SMK NEGERI 2 REJANG LEBONG</h4>
        <p>Jl. Raya Curup - Kepahiang, Duku Ulu, Curup Timur, Rejang Lebong</p>
    </div>

    <h5 class="text-center mb-4">LAPORAN DATA SISWA</h5>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>NISN</th>
                <th>Nama Siswa</th>
                <th>Jenis Kelamin</th>
                <th>Tempat Lahir</th>
                <th>Tanggal Lahir</th>
                <th>Alamat</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $siswa = mysqli_query($koneksi, "SELECT * FROM tbl_siswa ORDER BY nama_siswa ASC");
            $no = 1;
            while ($s = mysqli_fetch_assoc($siswa)):
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $s['nisn'] ?></td>
                <td><?= $s['nama_siswa'] ?></td>
                <td><?= $s['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
                <td><?= $s['tempat_lahir'] ?></td>
                <td><?= $s['tanggal_lahir'] ? date('d/m/Y', strtotime($s['tanggal_lahir'])) : '-' ?></td>
                <td><?= $s['alamat'] ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>
