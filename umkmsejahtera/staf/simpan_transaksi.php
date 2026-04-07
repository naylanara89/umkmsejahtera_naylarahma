<?php
session_start();
include "koneksi.php";

// Cek jika keranjang kosong
if (!isset($_SESSION['keranjang']) || empty($_SESSION['keranjang'])) {
    header("Location: index.php?menu=transaksimasuk");
    exit;
}

$tanggal = date("Y-m-d");
$id_user = $_SESSION['id_staf'] ?? 1; 

// 1. Simpan ke tabel transaksi utama
$query_transaksi = mysqli_query($koneksi, "INSERT INTO transaksi (tanggal, id_staf) VALUES ('$tanggal', '$id_user')");

if ($query_transaksi) {
    $id_transaksi_baru = mysqli_insert_id($koneksi);
    
    foreach ($_SESSION['keranjang'] as $id_produk => $jumlah) {
        // Ambil nama produk dari tabel produk
        $ambil_p = mysqli_query($koneksi, "SELECT nama_produk FROM produk WHERE id = '$id_produk'");
        $data_p = mysqli_fetch_assoc($ambil_p);
        $nama_p = $data_p['nama_produk'];

        // 2. Simpan ke Detail Transaksi
        mysqli_query($koneksi, "INSERT INTO detail_transaksi (id_transaksi, id_produk, jumlah) 
                                VALUES ('$id_transaksi_baru', '$id_produk', '$jumlah')");
        
        // 3. PENTING: Simpan ke produk_masuk (Agar OTOMATIS muncul di laporan)
        mysqli_query($koneksi, "INSERT INTO produk_masuk (tanggal, id_staf, nama_produk, jumlah) 
                                VALUES ('$tanggal', '$id_user', '$nama_p', '$jumlah')");
        
        // 4. Update Stok Produk
        mysqli_query($koneksi, "UPDATE produk SET stok = stok + $jumlah WHERE id = '$id_produk'");
    }
    
    // Kosongkan keranjang
    unset($_SESSION['keranjang']);
    
    echo "<script>alert('Transaksi Berhasil & Laporan Terupdate!'); window.location='index.php?menu=laporan_pembelian';</script>";
}
?>