<?php
// Paksa sertakan koneksi
require_once "koneksi.php";

// Jika di koneksi.php kamu pakai nama $conn, kita ubah jadi $koneksi di sini
if (!isset($koneksi) && isset($conn)) {
    $koneksi = $conn;
}

$id = $_GET['id'];

// Cek apakah koneksi benar-benar ada
if (!$koneksi) {
    die("Error: Koneksi database tidak ditemukan. Cek file koneksi.php kamu!");
}

// 1. Ambil data gambar
$ambil = mysqli_query($koneksi, "SELECT gambar FROM produk WHERE id = '$id'");
$data = mysqli_fetch_assoc($ambil);

if ($data && !empty($data['gambar'])) {
    $target = "gambar/" . $data['gambar'];
    if (file_exists($target)) {
        unlink($target);
    }
}

// 2. Hapus dari database
$hapus = mysqli_query($koneksi, "DELETE FROM produk WHERE id = '$id'");

if ($hapus) {
    echo "<script>alert('Berhasil dihapus!'); window.location='index.php?menu=produk';</script>";
} else {
    echo "Gagal menghapus: " . mysqli_error($koneksi);
}
?>