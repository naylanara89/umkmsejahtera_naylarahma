<?php
include "koneksi.php";

$query = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM produk");
$jumlah_produk = mysqli_num_rows($query);

echo "Total Produk: " . $jumlah_produk;
?>