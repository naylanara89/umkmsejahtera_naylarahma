<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "koneksi.php";
?>

<div class="card border-0 shadow-sm" style="border-radius: 15px;">
    <div class="card-body p-4">
        <h4 class="fw-bold mb-4" style="color: #b04b5a;">
            <i class="bi bi-box-seam me-2"></i>Transaksi Barang Masuk
        </h4>

        <form action="tambah_keranjang.php" method="POST" class="row g-3">
            <div class="col-md-5">
                <label class="form-label fw-bold">Pilih Produk</label>
                <select name="id_produk" class="form-select" required>
                    <option value="">-- Pilih Produk --</option>
                    <?php
                    // Mengambil data produk dari database menggunakan variabel $koneksi
                    $ambil_produk = mysqli_query($koneksi, "SELECT * FROM produk");
                    while ($row = mysqli_fetch_assoc($ambil_produk)) {
                        echo "<option value='$row[id]'>$row[nama_produk] (Stok: $row[stok])</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Jumlah Masuk</label>
                <input type="number" name="jumlah" class="form-control" placeholder="0" min="1" required>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-danger w-100" style="background-color: #f84c6b; border: none; height: 38px;">
                    <i class="bi bi-plus-lg me-1"></i> Tambah
                </button>
            </div>
        </form>

        <div class="mt-5">
            <h5 class="fw-bold mb-3" style="color: #666;">Isi Keranjang Sementara</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead style="background-color: #ffc1cc; color: #b04b5a;">
                        <tr>
                            <th width="50">No</th>
                            <th>Nama Produk</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        // Mengecek apakah ada data di dalam session keranjang
                        if (isset($_SESSION['keranjang']) && !empty($_SESSION['keranjang'])) {
                            foreach ($_SESSION['keranjang'] as $id_produk => $jumlah) {
                                // Ambil detail produk berdasarkan ID dari session
                                $ambil = mysqli_query($koneksi, "SELECT * FROM produk WHERE id = '$id_produk'");
                                $pecah = mysqli_fetch_assoc($ambil);
                                
                                if ($pecah) { 
                        ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><?= $pecah['nama_produk']; ?></td>
                                        <td class="text-center"><?= $jumlah; ?></td>
                                        <td class="text-center">
                                            <a href="hapus_keranjang.php?id=<?= $id_produk; ?>" 
                                               class="btn btn-sm btn-outline-danger" 
                                               onclick="return confirm('Hapus dari keranjang?')">
                                                <i class="bi bi-trash"></i> Hapus
                                            </a>
                                        </td>
                                    </tr>
                        <?php 
                                }
                            } 
                        } else {
                            echo "<tr><td colspan='4' class='text-center text-muted p-4'>Belum ada barang yang ditambahkan.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if (isset($_SESSION['keranjang']) && !empty($_SESSION['keranjang'])): ?>
            <div class="d-flex justify-content-end mt-4">
                <a href="simpan_transaksi.php" class="btn btn-success px-4" style="border-radius: 8px;">
                    <i class="bi bi-cloud-arrow-up me-2"></i>Simpan Transaksi & Update Stok
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>