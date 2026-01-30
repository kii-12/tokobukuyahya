<?php
session_start();

// 1. Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../classes/Order.php';
require_once '../classes/Utils.php';

$orderClass = new Order();
$id_order = $_GET['id'] ?? null;

if (!$id_order) {
    Utils::redirect('pesanan.php');
}

// Ambil data pesanan dan detail item
$db = Database::getInstance()->getConnection();
$stmt = $db->prepare("SELECT o.*, u.nama, u.telepon FROM orders o 
                      JOIN users u ON o.id_user = u.id_user 
                      WHERE o.id_order = :id");
$stmt->execute([':id' => $id_order]);
$order = $stmt->fetch();

if (!$order) {
    Utils::redirect('pesanan.php');
}

$items = $orderClass->getOrderDetail($id_order);
?>

<?php include '../views/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 p-0">
            <?php include '../views/sidebar_admin.php'; ?>
        </div>

        <main class="col-md-10 ms-sm-auto px-md-4 py-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="pesanan.php">Pesanan</a></li>
                    <li class="breadcrumb-item active">Update Pengiriman #ORD-<?= $id_order ?></li>
                </ol>
            </nav>

            <div class="row">
                <div class="col-md-7">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <i class="bi bi-geo-alt"></i> Detail Pengiriman
                        </div>
                        <div class="card-body">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="30%">Nama Penerima</td>
                                    <td>: <strong><?= Utils::clean($order['nama']) ?></strong></td>
                                </tr>
                                <tr>
                                    <td>Telepon</td>
                                    <td>: <?= $order['telepon'] ?></td>
                                </tr>
                                <tr>
                                    <td>Alamat Lengkap</td>
                                    <td>: <span class="text-muted"><?= nl2br(Utils::clean($order['alamat_pengiriman'])) ?></span></td>
                                </tr>
                                <tr>
                                    <td>Metode Bayar</td>
                                    <td>: <span class="badge bg-light text-dark border"><?= $order['metode_pembayaran'] ?></span></td>
                                </tr>
                            </table>

                            <hr>
                            <h6>Item yang Dikirim:</h6>
                            <ul class="list-group list-group-flush">
                                <?php foreach ($items as $item): ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <?= $item['judul_buku'] ?> (x<?= $item['jumlah'] ?>)
                                        <span><?= Utils::rp($item['subtotal']) ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-md-5">
                    <div class="card shadow-sm">
                        <div class="card-header bg-dark text-white">
                            <i class="bi bi-gear"></i> Update Status
                        </div>
                        <div class="card-body">
                            <form action="actions/order_handler.php" method="POST">
                                <input type="hidden" name="id_order" value="<?= $id_order ?>">
                                
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Status Pesanan Saat Ini:</label>
                                    <select name="status" class="form-select form-select-lg">
                                        <?php 
                                        $statuses = ['Pending', 'Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'];
                                        foreach ($statuses as $s): ?>
                                            <option value="<?= $s ?>" <?= ($order['status_pesanan'] == $s) ? 'selected' : '' ?>>
                                                <?= $s ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="alert alert-warning small">
                                    <i class="bi bi-exclamation-triangle"></i> 
                                    Mengubah status menjadi <strong>Selesai</strong> berarti dana dianggap sudah diterima dan stok sudah berkurang secara permanen.
                                </div>

                                <div class="d-grid gap-2">
                                    <button type="submit" name="update_status" class="btn btn-success btn-lg">
                                        Simpan Perubahan
                                    </button>
                                    <a href="pesanan.php" class="btn btn-outline-secondary">Kembali</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include '../views/footer.php'; ?>