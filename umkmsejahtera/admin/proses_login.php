<?php
session_start();
include "koneksi.php";

$user = mysqli_real_escape_string($koneksi, $_POST['username']);
$pass = $_POST['password'];
$captcha_input = $_POST['captcha']; 

// 1. Cek Captcha
if (!isset($_SESSION['captcha']) || $captcha_input !== $_SESSION['captcha']) {
    echo "<script>alert('Captcha Salah!'); window.location='login.php';</script>";
    exit;
}

// 2. Cari user di database
$query = mysqli_query($koneksi, "SELECT * FROM staf WHERE username='$user'");
$data = mysqli_fetch_assoc($query);

if ($data) {
    // 3. Cek password (support hash & biasa)
    if (password_verify($pass, $data['password']) || $pass == $data['password']) {

        // ✅ SESSION UTAMA (INI YANG PENTING)
        $_SESSION['login']  = true;          // untuk proteksi halaman
        $_SESSION['status'] = "login";       // tambahan biar aman
        $_SESSION['id_staf'] = $data['id']; 
        $_SESSION['nama']    = $data['nama'];

        header("Location: index.php?menu=dashboard");
        exit;

    } else {
        echo "<script>alert('Password salah!'); window.location='login.php';</script>";
    }
} else {
    echo "<script>alert('Username tidak ditemukan!'); window.location='login.php';</script>";
}
?>