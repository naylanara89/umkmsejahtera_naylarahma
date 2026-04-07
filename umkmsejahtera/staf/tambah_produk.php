<?php
include "koneksi.php";

// INI BAGIAN PROSES (Langsung di sini biar ga ribet)
if (isset($_POST['simpan'])) {
    $nama   = $_POST['nama_produk'];
    $harga  = $_POST['harga'];
    $stok   = $_POST['stok'];
    
    // Proses Gambar
    $foto   = $_FILES['gambar']['name'];
    $tmp    = $_FILES['gambar']['tmp_name'];
    $path   = "../admin/gambar/" . $foto;

    if (move_uploaded_file($tmp, $path)) {
        $query = mysqli_query($koneksi, "INSERT INTO produk (nama_produk, harga, stok, gambar) VALUES ('$nama', '$harga', '$stok', '$foto')");
        
        if ($query) {
            echo "<script>alert('Data Berhasil Disimpan!'); window.location='index.php?menu=produk';</script>";
        } else {
            echo "<script>alert('Gagal simpan ke database!');</script>";
        }
    } else {
        echo "<script>alert('Gagal upload gambar! Pastikan folder GAMBAR sudah ada');</script>";
    }
}
?>

<div class="card shadow-sm border-0" style="border-radius: 15px; background-color: #fff1f2;">
    <div class="card-body p-4">
        <h4 class="fw-bold mb-4" style="color: #9a3412;">✨ Tambah Produk Baru</h4>
        
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label fw-bold">Nama Produk</label>
                <input type="text" name="nama_produk" class="form-control" required style="border-radius: 10px;">
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Harga</label>
                    <input type="number" name="harga" class="form-control" required style="border-radius: 10px;">
                </div>
                <div class="col-md-6 mb-3">
                    <input type="hidden" name="stok" class="form-control" required style="border-radius: 10px;">
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Foto Produk</label>
                <input type="file" name="gambar" class="form-control" required style="border-radius: 10px;">
            </div>

            <div class="d-flex gap-2">
                <button type="submit" name="simpan" class="btn btn-danger px-4" style="border-radius: 20px;">Simpan Produk</button>
                <a href="index.php?menu=produk" class="btn btn-secondary px-4" style="border-radius: 20px;">Batal</a>
            </div>
        </form>
    </div>
</div>