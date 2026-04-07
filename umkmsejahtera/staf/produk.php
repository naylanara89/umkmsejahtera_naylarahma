<?php
include "koneksi.php";
$data = mysqli_query($koneksi,"SELECT * FROM produk");

if(!$data){
    die("Query Error: ".mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Produk UMKM</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">

<style>
    body { 
        background-color: #fffaf5; /* Background sangat soft */
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    } 

    /* Container utama seperti di gambar */
    .main-card {
        background-color: #ffedd5; /* Warna krem peach card */
        border-radius: 20px;
        border-left: 10px solid #fb923c; /* Garis oranye di samping */
        padding: 30px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        margin-top: 30px;
    }

    .header-title {
        color: #9a3412; /* Cokelat kemerahan */
        font-weight: bold;
    }

    /* Tabel Header Pink Soft */
    .table-custom {
        border-collapse: separate;
        border-spacing: 0 10px;
    }

    .table-custom thead {
        background-color: #fda4af !important; /* Pink seperti di gambar */
    }

    .table-custom thead th {
        color: #881337 !important;
        border: none;
        padding: 15px;
        font-weight: 600;
    }

    .table-custom thead th:first-child { border-radius: 12px 0 0 12px; }
    .table-custom thead th:last-child { border-radius: 0 12px 12px 0; }

    /* Baris Tabel Putih Bersih */
    .table-custom tbody tr {
        background-color: #ffffff;
        box-shadow: 0 2px 5px rgba(0,0,0,0.02);
    }

    .table-custom tbody td {
        padding: 15px;
        vertical-align: middle;
        border: none;
        color: #4b5563;
    }

    .table-custom tbody tr td:first-child { border-radius: 12px 0 0 12px; }
    .table-custom tbody tr td:last-child { border-radius: 0 12px 12px 0; }

    /* Tombol-tombol */
    .btn-kembali {
        background-color: #6b7280;
        color: white;
        border-radius: 20px;
        padding: 5px 20px;
        border: none;
    }

    .btn-tambah {
        background-color: #f43f5e;
        color: white;
        border-radius: 20px;
        padding: 5px 20px;
        border: none;
    }

    .btn-edit-custom {
        background-color: #fb923c;
        color: white;
        border-radius: 8px;
        border: none;
        padding: 5px 15px;
    }

    .btn-hapus-custom {
        background-color: #e11d48;
        color: white;
        border-radius: 8px;
        border: none;
        padding: 5px 15px;
    }

    /* DataTables Custom UI */
    .dataTables_wrapper .dataTables_paginate .page-item.active .page-link {
        background-color: #f43f5e !important;
        border-color: #f43f5e !important;
    }
</style>

</head>

<body>

<div class="container">
    <div class="main-card">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="header-title">Data Produk UMKM</h3>
			<div class="d-flex gap-2">
			<a href="index.php?menu=dashboard" class="btn btn-kembali text-decoration-none">Kembali</a>
			<a href="index.php?menu=tambah_produk" class="btn btn-tambah text-decoration-none">Tambah Produk</a>
			</div>
        </div>

        <div class="table-responsive">
            <table id="tabelProduk" class="table table-custom">
                <thead>
                    <tr class="text-center">
                        <th width="5%">No</th>
                        <th width="15%">Gambar</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php $no=1; while($row=mysqli_fetch_assoc($data)){ ?>
                    <tr class="text-center">
                        <td><?= $no++ ?></td>
                        <td>
                            <img src="../admin/gambar/<?= $row['gambar'] ?>" width="60" class="rounded shadow-sm">
                        </td>
                        <td class="fw-bold"><?= $row['nama_produk'] ?></td>
                        <td>Rp <?= number_format($row['harga']) ?></td>
                        <td><?= $row['stok'] ?></td>
                        <td>
                            <a href="index.php?menu=edit_produk&id=<?= $row['id']; ?>" class="btn btn-edit-custom btn-sm">Edit</a>
                            <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-hapus-custom btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    $('#tabelProduk').DataTable({
        pageLength: 5,
        language: {
            search: "🔍 Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            paginate: { previous: "←", next: "→" }
        }
    });
});
</script>

</body>
</html>