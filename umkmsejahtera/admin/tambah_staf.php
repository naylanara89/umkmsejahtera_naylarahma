<?php
include "koneksi.php";

// Logika Simpan Staf Baru
if (isset($_POST['simpan_staf'])) {
    $user = mysqli_real_escape_string($koneksi, $_POST['username']);
    $pass = $_POST['password']; // Di sini password biasa, disarankan pakai password_hash jika untuk produksi
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $role = $_POST['role'];

    $simpan = mysqli_query($koneksi, "INSERT INTO staf (username, password, nama, role) 
                                 VALUES ('$user', '$pass', '$nama', '$role')");

    if($simpan){
        echo "<script>
                alert('Yayy! Staf baru berhasil ditambahkan ✨');
                window.location='index.php?menu=staf';
              </script>";
    } else {
        echo "<script>alert('Waduh, gagal tambah staf! Cek database.');</script>";
    }
}
?>

<div class="card shadow-sm border-0 mx-auto" style="border-radius: 15px; max-width: 650px; background-color: #ffedd5;">
    <div class="card-body p-4">
        <h4 class="fw-bold mb-4 text-center" style="color: #9a3412;">
            <i class="bi bi-person-plus-fill me-2"></i> Tambah Staf Baru
        </h4>
        
        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label fw-bold" style="color: #9a3412;">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Contoh: naraa_admin" required 
                       style="border-radius: 10px; border: 1px solid #fed7aa;">
                <small class="text-muted">*Username harus unik dan tidak boleh ada spasi</small>
            </div>
            
            <div class="mb-3">
                <label class="form-label fw-bold" style="color: #9a3412;">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukan password minimal 6 karakter" required 
                       style="border-radius: 10px; border: 1px solid #fed7aa;">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold" style="color: #9a3412;">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" placeholder="Contoh: Naraa Almeera" 
                       style="border-radius: 10px; border: 1px solid #fed7aa;">
                <small class="text-muted">*Kolom ini opsional (boleh dikosongkan)</small>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold" style="color: #9a3412;">Role / Posisi</label>
                <select name="role" class="form-select" style="border-radius: 10px; border: 1px solid #fed7aa;">
                    <option value="staf" selected>Staf</option>
                    <option value="admin">Admin</option>
					<option value="pemilik">Pemilik/CEO</option>
                </select>
                <small class="text-muted">*Role default adalah admin (sesuai tabel)</small>
            </div>

            <div class="d-flex gap-2 justify-content-center">
                <button type="submit" name="simpan_staf" class="btn btn-danger px-5 shadow-sm" style="border-radius: 20px; font-weight: 600;">
                    <i class="bi bi-save me-1"></i> Simpan Data
                </button>
                <a href="index.php?menu=staf" class="btn btn-secondary px-5 shadow-sm" style="border-radius: 20px; font-weight: 600;">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>