<?php
include "admin/koneksi.php";

// ambil data produk
$data = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>UMKM Sejahtera</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

<style>
body {
    background: #fff1f2;
    font-family: 'Segoe UI', sans-serif;
}

/* HEADER */
.header {
    background: linear-gradient(90deg,#fb7185,#fda4af);
    padding: 15px;
    color: white;
}

/* SEARCH */
.search-box input {
    border-radius: 20px 0 0 20px;
}
.search-box button {
    border-radius: 0 20px 20px 0;
}

/* KATEGORI */
.kategori-box {
    background: #ffffff;
    border-radius: 15px;
    padding: 15px;
    margin-top: 15px;
    box-shadow: 0 6px 15px rgba(251,113,133,0.2);
}

/* PRODUK */
.produk-card {
    border-radius: 15px;
    overflow: hidden;
    background: #ffffff;
    box-shadow: 0 6px 15px rgba(251,113,133,0.15);
    transition: 0.3s;
}

.produk-card:hover {
    transform: translateY(-5px);
}

.produk-card img {
    transition: 0.3s;
}

.produk-card:hover img {
    transform: scale(1.05);
}

/* BUTTON */
.btn-beli {
    background: linear-gradient(90deg,#fb7185,#f43f5e);
    color: white;
    border: none;
    width: 100%;
    font-weight: bold;
}

</style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-2">
            <div style="font-weight:bold; font-size:18px;">
                🌸 UMKM Sejahtera
            </div>
            <div>Login</div>
        </div>

        <!-- SEARCH -->
        <div class="d-flex search-box">
            <input type="text" class="form-control" placeholder="Cari produk UMKM...">
            <button class="btn btn-light">
                <i class="bi bi-search"></i>
            </button>
        </div>

    </div>
</div>

<div class="container">

    <!-- KATEGORI -->
    <div class="kategori-box">
        <div class="row text-center">

            <div class="col-4 col-md-2 mb-3">
                <img src="https://cdn-icons-png.flaticon.com/512/1046/1046784.png" width="60">
                <div>Makanan</div>
            </div>

            <div class="col-4 col-md-2 mb-3">
                <img src="https://cdn-icons-png.flaticon.com/512/2921/2921822.png" width="60">
                <div>Minuman</div>
            </div>

            <div class="col-4 col-md-2 mb-3">
                <img src="https://cdn-icons-png.flaticon.com/512/892/892458.png" width="60">
                <div>Fashion</div>
            </div>

            <div class="col-4 col-md-2 mb-3">
                <img src="https://cdn-icons-png.flaticon.com/512/1040/1040230.png" width="60">
                <div>Kerajinan</div>
            </div>

            <div class="col-4 col-md-2 mb-3">
                <img src="https://cdn-icons-png.flaticon.com/512/3081/3081559.png" width="60">
                <div>Kosmetik</div>
            </div>

            <div class="col-4 col-md-2 mb-3">
                <img src="https://cdn-icons-png.flaticon.com/512/2331/2331970.png" width="60">
                <div>Lainnya</div>
            </div>

        </div>
    </div>

    <!-- PRODUK -->
    <h5 class="mt-4 mb-3">✨ PRODUK TERBARU</h5>

    <div class="row">

        <?php while($row = mysqli_fetch_assoc($data)) { ?>

        <div class="col-6 col-md-3 mb-3">
            <div class="produk-card">

                <!-- GAMBAR -->
                <img src="admin/gambar/<?= $row['gambar']; ?>" 
                     style="height:150px; width:100%; object-fit:cover;">

                <div class="p-2">
                    <div><?= $row['nama_produk']; ?></div>
                    <div class="text-danger">Rp <?= number_format($row['harga']); ?></div>
                </div>

                <button class="btn-beli p-2">Beli</button>
            </div>
        </div>

        <?php } ?>

    </div>

</div>

</body>
</html>