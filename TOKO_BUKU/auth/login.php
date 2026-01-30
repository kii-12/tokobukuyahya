<?php
session_start();

// Menggunakan __DIR__ untuk menjamin path yang akurat sesuai struktur folder Anda
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../classes/Utils.php';
require_once __DIR__ . '/middleware.php';

// Proteksi: User yang sudah login tidak boleh mengakses halaman login lagi
Middleware::guestOnly();

if (isset($_POST['login'])) {
    // Sanitasi input menggunakan Utils
    $email = Utils::clean($_POST['email']);
    $password = $_POST['password'];

    // ==========================================================
    // LOGIKA AKUN ADMIN LANGSUNG (GAMPANG)
    // ==========================================================
    if ($email === 'admin@gmail.com' && $password === 'admin123') {
        $_SESSION['user_id']     = 999; // ID dummy
        $_SESSION['nama']        = 'Super Admin';
        $_SESSION['role']        = 'admin';
        $_SESSION['foto_profil'] = 'default.png';

        Utils::setFlash('success', 'Berhasil masuk sebagai Super Admin!');
        header("Location: ../admin/index.php");
        exit;
    }
    // ==========================================================

    $db = Database::getInstance()->getConnection();
    
    // Ambil data user berdasarkan email dari database
    $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // Verifikasi Password menggunakan hash BCRYPT
    if ($user && password_verify($password, $user['password'])) {
        // Inisialisasi Session Data
        $_SESSION['user_id']     = $user['id_user'];
        $_SESSION['nama']        = $user['nama'];
        $_SESSION['role']        = $user['role'];
        $_SESSION['foto_profil'] = $user['foto_profil'];

        // Redirect berdasarkan Role
        if ($user['role'] === 'admin') {
            Utils::setFlash('success', 'Selamat datang kembali, Admin ' . $user['nama']);
            header("Location: ../admin/index.php");
        } else {
            Utils::setFlash('success', 'Halo ' . $user['nama'] . ', selamat berbelanja!');
            header("Location: ../user/index.php");
        }
        exit;
    } else {
        $error = "Email atau Password yang Anda masukkan salah.";
    }
}
?>

<?php include __DIR__ . '/../views/header.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center align-items-center" style="min-height: 75vh;">
        <div class="col-md-5 col-lg-4">
            
            <?php if ($msg = Utils::getFlash('success')): ?>
                <div class="alert alert-success border-0 shadow-sm mb-4 small alert-dismissible fade show">
                    <i class="bi bi-check-circle me-2"></i> <?= $msg ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger border-0 shadow-sm mb-4 small">
                    <i class="bi bi-exclamation-circle me-2"></i> <?= $error ?>
                </div>
            <?php endif; ?>

            <div class="card shadow border-0" style="border-radius: 20px;">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="bg-primary text-white d-inline-block rounded-circle p-3 mb-3 shadow-sm">
                            <i class="bi bi-person-lock fs-2"></i>
                        </div>
                        <h3 class="fw-bold">Login</h3>
                        <p class="text-muted small">Selamat Datang: <b>Silakan masuk</b> / <b></b></p>
                    </div>

                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" class="form-control border-start-0 ps-0" placeholder="nama@email.com" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-lock"></i></span>
                                <input type="password" name="password" class="form-control border-start-0 ps-0" placeholder="••••••••" required>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" name="login" class="btn btn-primary py-2 fw-bold shadow-sm rounded-3">
                                Masuk Sekarang
                            </button>
                        </div>
                    </form>

                    <div class="text-center mt-4 pt-2">
                        <p class="small text-muted mb-0">Belum memiliki akun?</p>
                        <a href="registrasi.php" class="text-decoration-none fw-bold text-primary">Daftar Akun Baru</a>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <a href="../user/index.php" class="text-muted small text-decoration-none">
                    <i class="bi bi-arrow-left"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../views/footer.php'; ?>