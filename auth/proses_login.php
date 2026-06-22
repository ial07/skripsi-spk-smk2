<?php
session_start();
include '../config/database.php';

$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$password = md5($_POST['password']);

$query = "SELECT * FROM tbl_pengguna WHERE username = '$username' AND password = '$password'";
$result = mysqli_query($koneksi, $query);

if (mysqli_num_rows($result) > 0) {
    $data = mysqli_fetch_assoc($result);
    $_SESSION['id_pengguna'] = $data['id_pengguna'];
    $_SESSION['username'] = $data['username'];
    $_SESSION['nama_lengkap'] = $data['nama_lengkap'];
    $_SESSION['level'] = $data['level'];
    
    header('Location: ../index.php');
    exit;
} else {
    $_SESSION['error'] = 'Username atau password salah!';
    header('Location: login.php');
    exit;
}
