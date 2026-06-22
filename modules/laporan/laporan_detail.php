<?php
session_start();
include '../../config/database.php';

$sekarang = date('d/m/Y');
$total_bobot = 0;
$k_list = [];
$k_res = mysqli_query($koneksi, "SELECT * FROM tbl_kriteria ORDER BY id_kriteria");
while ($k = mysqli_fetch_assoc($k_res)) { $k_list[] = $k; $total_bobot += $k['bobot']; }

// Skor default jurusan + detail
$jur_skor = [];
$j_res = mysqli_query($koneksi, "
    SELECT nj.id_jurusan, nj.id_kriteria, nj.nilai, j.kode_jurusan, j.nama_jurusan
    FROM tbl_nilai_jurusan nj JOIN tbl_jurusan j ON nj.id_jurusan = j.id_jurusan
    ORDER BY nj.id_jurusan, nj.id_kriteria
");
while ($j = mysqli_fetch_assoc($j_res)) {
    $idj = $j['id_jurusan'];
    if (!isset($jur_skor[$idj])) {
        $jur_skor[$idj] = ['kode' => $j['kode_jurusan'], 'nama' => $j['nama_jurusan'], 'nilai' => []];
    }
    $jur_skor[$idj]['nilai'][$j['id_kriteria']] = $j['nilai'];
}
foreach ($jur_skor as $idj => &$jd) {
    $s = 0;
    foreach ($k_list as $k) {
        $n = $jd['nilai'][$k['id_kriteria']] ?? 0;
        $s += $n * ($total_bobot > 0 ? $k['bobot'] / $total_bobot : 0);
    }
    $jd['skor'] = round($s, 4);
}
unset($jd);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Perhitungan SMART</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print { .btn, .no-print { display: none !important; } }
        body { font-family: 'Times New Roman', serif; padding: 20px; font-size: 12px; }
        .kop-surat { text-align: center; border-bottom: 3px double #000; padding-bottom: 15px; margin-bottom: 20px; }
        .kop-surat h4 { margin: 0; font-weight: bold; }
        .kop-surat p { margin: 2px 0; }
        .table-sm td, .table-sm th { padding: 3px 5px; }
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

    <h5 class="text-center mb-4">DETAIL PERHITUNGAN SMART<br>SISTEM PENDUKUNG KEPUTUSAN PENENTUAN JURUSAN</h5>
    <p>Tanggal cetak: <?= $sekarang ?></p>

    <p><strong>Rumus:</strong> V = (0.25 × C1) + (0.20 × C2) + (0.20 × C3) + (0.15 × C4) + (0.20 × C5)</p>

    <h6>A. Bobot Kriteria</h6>
    <table class="table table-bordered table-sm">
        <thead><tr><th>Kode</th><th>Kriteria</th><th>Bobot (%)</th><th>Bobot Normalisasi</th></tr></thead>
        <tbody>
            <?php foreach ($k_list as $k):
                $wn = $total_bobot > 0 ? $k['bobot'] / $total_bobot : 0;
            ?>
            <tr>
                <td><?= $k['kode_kriteria'] ?></td>
                <td><?= $k['nama_kriteria'] ?></td>
                <td class="text-end"><?= number_format($k['bobot'], 0) ?></td>
                <td class="text-end"><?= number_format($wn, 2) ?></td>
            </tr>
            <?php endforeach; ?>
            <tr class="table-light"><th colspan="2">Total</th><th class="text-end"><?= $total_bobot ?></th><th class="text-end">1.00</th></tr>
        </tbody>
    </table>

    <h6>B. Nilai Default & Skor Jurusan</h6>
    <table class="table table-bordered table-sm">
        <thead><tr><th>Jurusan</th>
            <?php foreach ($k_list as $k): ?>
            <th class="text-center"><?= $k['kode_kriteria'] ?></th>
            <?php endforeach; ?>
            <th class="text-center">Skor</th>
        </tr></thead>
        <tbody>
            <?php foreach ($jur_skor as $jd): ?>
            <tr>
                <td><strong><?= $jd['kode'] ?></strong></td>
                <?php foreach ($k_list as $k): ?>
                <td class="text-center"><?= number_format($jd['nilai'][$k['id_kriteria']] ?? 0, 0) ?></td>
                <?php endforeach; ?>
                <td class="text-center"><strong><?= number_format($jd["skor"], 2) ?></strong></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h6>C. Hasil Perhitungan per Siswa</h6>
    <?php
    $siswa = mysqli_query($koneksi, "SELECT * FROM tbl_siswa ORDER BY nama_siswa");
    $no = 1;
    while ($s = mysqli_fetch_assoc($siswa)):
        $nilai = [];
        $qn = mysqli_query($koneksi, "SELECT id_kriteria, nilai FROM tbl_nilai WHERE id_siswa = {$s['id_siswa']}");
        while ($n = mysqli_fetch_assoc($qn)) $nilai[$n['id_kriteria']] = $n['nilai'];

        $skor_siswa = 0;
        $detail = [];
        foreach ($k_list as $k) {
            $nv = (float)($nilai[$k['id_kriteria']] ?? 0);
            $wn = $total_bobot > 0 ? $k['bobot'] / $total_bobot : 0;
            $kontribusi = $nv * $wn;
            $skor_siswa += $kontribusi;
            $detail[] = ['kode' => $k['kode_kriteria'], 'nilai' => $nv, 'bobot' => $wn, 'kontribusi' => $kontribusi];
        }
    ?>
    <div class="mb-3">
        <p><strong><?= $no++ ?>. <?= htmlspecialchars($s['nama_siswa']) ?></strong> (<?= htmlspecialchars($s['nisn']) ?>) - Skor: <strong><?= number_format($skor_siswa, 2) ?></strong></p>
        <table class="table table-bordered table-sm" style="width:auto">
            <tr>
                <th>Kriteria</th>
                <?php foreach ($detail as $d): ?>
                <th class="text-center"><?= $d['kode'] ?></th>
                <?php endforeach; ?>
                <th>Skor</th>
            </tr>
            <tr>
                <td>Nilai</td>
                <?php foreach ($detail as $d): ?>
                <td class="text-center"><?= number_format($d['nilai'], 0) ?></td>
                <?php endforeach; ?>
                <td rowspan="2" class="text-center align-middle fw-bold"><?= number_format($skor_siswa, 2) ?></td>
            </tr>
            <tr>
                <td>Kontribusi</td>
                <?php foreach ($detail as $d): ?>
                <td class="text-center"><?= number_format($d["kontribusi"], 2) ?></td>
                <?php endforeach; ?>
            </tr>
        </table>

        <table class="table table-bordered table-sm">
            <thead><tr><th>Jurusan</th><th>Skor Default</th><th>Selisih</th></tr></thead>
            <tbody>
                <?php
                $hasil = mysqli_query($koneksi, "
                    SELECT h.*, j.kode_jurusan FROM tbl_hasil h
                    JOIN tbl_jurusan j ON h.id_jurusan = j.id_jurusan
                    WHERE h.id_siswa = {$s['id_siswa']} ORDER BY h.peringkat ASC
                ");
                while ($h = mysqli_fetch_assoc($hasil)):
                    $selisih = abs($skor_siswa - $jur_skor[$h['id_jurusan']]['skor']);
                ?>
                <tr class="<?= $h['peringkat'] == 1 ? 'table-success' : '' ?>">
                    <td><?= $h['kode_jurusan'] ?></td>
                    <td><?= number_format($jur_skor[$h["id_jurusan"]]["skor"], 2) ?></td>
                    <td><?= number_format($selisih, 2) ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php endwhile; ?>

    <h6>D. Rekomendasi Jurusan</h6>
    <table class="table table-bordered">
        <thead><tr><th>No</th><th>Nama Siswa</th><th>Skor</th><th>Jurusan Rekomendasi</th></tr></thead>
        <tbody>
            <?php
            $rekom = mysqli_query($koneksi, "
                SELECT h.*, s.nama_siswa, s.nisn, j.nama_jurusan, j.kode_jurusan
                FROM tbl_hasil h
                JOIN tbl_siswa s ON h.id_siswa = s.id_siswa
                JOIN tbl_jurusan j ON h.id_jurusan = j.id_jurusan
                WHERE h.peringkat = 1
                ORDER BY h.skor_total DESC
            ");
            $no = 1;
            while ($r = mysqli_fetch_assoc($rekom)):
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($r['nama_siswa']) ?></td>
                <td><?= number_format($r["skor_total"], 2) ?></td>
                <td><?= $r['kode_jurusan'] ?> - <?= htmlspecialchars($r['nama_jurusan']) ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <div class="row mt-4">
        <div class="col-6">
            <p>Mengetahui,<br>Kepala Sekolah</p><br><br><br>
            <p><strong>( _____________________ )</strong><br>NIP. ________________</p>
        </div>
        <div class="col-6 text-end">
            <p>Curup, <?= $sekarang ?><br>Petugas</p><br><br><br>
            <p><strong>( _____________________ )</strong></p>
        </div>
    </div>
</body>
</html>
