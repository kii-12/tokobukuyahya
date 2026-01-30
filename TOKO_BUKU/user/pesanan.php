<?php
session_start();
require_once '../classes/Order.php';
require_once '../classes/Utils.php';
require_once '../config/Database.php';

// Proteksi: Wajib Login
if (!isset($_SESSION['user_id'])) {
    Utils::redirect('../auth/login.php');
}

$orderClass = new Order();
$userId = $_SESSION['user_id'];

// Ambil pesanan aktif
$activeOrders = $orderClass->getUserActiveOrders($userId);
?>

<?php include '../views/header.php'; ?>

<style>
    .order-card { border-radius: 12px; transition: all 0.3s ease; border: 1px solid #eee; }
    .order-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important; }
    .status-badge { font-size: 0.75rem; letter-spacing: 0.5px; text-transform: uppercase; font-weight: 700; }
    .modal-content { border-radius: 15px; overflow: hidden; }
    .item-row { border-bottom: 1px solid #f8f9fa; padding: 10px 0; }
    .item-row:last-child { border-bottom: none; }
</style>

<div class="container py-5" style="min-height: 80vh;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Pesanan Saya</h2>
            <p class="text-muted small">Kelola dan pantau pengiriman buku Anda</p>
        </div>
        <a href="riwayat.php" class="btn btn-light border btn-sm rounded-pill px-3 shadow-sm">
            <i class="bi bi-clock-history me-1"></i> Riwayat Belanja
        </a>
    </div>

    <?php if ($msg = Utils::getFlash('success')): ?>
        <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show mb-4 rounded-3">
            <i class="bi bi-check-circle-fill me-2"></i> <?= $msg ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (empty($activeOrders)): ?>
        <div class="text-center py-5 bg-white rounded-4 shadow-sm border">
            <div class="mb-3">
                <i class="bi bi-box-seam text-muted" style="font-size: 4rem; opacity: 0.2;"></i>
            </div>
            <h5 class="text-dark fw-bold">Belum Ada Pesanan Aktif</h5>
            <p class="text-muted small">Sepertinya Anda belum memesan buku baru hari ini.</p>
            <a href="katalog.php" class="btn btn-primary px-4 rounded-pill mt-2">Jelajahi Katalog</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($activeOrders as $o): ?>
            <div class="col-12">
                <div class="card order-card border-0 shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3 border-0">
                        <div>
                            <span class="text-muted x-small text-uppercase fw-bold" style="font-size: 0.65rem;">ID TRANSAKSI</span>
                            <h6 class="fw-bold text-primary mb-0">#ORD-<?= $o['id_order'] ?></h6>
                        </div>
                        <?php 
                            $status = $o['status_pesanan'];
                            $badgeClass = 'bg-warning text-dark'; 
                            if($status == 'Diproses') $badgeClass = 'bg-info text-white';
                            if($status == 'Dikirim') $badgeClass = 'bg-primary text-white';
                        ?>
                        <span class="badge status-badge <?= $badgeClass ?> rounded-pill px-3 py-2">
                            <?= $status ?>
                        </span>
                    </div>
                    <div class="card-body pt-0">
                        <hr class="mt-0 opacity-5">
                        <div class="row align-items-center">
                            <div class="col-md-7">
                                <div class="row g-2">
                                    <div class="col-6">
                                        <small class="text-muted d-block">Tanggal Pesan</small>
                                        <span class="fw-semibold small"><?= date('d M Y, H:i', strtotime($o['tgl_pesan'])) ?></span>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted d-block">Pembayaran</small>
                                        <span class="fw-semibold small text-uppercase"><?= $o['metode_pembayaran'] ?></span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <h5 class="fw-bold text-danger mb-0">
                                        <span class="text-muted fw-normal fs-6">Total Tagihan:</span> <?= Utils::rp($o['total_bayar']) ?>
                                    </h5>
                                </div>
                            </div>
                            <div class="col-md-5 text-md-end mt-4 mt-md-0">
                                <button onclick="showDetail(<?= $o['id_order'] ?>)" class="btn btn-sm btn-outline-dark rounded-pill px-3 me-2">
                                    <i class="bi bi-list-ul me-1"></i> Rincian Produk
                                </button>
                                
                                <?php if($status == 'Dikirim'): ?>
                                    <form action="actions/order_user_action.php" method="POST" class="d-inline">
                                        <input type="hidden" name="id_order" value="<?= $o['id_order'] ?>">
                                        <button type="submit" name="konfirmasi_selesai" class="btn btn-sm btn-success rounded-pill px-3 shadow-sm" 
                                                onclick="return confirm('Sudah menerima paket buku Anda?')">
                                            Konfirmasi Terima
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<div class="modal fade" id="modalDetail" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header border-0 bg-dark text-white p-4">
                <div>
                    <h5 class="modal-title fw-bold mb-0" id="modalTitle">Rincian Belanja</h5>
                    <small class="opacity-75" id="modalSubTitle">Detail produk dan alamat pengiriman</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0" id="detailBody">
                </div>
            <div class="modal-footer border-0 p-3">
                <button type="button" class="btn btn-light border rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
async function showDetail(id) {
    const modalBody = document.getElementById('detailBody');
    const modal = new bootstrap.Modal(document.getElementById('modalDetail'));
    
    modal.show();
    modalBody.innerHTML = `
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status"></div>
            <p class="mt-2 text-muted">Sinkronisasi data...</p>
        </div>
    `;
    
    try {
        const response = await fetch(`../admin/actions/order_handler.php?get_detail=${id}`);
        if (!response.ok) throw new Error('Gagal memuat data');
        const html = await response.text();
        modalBody.innerHTML = html;
    } catch (e) {
        modalBody.innerHTML = `<div class="p-4 text-center text-danger"><i class="bi bi-exclamation-triangle"></i> Terjadi kesalahan saat memuat detail pesanan.</div>`;
    }
}
</script>

<?php include '../views/footer.php'; ?>