<?php
session_start();
include "koneksi.php";

if (isset($_POST['id_produk']) && !empty($_POST['id_produk'])) {
    $id_produk = $_POST['id_produk'];
    $jumlah = $_POST['jumlah'];

    // Inisialisasi jika belum ada
    if (!isset($_SESSION['keranjang'])) {
        $_SESSION['keranjang'] = array();
    }

    // Tambah atau update jumlah
    if (isset($_SESSION['keranjang'][$id_produk])) {
        $_SESSION['keranjang'][$id_produk] += $jumlah;
    } else {
        $_SESSION['keranjang'][$id_produk] = $jumlah;
    }
}

echo "<script>alert('Produk berhasil ditambahkan!'); window.location='index.php?menu=transaksimasuk';</script>";
exit;
?>