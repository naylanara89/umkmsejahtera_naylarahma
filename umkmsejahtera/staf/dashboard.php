<?php
// 1. Koneksi ke Database
include "koneksi.php";

// 2. Ambil Data Real-time dari Database
$q_produk = mysqli_query($koneksi, "SELECT * FROM produk");
$total_produk = mysqli_num_rows($q_produk);

$q_staf = mysqli_query($koneksi, "SELECT * FROM staf");
$total_staf = mysqli_num_rows($q_staf);

// Data Penjualan (Sementara manual, nanti bisa ditarik dari tabel transaksi)
$total_penjualan = 350; 
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="container-fluid">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card card-stats p-4 text-center">
                <h5 class="text-muted">Total Produk</h5>
                <h2 class="fw-bold"><?= $total_produk; ?></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-stats p-4 text-center">
                <h5 class="text-muted">Total Staf</h5>
                <h2 class="fw-bold"><?= $total_staf; ?></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-stats p-4 text-center">
                <h5 class="text-muted">Total Penjualan</h5>
                <h2 class="fw-bold"><?= $total_penjualan; ?></h2>
            </div>
        </div>
    </div>

    <div class="card card-welcome mt-5 p-5">
        <h2 class="fw-bold" style="color: #9a3412;">Selamat Datang Kembali!</h2>
        <p class="fs-5" style="color: #c2410c;">
            Senang melihatmu lagi, <strong><?= $_SESSION['nama'] ?? 'Naraa'; ?></strong>. 
            Yuk, mulai kelola data UMKM hari ini dengan penuh semangat!
        </p>
    </div>

    <div class="card shadow-sm border-0 mt-4 p-4" style="border-radius: 20px; background-color: #ffffff; border-bottom: 5px solid #fda4af;">
        <h5 class="fw-bold text-muted mb-4">
            <i class="bi bi-graph-up-arrow me-2"></i> Tren Penjualan Mingguan
        </h5>
        <canvas id="myChart" style="width:100%; max-height:300px;"></canvas>
    </div>
</div>
<div class="row g-4 mt-2">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm" style="border-radius: 20px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3" style="color: #9a3412;">
                        <i class="bi bi-exclamation-triangle me-2 text-warning"></i>Peringatan Stok
                    </h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="text-muted small text-uppercase">
                                <tr>
                                    <th>Nama Produk</th>
                                    <th>Sisa Stok</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Mengambil produk yang stoknya kurang dari 10
                                $q_stok = mysqli_query($koneksi, "SELECT * FROM produk WHERE stok < 10 ORDER BY stok ASC LIMIT 5");
                                if(mysqli_num_rows($q_stok) > 0) {
                                    while($s = mysqli_fetch_assoc($q_stok)) {
                                ?>
                                <tr>
                                    <td class="fw-bold"><?= $s['nama_produk'] ?></td>
                                    <td><span class="badge bg-danger rounded-pill"><?= $s['stok'] ?> Unit</span></td>
                                    <td><a href="index.php?menu=edit_produk&id=<?= $s['id'] ?>" class="btn btn-outline-warning btn-sm border-0"><i class="bi bi-pencil-square"></i> Update</a></td>
                                </tr>
                                <?php 
                                    }
                                } else {
                                    echo "<tr><td colspan='3' class='text-center text-muted py-3'>Semua stok produk aman!</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card border-0 shadow-sm p-4 text-white" style="border-radius: 20px; background: linear-gradient(135deg, #fda4af 0%, #f43f5e 100%);">
                <h5 class="fw-bold mb-4"><i class="bi bi-lightning-charge me-2"></i>Akses Cepat</h5>
                <div class="d-grid gap-3">
                    <a href="index.php?menu=tambah_produk" class="btn btn-light fw-bold py-2 shadow-sm" style="color: #f43f5e; border-radius: 12px; border:none;">
                        <i class="bi bi-plus-circle me-2"></i>Input Produk Baru
                    </a>
                    <a href="index.php?menu=transaksimasuk" class="btn btn-light fw-bold py-2 shadow-sm" style="color: #f43f5e; border-radius: 12px; border:none;">
                        <i class="bi bi-cart-plus me-2"></i>Barang Masuk
                    </a>
                    <a href="index.php?menu=laporan_penjualan" class="btn btn-outline-light py-2" style="border-radius: 12px; border-width: 2px;">
                        <i class="bi bi-file-earmark-bar-graph me-2"></i>Cek Laporan
                    </a>
                </div>
            </div>
        </div>
    </div>
<script>
// Logika Grafik Chart.js
const ctx = document.getElementById('myChart');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
        datasets: [{
            label: 'Penjualan (Rp)',
            data: [120000, 190000, 300000, 250000, 280000, 450000, 350000],
            borderColor: '#f43f5e',
            backgroundColor: 'rgba(253, 164, 191, 0.2)',
            borderWidth: 3,
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>

<style>
    /* Style Tambahan agar serasi dengan index.php kamu */
    .card-stats {
        border: none;
        border-radius: 15px;
        background-color: #ffffff;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        border-bottom: 4px solid #fda4af;
        transition: 0.3s;
    }
    .card-stats:hover { transform: translateY(-5px); }
    .card-welcome {
        border: none;
        border-radius: 20px;
        background-color: #ffedd5; 
        border-left: 8px solid #fb923c;
    }
</style>