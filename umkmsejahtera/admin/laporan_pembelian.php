<?php
include "koneksi.php";

$tgl_mulai = $_POST['tgl_mulai'] ?? '';
$tgl_selesai = $_POST['tgl_selesai'] ?? '';

// Query paling aman: cuma panggil satu tabel utama
$query_str = "SELECT * FROM produk_masuk"; 

if (!empty($tgl_mulai) && !empty($tgl_selesai)) {
    $query_str .= " WHERE tanggal BETWEEN '$tgl_mulai' AND '$tgl_selesai'";
}

$query_str .= " ORDER BY tanggal DESC";
$query = mysqli_query($koneksi, $query_str);
?>

<div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 25px; background: white;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: #f43f5e;">
                <i class="bi bi-bag-heart-fill me-2"></i>Laporan Pembelian
            </h4>
            <p class="text-muted small mb-0">List stok masuk UMKM Sejahtera ✨</p>
        </div>
        <button onclick="window.print()" class="btn text-white px-4 shadow-sm" style="border-radius: 15px; background: #f43f5e; border: none;">
            Cetak Laporan
        </button>
    </div>

    <form method="POST" class="row g-3 mb-4 p-3 mx-0" style="background-color: #fff1f2; border-radius: 20px;">
        <div class="col-md-5">
            <input type="date" name="tgl_mulai" class="form-control border-0 shadow-sm" style="border-radius: 10px;" value="<?= $tgl_mulai ?>">
        </div>
        <div class="col-md-5">
            <input type="date" name="tgl_selesai" class="form-control border-0 shadow-sm" style="border-radius: 10px;" value="<?= $tgl_selesai ?>">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-dark w-100 shadow-sm" style="border-radius: 10px;">Cari</button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr style="background-color: #fda4af; color: white;">
                    <th class="py-3 ps-4" style="border-top-left-radius: 20px;">No</th>
                    <th>Tanggal</th>
                    <th>Nama Produk</th>
                    <th>Jumlah</th>
                    <th class="pe-4" style="border-top-right-radius: 20px;">Petugas</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1; 
                if ($query && mysqli_num_rows($query) > 0) {
                    while($row = mysqli_fetch_assoc($query)): 
                ?>
                <tr class="border-bottom">
                    <td class="ps-4 py-3"><?= $no++; ?></td>
                    <td><span class="badge rounded-pill bg-light text-dark fw-normal"><?= date('d/m/Y', strtotime($row['tanggal'])) ?></span></td>
                    <td class="fw-bold" style="color: #4b5563;"><?= $row['nama_produk'] ?? 'Produk'; ?></td>
                    <td>
                        <span class="badge px-3 py-2" style="background-color: #fee2e2; color: #ef4444; border-radius: 10px;">
                            + <?= $row['jumlah'] ?? '0'; ?>
                        </span>
                    </td>
                    <td class="pe-4 text-muted">
                        <i class="bi bi-person-circle me-1" style="color: #fda4af;"></i>
                        <?= $_SESSION['nama'] ?? 'naraa'; ?>
                    </td>
                </tr>
                <?php 
                    endwhile; 
                } else {
                    echo "<tr><td colspan='5' class='text-center py-5 text-muted'>Belum ada data untuk ditampilkan.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>