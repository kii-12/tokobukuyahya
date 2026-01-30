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

// Ambil semua pesanan dari database
$db = Database::getInstance()->getConnection();
$query = "SELECT o.*, u.nama FROM orders o 
          JOIN users u ON o.id_user = u.id_user 
          ORDER BY o.tgl_pesan DESC";
$allOrders = $db->query($query)->fetchAll();
?>

<?php include '../views/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 p-0">
            <?php include '../views/sidebar_admin.php'; ?>
        </div>

        <main class="col-md-10 ms-sm-auto px-md-4 py-4">
            <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Daftar Pesanan Masuk</h1>
            </div>

            <?php if ($msg = Utils::getFlash('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= $msg ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card shadow">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID Order</th>
                                    <th>Tanggal</th>
                                    <th>Pelanggan</th>
                                    <th>Total Bayar</th>
                                    <th>Metode</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($allOrders as $o): ?>
                                <tr>
                                    <td>#ORD-<?= $o['id_order'] ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($o['tgl_pesan'])) ?></td>
                                    <td><strong><?= Utils::clean($o['nama']) ?></strong></td>
                                    <td><?= Utils::rp($o['total_bayar']) ?></td>
                                    <td><?= strtoupper($o['metode_pembayaran']) ?></td>
                                    <td>
                                        <?php 
                                            $badge = 'bg-secondary';
                                            if($o['status_pesanan'] == 'Pending') $badge = 'bg-warning text-dark';
                                            if($o['status_pesanan'] == 'Diproses') $badge = 'bg-info';
                                            if($o['status_pesanan'] == 'Dikirim') $badge = 'bg-primary';
                                            if($o['status_pesanan'] == 'Selesai') $badge = 'bg-success';
                                            if($o['status_pesanan'] == 'Dibatalkan') $badge = 'bg-danger';
                                        ?>
                                        <span class="badge <?= $badge ?>"><?= $o['status_pesanan'] ?></span>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" 
                                                onclick="viewDetail(<?= $o['id_order'] ?>)">
                                            <i class="bi bi-eye"></i> Detail
                                        </button>
                                        <a href="pengiriman.php?id=<?= $o['id_order'] ?>" class="btn btn-sm btn-outline-dark">
                                            <i class="bi bi-truck"></i> Update
                                        </a>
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

<div class="modal fade" id="modalDetail" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Rincian Belanja</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detailContent">
                <div class="text-center">Memuat data...</div>
            </div>
        </div>
    </div>
</div>

<script>
async function viewDetail(orderId) {
    const modal = new bootstrap.Modal(document.getElementById('modalDetail'));
    modal.show();
    
    // Kita asumsikan ada endpoint API sederhana atau kita bisa pakai fetch ke handler
    try {
        const response = await fetch(`actions/order_handler.php?get_detail=${orderId}`);
        const data = await response.html(); // Atau JSON tergantung handler Anda
        document.getElementById('detailContent').innerHTML = data;
    } catch (error) {
        document.getElementById('detailContent').innerHTML = "Gagal memuat detail.";
    }
}
</script>

<?php include '../views/footer.php'; ?>