<?php
session_start();
include '../../config/database.php';

// ============================================
// ALGORITMA SMART - Pendekatan Proposal Word
// ============================================
// Rumus: V = (w1 x C1) + (w2 x C2) + ... + (w5 x C5)
// - w = bobot normalisasi (0-1)
// - C = nilai siswa per kriteria (0-100)
// - V = skor total siswa
//
// Penentuan jurusan:
// Skor siswa dibandingkan dengan skor default tiap jurusan
// Jurusan dengan selisih skor terkecil = rekomendasi
// ============================================

function hitungSMART($koneksi) {
    // 1. Ambil kriteria & bobot
    $kriteria_res = mysqli_query($koneksi, "SELECT * FROM tbl_kriteria ORDER BY id_kriteria ASC");
    $kriteria_list = [];
    $total_bobot = 0;
    while ($k = mysqli_fetch_assoc($kriteria_res)) {
        $kriteria_list[$k['id_kriteria']] = $k;
        $total_bobot += $k['bobot'];
    }

    if ($total_bobot == 0) {
        $_SESSION['error'] = 'Total bobot kriteria tidak boleh 0!';
        header('Location: index.php');
        exit;
    }

    // Bobot normalisasi (skala 0-1)
    $bobot_norm = [];
    foreach ($kriteria_list as $id => $k) {
        $bobot_norm[$id] = $k['bobot'] / $total_bobot;
    }

    // 2. Hitung skor default tiap jurusan
    $nj_res = mysqli_query($koneksi, "
        SELECT nj.id_jurusan, nj.id_kriteria, nj.nilai, j.kode_jurusan, j.nama_jurusan
        FROM tbl_nilai_jurusan nj
        JOIN tbl_jurusan j ON nj.id_jurusan = j.id_jurusan
        ORDER BY nj.id_jurusan, nj.id_kriteria
    ");
    
    $jurusan_data = [];
    while ($nj = mysqli_fetch_assoc($nj_res)) {
        $idj = $nj['id_jurusan'];
        if (!isset($jurusan_data[$idj])) {
            $jurusan_data[$idj] = [
                'id_jurusan' => $idj,
                'kode_jurusan' => $nj['kode_jurusan'],
                'nama_jurusan' => $nj['nama_jurusan'],
                'nilai' => []
            ];
        }
        $jurusan_data[$idj]['nilai'][$nj['id_kriteria']] = (float)$nj['nilai'];
    }

    // Hitung skor default tiap jurusan
    foreach ($jurusan_data as $idj => &$jd) {
        $skor = 0;
        $detail = [];
        foreach ($kriteria_list as $idk => $k) {
            $n = $jd['nilai'][$idk] ?? 0;
            $kontribusi = $n * $bobot_norm[$idk];
            $skor += $kontribusi;
            $detail[] = [
                'kode' => $k['kode_kriteria'],
                'nama' => $k['nama_kriteria'],
                'bobot' => $bobot_norm[$idk],
                'nilai' => $n,
                'kontribusi' => round($kontribusi, 4)
            ];
        }
        $jd['skor'] = round($skor, 4);
        $jd['detail'] = $detail;
    }
    unset($jd);

    // 3. Ambil nilai siswa
    $nilai_siswa_res = mysqli_query($koneksi, "
        SELECT n.id_siswa, n.id_kriteria, n.nilai, s.nama_siswa, s.nisn
        FROM tbl_nilai n
        JOIN tbl_siswa s ON n.id_siswa = s.id_siswa
        ORDER BY n.id_siswa, n.id_kriteria
    ");
    
    $nilai_siswa = [];
    while ($ns = mysqli_fetch_assoc($nilai_siswa_res)) {
        $ids = $ns['id_siswa'];
        if (!isset($nilai_siswa[$ids])) {
            $nilai_siswa[$ids] = [
                'id_siswa' => $ids,
                'nisn' => $ns['nisn'],
                'nama_siswa' => $ns['nama_siswa'],
                'nilai' => []
            ];
        }
        $nilai_siswa[$ids]['nilai'][$ns['id_kriteria']] = (float)$ns['nilai'];
    }

    if (empty($nilai_siswa)) {
        $_SESSION['error'] = 'Belum ada data penilaian siswa.';
        header('Location: index.php');
        exit;
    }

    // 4. Hitung skor siswa
    foreach ($nilai_siswa as $ids => &$nsd) {
        $skor = 0;
        $detail = [];
        foreach ($kriteria_list as $idk => $k) {
            $n = $nsd['nilai'][$idk] ?? 0;
            $kontribusi = $n * $bobot_norm[$idk];
            $skor += $kontribusi;
            $detail[] = [
                'kode' => $k['kode_kriteria'],
                'nama' => $k['nama_kriteria'],
                'nilai' => $n,
                'bobot' => $bobot_norm[$idk],
                'kontribusi' => round($kontribusi, 4)
            ];
        }
        $nsd['skor'] = round($skor, 4);
        $nsd['detail'] = $detail;
    }
    unset($nsd);

    // 5. Cocokkan siswa ke jurusan (selisih skor terkecil)
    $results = [];
    foreach ($nilai_siswa as $ids => $nsd) {
        $per_jurusan = [];
        foreach ($jurusan_data as $idj => $jd) {
            $selisih = abs($nsd['skor'] - $jd['skor']);
            $per_jurusan[] = [
                'id_jurusan' => $idj,
                'kode_jurusan' => $jd['kode_jurusan'],
                'nama_jurusan' => $jd['nama_jurusan'],
                'skor_jurusan' => $jd['skor'],
                'skor_siswa' => $nsd['skor'],
                'selisih' => round($selisih, 4)
            ];
        }
        // Urutkan berdasarkan selisih terkecil
        usort($per_jurusan, fn($a, $b) => $a['selisih'] <=> $b['selisih']);
        $results[$ids] = [
            'id_siswa' => $ids,
            'nisn' => $nsd['nisn'],
            'nama_siswa' => $nsd['nama_siswa'],
            'skor_siswa' => $nsd['skor'],
            'detail_siswa' => $nsd['detail'],
            'per_jurusan' => $per_jurusan,
            'rekomendasi' => $per_jurusan[0]['kode_jurusan'],
            'skor_rekomendasi' => $per_jurusan[0]['selisih']
        ];
    }

    // 6. Simpan ke tbl_hasil (skor = skor siswa, di-ranking descending)
    mysqli_query($koneksi, "DELETE FROM tbl_hasil");
    $final = [];
    
    // Urutkan siswa berdasarkan skor tertinggi
    $sorted_siswa = [];
    foreach ($nilai_siswa as $ids => $nsd) {
        $sorted_siswa[] = [
            'id_siswa' => $ids,
            'skor' => $nsd['skor']
        ];
    }
    usort($sorted_siswa, fn($a, $b) => $b['skor'] <=> $a['skor']);

    foreach ($sorted_siswa as $ss) {
        $ids = $ss['id_siswa'];
        $r = $results[$ids];
        $peringkat = 1;
        foreach ($r['per_jurusan'] as $pj) {
            $skor = number_format($r['skor_siswa'], 10, '.', '');
            mysqli_query($koneksi, "INSERT INTO tbl_hasil (id_siswa, id_jurusan, skor_total, peringkat) 
                VALUES ({$r['id_siswa']}, {$pj['id_jurusan']}, $skor, $peringkat)");
            $final[] = [
                'id_siswa' => $ids,
                'nisn' => $r['nisn'],
                'nama_siswa' => $r['nama_siswa'],
                'skor_siswa' => $r['skor_siswa'],
                'kode_jurusan' => $pj['kode_jurusan'],
                'nama_jurusan' => $pj['nama_jurusan'],
                'selisih' => $pj['selisih'],
                'peringkat' => $peringkat
            ];
            $peringkat++;
        }
    }

    return [
        'results' => $results,
        'final' => $final,
        'bobot_norm' => $bobot_norm,
        'kriteria' => $kriteria_list,
        'jurusan_data' => $jurusan_data,
        'total_bobot' => $total_bobot,
        'nilai_siswa' => $nilai_siswa
    ];
}

// Proses
$show_results = false;
$data = null;
if (isset($_POST['hitung'])) {
    $data = hitungSMART($koneksi);
    $show_results = true;
}

// Hasil tersimpan
$hasil_query = mysqli_query($koneksi, "
    SELECT h.*, s.nama_siswa, s.nisn, j.nama_jurusan, j.kode_jurusan
    FROM tbl_hasil h
    JOIN tbl_siswa s ON h.id_siswa = s.id_siswa
    JOIN tbl_jurusan j ON h.id_jurusan = j.id_jurusan
    WHERE h.peringkat = 1
    ORDER BY h.skor_total DESC
");
$ada_hasil = mysqli_num_rows($hasil_query) > 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php include '../../includes/header.php'; ?>
    <style>
        .rekomendasi-badge { font-size: 14px; padding: 5px 12px; }
        .formula-box { background: #f8f9fa; border-left: 4px solid #198754; padding: 15px; border-radius: 8px; }
    </style>
</head>
<body>
    <?php include '../../includes/sidebar.php'; ?>
    <div class="main-content">
        <div class="topbar">
            <h4><i class="fas fa-calculator me-2"></i>Perhitungan SMART</h4>
            <div>
                <i class="fas fa-user-circle me-2"></i>
                <span class="fw-semibold"><?= htmlspecialchars($_SESSION["nama_lengkap"] ?? "") ?></span>
            </div>
        </div>

        <div class="page-title">
            <h5>Simple Multi Attribute Rating Technique (SMART)</h5>
            <small class="text-muted">Rumus: V = (w1 &times; C1) + (w2 &times; C2) + ... + (w5 &times; C5)</small>
        </div>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger fade show">
                <i class="fas fa-exclamation-circle me-2"></i><?= $_SESSION['error'] ?>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <!-- Panel Hitung -->
        <div class="card mb-4">
            <div class="card-body text-center">
                <?php if ($show_results): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>
                    <strong>Perhitungan SMART berhasil!</strong> Hasil perangkingan telah disimpan.
                </div>
                <?php endif; ?>
                <form action="" method="POST">
                    <button type="submit" name="hitung" class="btn btn-lg btn-primary"
                            onclick="return confirm('Jalankan perhitungan SMART? Hasil sebelumnya akan ditimpa.')">
                        <i class="fas fa-play me-2"></i>Jalankan Perhitungan SMART
                    </button>
                </form>
            </div>
        </div>

        <?php if ($show_results && $data): ?>
        <!-- Bobot Normalisasi -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header"><i class="fas fa-weight me-2"></i>Bobot Kriteria</div>
                    <div class="card-body p-0">
                        <table class="table table-bordered mb-0">
                            <thead><tr><th>Kode</th><th>Kriteria</th><th>Bobot (%)</th><th>Bobot Normalisasi</th></tr></thead>
                            <tbody>
                                <?php foreach ($data['kriteria'] as $k):
                                    $wn = $data['total_bobot'] > 0 ? $k['bobot'] / $data['total_bobot'] : 0;
                                ?>
                                <tr>
                                    <td><span class="badge bg-dark"><?= $k['kode_kriteria'] ?></span></td>
                                    <td><?= $k['nama_kriteria'] ?></td>
                                    <td class="text-end"><?= number_format($k['bobot'], 0) ?>%</td>
                                    <td class="text-end"><?= number_format($wn, 4) ?></td>
                                </tr>
                                <?php endforeach; ?>
                                <tr class="table-light">
                                    <th colspan="2">Total</th>
                                    <th class="text-end"><?= number_format($data['total_bobot'], 0) ?>%</th>
                                    <th class="text-end"><?= number_format($data['total_bobot']/100, 4) ?></th>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header"><i class="fas fa-university me-2"></i>Nilai Default & Skor Jurusan</div>
                    <div class="card-body p-0">
                        <table class="table table-bordered mb-0">
                            <thead><tr><th>Jurusan</th>
                                <?php foreach ($data['kriteria'] as $k): ?>
                                <th class="text-center" style="font-size:12px"><?= $k['kode_kriteria'] ?></th>
                                <?php endforeach; ?>
                                <th class="text-center">Skor</th>
                            </tr></thead>
                            <tbody>
                                <?php foreach ($data['jurusan_data'] as $jd): ?>
                                <tr>
                                    <td><strong><?= $jd['kode_jurusan'] ?></strong></td>
                                    <?php foreach ($data['kriteria'] as $k): ?>
                                    <td class="text-center"><?= number_format($jd['nilai'][$k['id_kriteria']] ?? 0, 0) ?></td>
                                    <?php endforeach; ?>
                                    <td class="text-center"><strong><?= number_format($jd["skor"], 2) ?></strong></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Hasil per Siswa -->
        <div class="card mb-4">
            <div class="card-header"><i class="fas fa-trophy me-2"></i>Hasil Rekomendasi Jurusan</div>
            <div class="card-body">
                <div class="formula-box mb-3">
                    <strong>Rumus SMART:</strong> 
                    V = (0.25 &times; C1) + (0.20 &times; C2) + (0.20 &times; C3) + (0.15 &times; C4) + (0.20 &times; C5)
                    <br><small class="text-muted">Skor siswa dibandingkan dengan skor default jurusan. Skor terdekat = rekomendasi.</small>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Siswa</th>
                                <th>Skor Siswa</th>
                                <th>Rekomendasi Jurusan</th>
                                <th>Skor Jurusan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            // Urutkan siswa berdasarkan skor descending
                            $sorted = $data['results'];
                            uasort($sorted, fn($a, $b) => $b['skor_siswa'] <=> $a['skor_siswa']);
                            foreach ($sorted as $r):
                                // Ambil rekomendasi pertama
                                $rekom = $r['per_jurusan'][0];
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><strong><?= htmlspecialchars($r['nama_siswa']) ?></strong></td>
                                <td class="text-center"><strong><?= number_format($r["skor_siswa"], 2) ?></strong></td>
                                <td class="text-center">
                                    <span class="badge bg-success rekomendasi-badge">
                                        <?= htmlspecialchars($rekom['kode_jurusan']) ?> - <?= htmlspecialchars($rekom['nama_jurusan']) ?>
                                    </span>
                                </td>
                                <td class="text-center"><strong><?= number_format($rekom['skor_jurusan'], 2) ?></strong></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Detail perhitungan tiap siswa -->
                <div class="accordion mt-3" id="accordionDetail">
                    <?php 
                    $sorted2 = $data['results'];
                    uasort($sorted2, fn($a, $b) => $b['skor_siswa'] <=> $a['skor_siswa']);
                    $no = 1;
                    foreach ($sorted2 as $ids => $r): 
                    ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                                    data-bs-target="#detail<?= $ids ?>">
                                <strong>#<?= $no++ ?></strong> &nbsp; <?= htmlspecialchars($r['nama_siswa']) ?> 
                                &nbsp; <span class="badge bg-success"><?= $r['rekomendasi'] ?></span>
                                &nbsp; <small class="text-muted">Skor: <?= number_format($r["skor_siswa"], 2) ?></small>
                            </button>
                        </h2>
                        <div id="detail<?= $ids ?>" class="accordion-collapse collapse" data-bs-parent="#accordionDetail">
                            <div class="accordion-body">
                                <p><strong>Nilai Siswa:</strong></p>
                                <table class="table table-sm table-bordered">
                                    <thead><tr><th>Kriteria</th>
                                        <?php foreach ($r['detail_siswa'] as $d): ?>
                                        <th class="text-center"><?= $d['kode'] ?> <br><small>(w=<?= number_format($d['bobot'], 2) ?>)</small></th>
                                        <?php endforeach; ?>
                                        <th>Skor</th>
                                    </tr></thead>
                                    <tbody>
                                        <tr>
                                            <td>Nilai</td>
                                            <?php foreach ($r['detail_siswa'] as $d): ?>
                                            <td class="text-center"><?= number_format($d['nilai'], 0) ?></td>
                                            <?php endforeach; ?>
                                            <td class="fw-bold"><?= number_format($r["skor_siswa"], 2) ?></td>
                                        </tr>
                                        <tr>
                                            <td>Kontribusi</td>
                                            <?php foreach ($r['detail_siswa'] as $d): ?>
                                            <td class="text-center"><?= number_format($d["kontribusi"], 2) ?></td>
                                            <?php endforeach; ?>
                                            <td class="fw-bold"><?= number_format($r["skor_siswa"], 2) ?></td>
                                        </tr>
                                    </tbody>
                                </table>

                                <p><strong>Perbandingan dengan Skor Default Jurusan:</strong></p>
                                <table class="table table-sm table-bordered">
                                    <thead><tr><th>Jurusan</th><th>Skor Default</th><th>Selisih</th></tr></thead>
                                    <tbody>
                                        <?php foreach ($r['per_jurusan'] as $pj): 
                                            $is_ok = ($pj['kode_jurusan'] == $r['rekomendasi']);
                                        ?>
                                        <tr class="<?= $is_ok ? 'table-success' : '' ?>">
                                            <td><?= htmlspecialchars($pj['kode_jurusan']) ?></td>
                                            <td><?= number_format($pj["skor_jurusan"], 2) ?></td>
                                            <td><?= number_format($pj["selisih"], 2) ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Rekomendasi -->
        <?php if ($ada_hasil && !$show_results): ?>
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-trophy me-2"></i>Rekomendasi Jurusan Terbaik</span>
                <a href="../laporan/index.php" class="btn btn-success btn-sm">
                    <i class="fas fa-print me-1"></i>Cetak Laporan
                </a>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-hover table-datatable">
                    <thead>
                        <tr><th>No</th><th>NISN</th><th>Nama Siswa</th><th>Skor</th><th>Rekomendasi Jurusan</th></tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while ($h = mysqli_fetch_assoc($hasil_query)): 
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($h['nisn']) ?></td>
                            <td><?= htmlspecialchars($h['nama_siswa']) ?></td>
                            <td><strong><?= number_format($h["skor_total"], 2) ?></strong></td>
                            <td>
                                <span class="badge bg-success me-1"><?= htmlspecialchars($h['kode_jurusan']) ?></span>
                                <?= htmlspecialchars($h['nama_jurusan']) ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php elseif (!$show_results): ?>
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                <p class="text-muted">Belum ada hasil. Klik tombol "Jalankan Perhitungan SMART" untuk melihat rekomendasi.</p>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <?php include '../../includes/footer.php'; ?>
</body>
</html>
