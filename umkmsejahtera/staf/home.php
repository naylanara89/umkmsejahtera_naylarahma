<div class="row text-center mt-4">
    <div class="col-md-4">
        <div class="card shadow-sm p-4 bg-white">
            <h5>Total Produk</h5>
            <h2>
			<?php
			include"total_produk.php";
			?>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm p-4 bg-white">
            <h5>Total Staf</h5>
            <h2> 
			<?php
			include"total_staf.php";
			?>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm p-4 bg-white">
            <h5>Total Penjualan</h5>
            <h2 class="text-info">350</h2>
        </div>
    </div>
</div>

<div class="mt-5 p-5 bg-white shadow-sm rounded">
    <h3>Selamat Datang di Dashboard</h3>
    <p>Halo, <strong><?= $_SESSION['nama']; ?></strong>. Gunakan menu di atas untuk mengelola data UMKM.</p>
</div>