<?php
session_start();

// Hapus item dari session berdasarkan ID yang dikirim lewat URL
if (isset($_GET['id'])) {
    unset($_SESSION['keranjang'][$_GET['id']]);
}

// PERBAIKAN: Arahkan ke menu yang benar agar tidak balik ke dashboard
header("Location: index.php?menu=transaksimasuk");
exit;
?>