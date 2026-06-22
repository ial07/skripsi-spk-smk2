<?php
session_start();
include '../../config/database.php';

$sekarang = date('d/m/Y');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Hasil - SPK Jurusan SMKN 2 Rejang Lebong</title>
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
        <h4>PEMERINTAH PROVINSI BENGKULU</h4>
        <h4>DINAS PENDIDIKAN DAN KEBUDAYAAN</h4>
        <h4>SMK NEGERI 2 REJANG LEBONG</h4>
        <p>Jl. Raya Curup - Kepahiang, Duku Ulu, Curup Timur, Rejang Lebong</p>
        <p>Email: smkn2rejanglebong@sch.id</p>
    </div>

    <h5 class="text-center mb-4">LAPORAN HASIL PERANGKINGAN<br>SISTEM PENDUKUNG KEPUTUSAN PENENTUAN JURUSAN<br>METODE SMART</h5>

    <p>Tanggal cetak: <?= $sekarang ?></p>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>NISN</th>
                <th>Nama Siswa</th>
                <th>Jurusan Rekomendasi</th>
                <th>Skor Total</th>
                <th>Peringkat</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $hasil = mysqli_query($koneksi, "
                SELECT h.*, s.nama_siswa, s.nisn, j.nama_jurusan, j.kode_jurusan
                FROM tbl_hasil h
                JOIN tbl_siswa s ON h.id_siswa = s.id_siswa
                JOIN tbl_jurusan j ON h.id_jurusan = j.id_jurusan
                WHERE h.peringkat = 1
                ORDER BY h.skor_total DESC
            ");
            $no = 1;
            while ($h = mysqli_fetch_assoc($hasil)):
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $h['nisn'] ?></td>
                <td><?= $h['nama_siswa'] ?></td>
                <td><?= $h['kode_jurusan'] ?> - <?= $h['nama_jurusan'] ?></td>
                <td class="text-end"><?= number_format($h["skor_total"], 2) ?></td>
                <td class="text-center">#<?= $h['peringkat'] ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <div class="row mt-5">
        <div class="col-6">
            <p>Mengetahui,</p>
            <p>Kepala Sekolah</p>
            <br><br><br>
            <p><strong>( _____________________ )</strong></p>
            <p>NIP. ________________</p>
        </div>
        <div class="col-6 text-end">
            <p>Curup, <?= $sekarang ?></p>
            <p>Petugas</p>
            <br><br><br>
            <p><strong>( _____________________ )</strong></p>
        </div>
    </div>
</body>
</html>
