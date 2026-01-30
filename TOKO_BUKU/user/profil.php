<?php
session_start();
require_once '../classes/User.php';
require_once '../classes/Utils.php';

// Proteksi: Wajib Login
if (!isset($_SESSION['user_id'])) {
    Utils::redirect('../auth/login.php');
}

$userClass = new User();
$userData = $userClass->getById($_SESSION['user_id']);

// Cek apakah key ada, jika tidak beri nilai string kosong agar tidak error Warning
$namaUser = $userData['nama_lengkap'] ?? ($userData['nama'] ?? 'User');
$telpUser = $userData['no_telp'] ?? ($userData['telepon'] ?? '');
$fotoUser = $userData['foto_profil'] ?? '';
?>

<?php include '../views/header.php'; ?>

<style>
    .profile-card { border: none; border-radius: 15px; }
    .profile-img-container { position: relative; width: 140px; height: 140px; margin: 0 auto; }
    .profile-img { width: 140px; height: 140px; object-fit: cover; border-radius: 50%; border: 4px solid #fff; box-shadow: 0 5px 15px rgba(0,0,0,0.08); }
    .nav-pills .nav-link { color: #555; font-weight: 500; padding: 10px 15px; border-radius: 8px; transition: 0.2s; }
    .nav-pills .nav-link:hover { background-color: #f8f9fa; color: #0044ff; }
    .nav-pills .nav-link.active { background-color: #0044ff; color: #fff; }
</style>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card profile-card shadow-sm text-center p-4">
                <div class="profile-img-container mb-3">
                    <img src="../public/uploads/<?= !empty($fotoUser) ? $fotoUser : 'default_user.png' ?>" 
                         class="profile-img" id="previewFoto"
                         onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($namaUser) ?>&background=0044ff&color=fff'">
                </div>
                <h5 class="fw-bold mb-1"><?= Utils::clean($namaUser) ?></h5>
                <p class="text-muted small mb-4"><?= $userData['email'] ?></p>
                
                <div class="nav flex-column nav-pills text-start">
                    <a href="profil.php" class="nav-link active mb-2"><i class="bi bi-person-gear me-2"></i> Pengaturan Profil</a>
                    <a href="pesanan.php" class="nav-link mb-2"><i class="bi bi-bag-check me-2"></i> Pesanan Saya</a>
                    <hr class="my-3">
                    <a href="../auth/logout.php" class="nav-link text-danger" onclick="return confirm('Yakin ingin keluar?')">
                        <i class="bi bi-box-arrow-right me-2"></i> Keluar Akun
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card profile-card shadow-sm">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-4">Data Pribadi</h4>

                    <?php if ($msg = Utils::getFlash('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show border-0 small mb-4" role="alert">
                            <?= $msg ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($msg = Utils::getFlash('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show border-0 small mb-4" role="alert">
                            <?= $msg ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form action="actions/profile_action.php" method="POST" enctype="multipart/form-data">
                        <div class="row g-3">
                            <div class="col-12 mb-2">
                                <label class="form-label small fw-bold">Foto Profil Baru</label>
                                <input type="file" name="foto_profil" class="form-control" accept="image/*" onchange="previewImage(this)">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Nama Lengkap</label>
                                <input type="text" name="nama_lengkap" class="form-control" value="<?= Utils::clean($namaUser) ?>" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Nomor WhatsApp/Telepon</label>
                                <input type="text" name="no_telp" class="form-control" value="<?= $telpUser ?>" placeholder="08xxxxxxxx">
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-bold text-muted">Email (ID Login)</label>
                                <input type="email" class="form-control bg-light" value="<?= $userData['email'] ?>" readonly>
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-bold">Alamat Lengkap Pengiriman</label>
                                <textarea name="alamat" class="form-control" rows="3"><?= Utils::clean($userData['alamat'] ?? '') ?></textarea>
                            </div>

                            <div class="col-12 mt-4">
                                <button type="submit" name="update_profile" class="btn btn-primary px-4 fw-bold">Simpan Perubahan</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewFoto').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php include '../views/footer.php'; ?>