<?php
session_start();
include "koneksi.php";

// 1. Ambil data dari form login
$user = mysqli_real_escape_string($koneksi, $_POST['username']);
$pass = $_POST['password'];
$captcha_input = $_POST['captcha']; 

// 2. Cek Captcha (Sesuaikan dengan nama session di captcha.php kamu)
if (!isset($_SESSION['captcha']) || $captcha_input !== $_SESSION['captcha']) {
    echo "<script>alert('Captcha Salah!'); window.location='login.php';</script>";
    exit;
}

// 3. Cari user di tabel staf
$query = mysqli_query($koneksi, "SELECT * FROM staf WHERE username='$user'");
$data = mysqli_fetch_assoc($query);

if ($data) {
    // 4. Cek Password (Bisa teks biasa sesuai isi databasemu: naraa456)
    if ($pass == $data['password'] || password_verify($pass, $data['password'])) {
        
        // --- BAGIAN PALING PENTING ---
        // Kita pakai $data['id'] karena di fotomu nama kolomnya 'id'
        $_SESSION['id_staf'] = $data['id']; 
        $_SESSION['nama']    = $data['nama'];
        $_SESSION['status']  = "login";

        header("Location: index.php?menu=dashboard");
        exit;
    } else {
        echo "<script>alert('Password salah!'); window.location='login.php';</script>";
    }
} else {
    echo "<script>alert('Username tidak ditemukan!'); window.location='login.php';</script>";
}
?>