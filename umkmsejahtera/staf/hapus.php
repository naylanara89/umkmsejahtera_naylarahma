<?php
include "koneksi.php";
$id = $_GET['id'];

// 1. Ambil nama gambar dulu untuk dihapus dari folder
$ambil = mysqli_query($koneksi, "SELECT gambar FROM produk WHERE id = '$id'");
$data = mysqli_fetch_assoc($ambil);

// Cek apakah ada gambarnya, kalau ada baru dihapus filenya
if ($data && $data['gambar'] != "") {
    if (file_exists("gambar/" . $data['gambar'])) {
        unlink("gambar/" . $data['gambar']);
    }
}

// 2. Hapus data dari database
$hapus = mysqli_query($koneksi, "DELETE FROM produk WHERE id = '$id'");

// 3. INI YANG DIUBAH: window.location-nya diarahkan ke index.php?menu=produk
if ($hapus) {
    echo "<script>
            alert('Data berhasil dihapus!'); 
            window.location='index.php?menu=produk';
          </script>";
} else {
    echo "<script>
            alert('Gagal menghapus data!'); 
            window.location='index.php?menu=produk';
          </script>";
}
?>