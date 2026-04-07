<?php
include "koneksi.php";
// Query: Mengambil data produk (sebagai simulasi penjualan)
$query = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY nama_produk ASC");
?>

<div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 20px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: #f43f5e;"><i class="bi bi-graph-up-arrow me-2"></i>Laporan Penjualan</h4>
            <p class="text-muted small mb-0">Ringkasan transaksi keluar UMKM Sejahtera</p>
        </div>
        <button onclick="window.print()" class="btn text-white px-4 shadow-sm" style="border-radius: 12px; background: #f43f5e; border: none;">
            <i class="bi bi-printer me-2"></i>Cetak Laporan
        </button>
    </div>

    <div class="table-responsive" style="border-radius: 15px; overflow: hidden;">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr style="background-color: #f43f5e; color: white;">
                    <th class="py-3 ps-4">No</th>
                    <th>Tanggal</th>
                    <th>Nama Produk</th>
                    <th>Harga Terjual</th>
                    <th class="text-center">Jumlah</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1; 
                $grand_total = 0;
                while($row = mysqli_fetch_assoc($query)): 
                    $total_row = $row['harga'] * 2; // Contoh kalkulasi dummy
                    $grand_total += $total_row;
                ?>
                <tr>
                    <td class="ps-4 text-muted"><?= $no++; ?></td>
                    <td><?= date('d/m/Y'); ?></td>
                    <td class="fw-bold"><?= $row['nama_produk']; ?></td>
                    <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                    <td class="text-center">2</td> <td class="fw-bold text-danger">Rp <?= number_format($total_row, 0, ',', '.'); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
            <tfoot class="table-light">
                <tr>
                    <td colspan="5" class="text-end fw-bold py-3">Total Pendapatan:</td>
                    <td class="fw-bold text-danger py-3">Rp <?= number_format($grand_total, 0, ',', '.'); ?></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>