<?php
session_start();

// 1. Proteksi Halaman Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../classes/Produk.php';
require_once '../classes/Utils.php';

$produkClass = new Produk();
$allBuku = $produkClass->getAll();

// Filter buku yang stoknya di bawah ambang batas (misal: 10)
$stokKritis = array_filter($allBuku, function($b) {
    return $b['stok'] <= 10;
});
?>

<?php include '../views/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 p-0">
            <?php include '../views/sidebar_admin.php'; ?>
        </div>

        <main class="col-md-10 ms-sm-auto px-md-4 py-4">
            <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Manajemen Stok & Inventaris</h1>
                <div class="text-end">
                    <p class="mb-0 text-muted">Ambang Batas Stok Rendah: <strong>10 Unit</strong></p>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card border-danger shadow-sm">
                        <div class="card-body text-center">
                            <h5 class="text-danger">Stok Kritis</h5>
                            <h2 class="display-4 fw-bold"><?= count($stokKritis) ?></h2>
                            <p class="text-muted">Judul buku perlu restock</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="alert alert-info d-flex align-items-center" role="alert">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        <div>
                            Halaman ini digunakan untuk memperbarui stok secara cepat tanpa masuk ke menu edit produk lengkap.
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow">
                <div class="card-header bg-dark text-white">
                    Daftar Inventaris Buku
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Buku</th>
                                    <th>Kategori</th>
                                    <th class="text-center">Stok Saat Ini</th>
                                    <th>Status</th>
                                    <th class="text-center">Aksi Cepat</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($allBuku as $b): ?>
                                <tr>
                                    <td>
                                        <strong><?= Utils::clean($b['judul_buku']) ?></strong><br>
                                        <small><?= $b['penerbit'] ?></small>
                                    </td>
                                    <td><?= $b['nama_kategori'] ?></td>
                                    <td class="text-center">
                                        <span class="h5"><?= $b['stok'] ?></span>
                                    </td>
                                    <td>
                                        <?php if ($b['stok'] <= 0): ?>
                                            <span class="badge bg-dark text-white">Habis</span>
                                        <?php elseif ($b['stok'] <= 10): ?>
                                            <span class="badge bg-danger">Kritis</span>
                                        <?php elseif ($b['stok'] <= 25): ?>
                                            <span class="badge bg-warning text-dark">Menipis</span>
                                        <?php else: ?>
                                            <span class="badge bg-success">Aman</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <form action="actions/produk_handler.php" method="POST" class="d-inline-flex justify-content-center">
                                            <input type="hidden" name="action" value="update_stok">
                                            <input type="hidden" name="id_produk" value="<?= $b['id_produk'] ?>">
                                            <div class="input-group input-group-sm" style="width: 150px;">
                                                <input type="number" name="tambah_stok" class="form-control" placeholder="Tambah..." required min="1">
                                                <button class="btn btn-primary" type="submit" name="submit_stok">
                                                    <i class="bi bi-plus-lg"></i>
                                                </button>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include '../views/footer.php'; ?>