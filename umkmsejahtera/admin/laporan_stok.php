<?php
include "koneksi.php";
// Query: Mengambil semua data produk untuk cek stok
$query = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY stok ASC");
?>

<div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 20px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: #e47f95;"><i class="bi bi-box-seam-fill me-2"></i>Laporan Stok Barang</h4>
            <p class="text-muted small mb-0">Pantau ketersediaan produk di gudang</p>
        </div>
        <button onclick="window.print()" class="btn text-white px-4 shadow-sm" style="border-radius: 12px; background: #cc557d; border: none;">
            <i class="bi bi-printer me-2"></i>Cetak Stok
        </button>
    </div>

    <div class="table-responsive" style="border-radius: 15px; overflow: hidden;">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr style="background-color: #eb687e; color: white;">
                    <th class="py-3 ps-4">No</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th class="text-center">Sisa Stok</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1; 
                while($row = mysqli_fetch_assoc($query)): 
                    // Logika Status Stok
                    if($row['stok'] <= 5) {
                        $status = '<span class="badge bg-danger">Hampir Habis</span>';
                    } else {
                        $status = '<span class="badge bg-success">Tersedia</span>';
                    }
                ?>
                <tr>
                    <td class="ps-4 text-muted"><?= $no++; ?></td>
                    <td class="fw-bold"><?= $row['nama_produk']; ?></td>
                    <td>Umum</td>
                    <td class="text-center fw-bold"><?= $row['stok']; ?> Unit</td>
                    <td class="text-center"><?= $status; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>