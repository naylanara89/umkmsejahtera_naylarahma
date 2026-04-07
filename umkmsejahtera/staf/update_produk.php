<?php
include "koneksi.php";

if (isset($_POST['update'])) {
    $id    = $_POST['id'];
    $nama  = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];
    
    $gambar_baru = $_FILES['gambar']['name'];
    $tmp         = $_FILES['gambar']['tmp_name'];

    if (!empty($gambar_baru)) {
        move_uploaded_file($tmp, "../admin/gambar/" . $gambar_baru);
        $query = "UPDATE produk SET nama_produk='$nama', harga='$harga', stok='$stok', gambar='$gambar_baru' WHERE id='$id'";
    } else {
        $query = "UPDATE produk SET nama_produk='$nama', harga='$harga', stok='$stok' WHERE id='$id'";
    }

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data diupdate!'); window.location='produk.php';</script>";
    } else {
        echo "Gagal: " . mysqli_error($conn);
    }
}
?>