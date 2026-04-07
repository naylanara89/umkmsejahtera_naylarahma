<?php
include "koneksi.php";

// Logika Hapus Staf
if (isset($_GET['hapus'])) {
    $id_hapus = $_GET['hapus'];
    $hapus = mysqli_query($conn, "DELETE FROM staf WHERE id = '$id_hapus'");
    
    if($hapus){
        echo "<script>
                alert('yey! Staf berhasil dihapus.');
                window.location='index.php?menu=staf';
              </script>";
    } else {
        echo "<script>alert('yaah, gagal hapus staf!');</script>";
    }
}

// Ambil data dari tabel 'staf'
$query = mysqli_query($koneksi, "SELECT * FROM staf ORDER BY id DESC");
?>

<div class="card shadow-sm border-0" style="border-radius: 15px; background-color: #fff1f2; border-left: 10px solid #fb923c;">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold" style="color: #9a3412;">👥 Manajemen Staf UMKM</h4>
            
            <div class="d-flex gap-2">
                <a href="index.php" class="btn btn-secondary px-4 shadow-sm" style="border-radius: 20px; font-weight: 600; background-color: #94a3b8; border: none;">
                    <i class="bi bi-house-door-fill me-1"></i> Dashboard
                </a>
                
                <a href="index.php?menu=tambah_staf" class="btn btn-danger px-4 shadow-sm" style="border-radius: 20px; font-weight: 600; background-color: #f43f5e; border: none;">
                    <i class="bi bi-plus-circle-fill me-1"></i> Tambah Staf Baru
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table id="tabelStaf" class="table table-hover bg-white rounded shadow-sm w-100">
                <thead style="background-color: #fda4af; color: white;">
                    <tr class="text-center align-middle">
                        <th style="border-radius: 15px 0 0 0;">No</th>
                        <th>Username</th>
                        <th>Nama Lengkap</th>
                        <th>Role / Posisi</th>
                        <th style="border-radius: 0 15px 0 0;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; while($row = mysqli_fetch_assoc($query)){ ?>
                    <tr class="text-center align-middle">
                        <td><?= $no++ ?></td>
                        <td><strong style="color: #be123c;"><?= $row['username'] ?></strong></td>
                        <td class="text-start"><?= $row['nama'] ?></td>
                        <td>
                            <span class="badge p-2 shadow-sm" style="border-radius: 10px; background-color: #fecdd3; color: #9f1239; border: 1px solid #fda4af;">
                                <i class="bi bi-person-badge-fill me-1"></i> <?= strtoupper($row['role']) ?>
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-2 justify-content-center">
                                <a href="index.php?menu=edit_staf&id=<?= $row['id'] ?>" class="btn btn-sm shadow-sm px-3" style="border-radius: 15px; background-color: #ffedd5; color: #9a3412; border: 1px solid #fed7aa;">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <a href="index.php?menu=staf&hapus=<?= $row['id'] ?>" class="btn btn-sm shadow-sm px-3" style="border-radius: 15px; background-color: #ffe4e6; color: #be123c; border: 1px solid #fecdd3;" onclick="return confirm('Yakin ingin menghapus staf ini?')">
                                    <i class="bi bi-trash3-fill"></i> Hapus
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#tabelStaf').DataTable({
            "language": {
                "lengthMenu": "Tampilkan _MENU_ data",
                "search": "Cari:",
                "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ staf",
                "paginate": {
                    "next": "Next",
                    "previous": "Prev"
                }
            },
            "pageLength": 5
        });
    });
</script>