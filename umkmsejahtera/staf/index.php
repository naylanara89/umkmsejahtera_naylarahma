<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// Proteksi Login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include "koneksi.php";
$user_name = $_SESSION['nama'] ?? 'User';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>UMKM Sejahtera - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
body {
    background-color: #fffafb;
    font-family: 'Segoe UI', sans-serif;
}

/* Navbar */
.navbar-custom {
    background: linear-gradient(90deg, #fda4af, #fecaca);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.nav-link {
    color: white !important;
    font-weight: 600;
    padding: 8px 14px;
    border-radius: 8px;
}

.nav-link:hover {
    background-color: rgba(255,255,255,0.3);
}

.nav-link.active {
    background-color: rgba(255,255,255,0.4);
}

/* Card */
.card-custom {
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    border: none;
}

/* Button */
.btn-primary {
    background-color: #fb7185;
    border: none;
}

.btn-primary:hover {
    background-color: #f43f5e;
}

/* Input */
.form-control {
    border-radius: 10px;
}

    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom p-3">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold text-white me-4" href="index.php?menu=dashboard">UMKM Sejahtera</a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?= ($_GET['menu'] ?? '') == 'dashboard' ? 'active' : '' ?>" href="index.php?menu=dashboard">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($_GET['menu'] ?? '') == 'produk' ? 'active' : '' ?>" href="index.php?menu=produk">Produk</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($_GET['menu'] ?? '') == 'transaksimasuk' ? 'active' : '' ?>" href="index.php?menu=transaksimasuk">Barang Masuk</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Laporan
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="index.php?menu=laporan_pembelian">Laporan Pembelian</a></li>
                        <li><a class="dropdown-item" href="index.php?menu=laporan_penjualan">Laporan Penjualan</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="index.php?menu=laporan_stok">Laporan Stok</a></li>
                    </ul>
                </li>
            </ul>
            
            <div class="d-flex align-items-center">
                <span class="text-white me-3">Halo, <b><?= $user_name ?></b></span>
                <a href="logout.php" class="btn btn-light btn-sm text-danger fw-bold">Logout</a>
            </div>
        </div>
    </div>
</nav>

<div class="container py-4">
<?php
$menu = $_GET['menu'] ?? 'dashboard';

switch ($menu) {
    case 'dashboard':
        include "dashboard.php";
        break;

    case 'produk':
        include "produk.php";
        break;

    case 'tambah_produk':
        include "tambah_produk.php";
        break;

    case 'edit_produk':
        include "edit_produk.php";
        break;
	case 'transaksimasuk':
        include "produk_masuk.php";
        break;
	case 'laporan_pembelian':
        include "laporan_pembelian.php";
        break;
    case 'laporan_penjualan':
        include "laporan_penjualan.php";
        break;
    case 'laporan_stok':
        include "laporan_stok.php";
        break;
    default:
        include "dashboard.php";
        break;
    }
?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>