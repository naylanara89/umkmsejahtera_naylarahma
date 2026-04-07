<footer class="mt-5" style="background-color: #fda4af; color: white; padding: 40px 0; border-top: 5px solid #fb923c;">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold mb-3">UMKM Sejahtera</h5>
                <p class="small" style="line-height: 1.8;">
                    Sistem manajemen katalog produk dan operasional kampus UMKM. 
                    Dikelola dengan sistem integrasi PHP dan Bootstrap 5.
                </p>
                <div class="d-flex gap-3 mt-3">
                    <i class="bi bi-facebook"></i>
                    <i class="bi bi-instagram"></i>
                    <i class="bi bi-whatsapp"></i>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <h5 class="fw-bold mb-3">Sitemap Utama</h5>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <a href="index.php" class="text-white text-decoration-none small">
                            <i class="bi bi-chevron-right me-1"></i> Dashboard Utama
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="index.php?menu=produk" class="text-white text-decoration-none small">
                            <i class="bi bi-chevron-right me-1"></i> Manajemen Produk
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="index.php?menu=staf" class="text-white text-decoration-none small">
                            <i class="bi bi-chevron-right me-1"></i> Data Staf & Anggota
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="index.php?menu=laporan" class="text-white text-decoration-none small">
                            <i class="bi bi-chevron-right me-1"></i> Laporan Penjualan
                        </a>
                    </li>
                </ul>
            </div>

            <div class="col-md-4 mb-4">
                <h5 class="fw-bold mb-3">Aksi Cepat</h5>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <a href="index.php?menu=tambah_produk" class="text-white text-decoration-none small">
                            <i class="bi bi-plus-circle me-1"></i> Input Produk Baru
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="logout.php" class="text-white text-decoration-none small">
                            <i class="bi bi-box-arrow-right me-1"></i> Keluar Sistem
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <hr style="background-color: rgba(255,255,255,0.3);">
        
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <small>&copy; 2026 <strong>UMKM Sejahtera</strong>. All rights reserved.</small>
            </div>
            <div class="col-md-6 text-center text-md-end mt-2 mt-md-0">
                <small>Halaman ini dikelola oleh <strong><?= $user_name ?></strong></small>
            </div>
        </div>
    </div>
</footer>