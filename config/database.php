<?php
// ============================================
// Konfigurasi Database
// ============================================

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'db_spk_smk2';

$koneksi = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$koneksi) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}
