<?php
session_start();
include "koneksi.php";
$user_name = $_SESSION['nama'] ?? 'naraa';
$menu = $_GET['menu'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UMKM Sejahtera - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #fffafb; font-family: 'Segoe UI', sans-serif; }
        .navbar-custom { background: #ff5e78; box-shadow: 0 4px 12px rgba(224, 104, 164, 0.1); }
        .nav-link { color: white !important; font-weight: 500; px: 15px; }
        .nav-link.active { background: rgba(241, 124, 183, 0.35); border-radius: 8px; fw-bold; }
        .container-content { min-height: 80vh; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php?menu=dashboard">UMKM Sejahtera</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?= $menu == 'dashboard' ? 'active' : '' ?>" href="index.php?menu=dashboard">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $menu == 'produk' ? 'active' : '' ?>" href="index.php?menu=produk">Produk</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $menu == 'transaksimasuk' ? 'active' : '' ?>" href="index.php?menu=transaksimasuk">Barang Masuk</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="dropLaporan" data-bs-toggle="dropdown">Laporan</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="index.php?menu=laporan_penjualan">Laporan Penjualan</a></li>
                        <li><a class="dropdown-item" href="index.php?menu=laporan_pembelian">Laporan pembelian</a></li>
                        <li><a class="dropdown-item" href="index.php?menu=laporan_stok">Laporan Stok</a></li>
                    </ul>
                </li>
            </ul>
            <div class="d-flex align-items-center text-white">
                <span class="me-3 small">Halo, <b><?= $user_name ?></b></span>
                <a href="logout.php" class="btn btn-light btn-sm text-danger fw-bold">Logout</a>
            </div>
        </div>
    </div>
</nav>

<div class="container container-content">
    <?php
    switch ($menu) {
        case 'dashboard': include "dashboard.php"; break;
        case 'produk': include "produk.php"; break;
        case 'transaksimasuk': include "produk_masuk.php"; break;
        case 'laporan_penjualan': include "laporan_penjualan.php"; break;
        case 'laporan_pembelian': include "laporan_pembelian.php"; break;
        case 'laporan_stok': include "laporan_stok.php"; break;
        default: include "dashboard.php"; break;
    }
    ?>
</div>

<footer class="text-center py-4 text-muted small">
    &copy; 2026 UMKM Sejahtera - Panel Admin
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>