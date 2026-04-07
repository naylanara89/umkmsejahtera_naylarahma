<?php
include "koneksi.php";

// Ambil ID dari URL
$id = $_GET['id'];
$ambil = mysqli_query($conn, "SELECT * FROM staf WHERE id = '$id'");
$d = mysqli_fetch_assoc($ambil);

if(!$d) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='index.php?menu=staf';</script>";
    exit;
}

// Logika Update Staf
if (isset($_POST['update_staf'])) {
    $user_id = $_POST['id'];
    $user    = mysqli_real_escape_string($conn, $_POST['username']);
    $nama    = mysqli_real_escape_string($conn, $_POST['nama']);
    $role    = $_POST['role'];
    
    // Cek apakah ganti password
    $pass    = $_POST['password'];

    if (!empty($pass)) {
        // Jika ganti password
        $sql = "UPDATE staf SET username='$user', password='$pass', nama='$nama', role='$role' WHERE id='$user_id'";
    } else {
        // Jika tidak ganti password
        $sql = "UPDATE staf SET username='$user', nama='$nama', role='$role' WHERE id='$user_id'";
    }

    $update_query = mysqli_query($conn, $sql);

    if ($update_query) {
        echo "<script>
                alert('Perubahan data staf berhasil disimpan 📝');
                window.location='index.php?menu=staf';
              </script>";
    } else {
        echo "<script>alert('Yaaahhh, gagal simpan perubahan data!');</script>";
    }
}
?>

<div class="card shadow-sm border-0 mx-auto" style="border-radius: 15px; max-width: 650px; background-color: #fff1f2; border-left: 10px solid #fb923c;">
    <div class="card-body p-4">
        <h4 class="fw-bold mb-4 text-center" style="color: #9a3412;">
            <i class="bi bi-pencil-square me-2"></i> Edit Data Staf
        </h4>
        
        <form action="" method="POST">
            <input type="hidden" name="id" value="<?= $d['id'] ?>">

            <div class="mb-3">
                <label class="form-label fw-bold" style="color: #be123c;">Username</label>
                <input type="text" name="username" class="form-control" value="<?= $d['username'] ?>" required 
                       style="border-radius: 10px; border: 1px solid #fda4af;">
            </div>
            
            <div class="mb-3">
                <label class="form-label fw-bold" style="color: #be123c;">Password Baru</label>
                <input type="password" name="password" class="form-control shadow-sm" placeholder="Kosongkan jika tidak ganti password"
                       style="border-radius: 10px; border: 1px solid #fda4af;">
                <small class="text-muted">*Kosongkan jika tidak ingin mengganti password lama</small>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold" style="color: #be123c;">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control shadow-sm" value="<?= $d['nama'] ?>" 
                       style="border-radius: 10px; border: 1px solid #fda4af;">
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold" style="color: #be123c;">Role / Posisi</label>
                <select name="role" class="form-select shadow-sm" style="border-radius: 10px; border: 1px solid #fda4af;">
                    <option value="staf" <?= ($d['role'] == 'staf') ? 'selected' : '' ?>>Staf</option>
                    <option value="admin" <?= ($d['role'] == 'admin') ? 'selected' : '' ?>>Admin</option>
                    <option value="pemilik" <?= ($d['role'] == 'pemilik') ? 'selected' : '' ?>>pemilik</option>
                </select>
            </div>

            <div class="d-flex gap-2 justify-content-center">
                <button type="submit" name="update_staf" class="btn btn-danger px-4 shadow-sm" style="border-radius: 20px; font-weight: 600; background-color: #f43f5e; border: none;">
                    <i class="bi bi-save me-1"></i> Simpan Perubahan
                </button>
                <a href="index.php?menu=staf" class="btn btn-secondary px-4 shadow-sm" style="border-radius: 20px; font-weight: 600; background-color: #64748b; border: none;">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>