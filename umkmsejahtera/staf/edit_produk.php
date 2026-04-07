<?php
include "koneksi.php";

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $query = mysqli_query($koneksi, "SELECT * FROM produk WHERE id = '$id'");
    $d = mysqli_fetch_array($query);
    
    if(!$d) {
        echo "<script>alert('Data produk tidak ditemukan!'); window.location='index.php?menu=produk';</script>";
        exit;
    }
}

if (isset($_POST['update'])) {
    $id_produk   = $_POST['id'];
    $nama        = mysqli_real_escape_string($koneksi, $_POST['nama_produk']);
    $harga       = $_POST['harga'];
    $stok        = $_POST['stok'];
    
    $foto_baru   = $_FILES['gambar']['name'];
    $tmp         = $_FILES['gambar']['tmp_name'];

    // Jika user upload foto baru
    if (!empty($foto_baru)) {
        // Hapus foto lama di folder agar tidak penuh
        if (file_exists("../admin/gambar/" . $d['gambar'])) {
            unlink("../admin/gambar/" . $d['gambar']);
        }
        // Upload foto baru
        move_uploaded_file($tmp, "../admin/gambar/" . $foto_baru);
        $sql = "UPDATE produk SET nama_produk='$nama', harga='$harga', stok='$stok', gambar='$foto_baru' WHERE id='$id_produk'";
    } else {
        // Jika tidak ganti foto, update data teks saja
        $sql = "UPDATE produk SET nama_produk='$nama', harga='$harga', stok='$stok' WHERE id='$id_produk'";
    }

    $update_query = mysqli_query($koneksi, $sql);

    if ($update_query) {
        echo "<script>alert('Yeayy! Perubahan berhasil disimpan ✨'); window.location='index.php?menu=produk';</script>";
    } else {
        echo "<script>alert('Yahhhh, gagal simpan perubahan!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk - UMKM Sejahtera</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #fffaf5; } 
        .card-edit {
            background-color: #ffedd5; 
            border-radius: 20px;
            border-left: 10px solid #fb923c;
            padding: 30px;
            max-width: 600px;
            margin: 30px auto;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }
        .header-title { color: #9a3412; font-weight: bold; text-align: center; }
        .form-label { color: #9a3412; font-weight: 600; }
        .form-control { border-radius: 10px; border: 1px solid #fed7aa; }
        .img-preview {
            width: 120px; height: 120px; object-fit: cover;
            border-radius: 15px; border: 3px solid #fda4af; margin-bottom: 10px;
        }
        .btn-update-custom {
            background-color: #f43f5e; color: white; border-radius: 12px;
            padding: 10px 25px; border: none; font-weight: bold; transition: 0.3s;
        }
        .btn-update-custom:hover { background-color: #e11d48; color: white; transform: translateY(-1px); }
        .btn-batal-custom {
            background-color: #a16207; color: white; border-radius: 12px;
            padding: 10px 25px; border: none; transition: 0.3s; text-decoration: none;
        }
        .btn-batal-custom:hover { background-color: #854d0e; color: white; }
    </style>
</head>
<body>

<div class="container">
    <div class="card card-edit">
        <h3 class="header-title mb-4">Edit Data Produk</h3>
        
        <form action="" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $d['id'] ?>">

            <div class="mb-3">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="nama_produk" class="form-control" value="<?= $d['nama_produk'] ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga (Rp)</label>
                <input type="number" name="harga" class="form-control" value="<?= $d['harga'] ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Stok Barang</label>
                <input type="number" name="stok" class="form-control" value="<?= $d['stok'] ?>" required>
            </div>

            <div class="mb-3 text-center">
                <label class="form-label d-block text-start mb-2">Gambar Produk Saat Ini</label>
                <img src="../admin/gambar/<?= $d['gambar'] ?>" class="img-preview shadow-sm" alt="Gambar Produk">
                <input type="file" name="gambar" class="form-control">
                <small class="text-muted text-start d-block mt-1">*Kosongkan jika tidak ingin mengganti gambar</small>
            </div>

            <div class="d-flex justify-content-center gap-3 mt-4">
                <button type="submit" name="update" class="btn btn-update-custom">SIMPAN PERUBAHAN</button>
                <a href="index.php?menu=produk" class="btn btn-batal-custom">Batal & Kembali</a>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>