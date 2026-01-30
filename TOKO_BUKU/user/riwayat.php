<?php
session_start();
require_once '../classes/Order.php';
require_once '../classes/Utils.php';

// Proteksi: Wajib Login
if (!isset($_SESSION['user_id'])) {
    Utils::redirect('../auth/login.php');
}

$orderClass = new Order();
$userId = $_SESSION['user_id'];

// Ambil pesanan yang sudah FINAL (Selesai atau Dibatalkan)
$db = Database::getInstance()->getConnection();
$stmt = $db->prepare("SELECT * FROM orders WHERE id_user = :uid 
                      AND status_pesanan IN ('Selesai', 'Dibatalkan') 
                      ORDER BY tgl_pesan DESC");
$stmt->execute([':uid' => $userId]);
$historyOrders = $stmt->fetchAll();
?>

<?php include '../views/header.php'; ?>

<style>
    .history-card { transition: 0.3s; border-left: 5px solid transparent; }
    .history-card:hover { transform: scale(1.01); }
    .status-selesai { border-left-color: #198754; }
    .status-dibatalkan { border-left-color: #dc3545; }
    .text-price { font-size: 1.1rem; font-weight: 700; color: #333; }
</style>

<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="fw-bold"><i class="bi bi-clock-history me-2"></i>Riwayat Belanja</h2>
            <p class="text-muted">Daftar transaksi yang telah Anda selesaikan sebelumnya.</p>
        </div>
        <div class="col-md-4 text-md-end align-self-center">
            <a href="pesanan.php" class="btn btn-primary shadow-sm">
                <i class="bi bi-box-seam me-1"></i> Pesanan Aktif
            </a>
        </div>
    </div>

    <?php if (empty($historyOrders)): ?>
        <div class="text-center py-5 bg-white rounded shadow-sm border">
            <i class="bi bi-journal-x display-1 text-muted opacity-25"></i>
            <h5 class="mt-4 text-muted">Belum ada riwayat transaksi.</h5>
            <p class="small text-muted">Ayo mulai belanja buku favoritmu sekarang!</p>
        </div>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($historyOrders as $h): 
                $isSelesai = ($h['status_pesanan'] == 'Selesai');
                $borderClass = $isSelesai ? 'status-selesai' : 'status-dibatalkan';
            ?>
            <div class="col-12">
                <div class="card history-card <?= $borderClass ?> shadow-sm border-0">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-3">
                                <span class="text-muted small d-block">Tanggal Transaksi</span>
                                <strong><?= date('d M Y', strtotime($h['tgl_pesan'])) ?></strong>
                            </div>
                            
                            <div class="col-md-3">
                                <span class="text-muted small d-block">Status</span>
                                <?php if($isSelesai): ?>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">
                                        <i class="bi bi-check-circle-fill me-1"></i> Berhasil
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill">
                                        <i class="bi bi-x-circle-fill me-1"></i> Dibatalkan
                                    </span>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-3">
                                <span class="text-muted small d-block">Total Bayar</span>
                                <span class="text-price"><?= Utils::rp($h['total_bayar']) ?></span>
                            </div>

                            <div class="col-md-3 text-md-end">
                                <button onclick="showDetail(<?= $h['id_order'] ?>)" class="btn btn-outline-dark btn-sm rounded-pill px-3">
                                    Detail Invoice
                                </button>
                                <?php if($isSelesai): ?>
                                    <a href="katalog.php" class="btn btn-sm btn-link text-decoration-none">Beli Lagi?</a>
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
    <div class="modal-dialog">
        <div class="modal-content shadow">
            <div class="modal-header border-bottom-0">
                <h5 class="modal-title fw-bold">Detail Transaksi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body py-0" id="detailBody">
                </div>
            <div class="modal-footer border-top-0">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
async function showDetail(id) {
    const modal = new bootstrap.Modal(document.getElementById('modalDetail'));
    modal.show();
    document.getElementById('detailBody').innerHTML = '<div class="text-center p-4"><div class="spinner-border text-primary spinner-border-sm"></div> Memuat...</div>';
    
    try {
        const response = await fetch(`../admin/actions/order_handler.php?get_detail=${id}`);
        const html = await response.text();
        document.getElementById('detailBody').innerHTML = html;
    } catch (e) {
        document.getElementById('detailBody').innerHTML = '<div class="alert alert-danger">Gagal mengambil data.</div>';
    }
}
</script>

<?php include '../views/footer.php'; ?>