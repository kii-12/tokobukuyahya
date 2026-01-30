<?php
session_start();
require_once '../classes/Utils.php';
require_once '../classes/Produk.php';
require_once '../classes/User.php';
require_once '../auth/middleware.php';

// Proteksi: Harus login untuk checkout
Middleware::auth();

$produkClass = new Produk();
$userClass = new User();

// Ambil data user untuk auto-fill form
$userData = $userClass->getById($_SESSION['user_id']);

/**
 * LOGIKA PENANGANAN ITEM CHECKOUT
 * Mendukung Keranjang (Session) DAN Beli Sekarang (GET direct_id)
 */
$items = [];
$isDirect = false;

if (isset($_GET['direct_id'])) {
    // Mode "Beli Sekarang"
    $id_produk = (int)$_GET['direct_id'];
    $qty = isset($_GET['qty']) ? (int)$_GET['qty'] : 1;
    $items = [$id_produk => $qty];
    $isDirect = true;
} else {
    // Mode Keranjang Biasa
    $items = $_SESSION['cart'] ?? [];
}

// Jika tidak ada barang yang dicheckout, lempar balik ke keranjang
if (empty($items)) {
    Utils::redirect('keranjang.php');
}

$totalBelanja = 0;
?>

<?php include '../views/header.php'; ?>

<div class="container py-5">
    <div class="row g-5">
        <div class="col-lg-7">
            <h4 class="fw-bold mb-4"><i class="bi bi-truck me-2"></i>Detail Pengiriman</h4>
            <form action="actions/checkout_action.php" method="POST" id="formCheckout">
                <input type="hidden" name="checkout_mode" value="<?= $isDirect ? 'direct' : 'cart' ?>">
                <?php if($isDirect): ?>
                    <input type="hidden" name="direct_id" value="<?= array_key_first($items) ?>">
                    <input type="hidden" name="direct_qty" value="<?= reset($items) ?>">
                <?php endif; ?>

                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-bold">Nama Lengkap Penerima</label>
                        <input type="text" name="nama" class="form-control py-2" value="<?= Utils::clean($userData['nama'] ?? '') ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nomor Telepon/WA</label>
                        <input type="text" name="telepon" class="form-control py-2" value="<?= Utils::clean($userData['telepon'] ?? '') ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email" name="email" class="form-control py-2" value="<?= Utils::clean($userData['email'] ?? '') ?>" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-bold">Alamat Lengkap</label>
                        <textarea name="alamat" class="form-control" rows="3" placeholder="Nama jalan, nomor rumah, RT/RW, Kecamatan, Kota" required><?= Utils::clean($userData['alamat'] ?? '') ?></textarea>
                    </div>

                    <div class="col-12 mt-4">
                        <h4 class="fw-bold mb-3">Metode Pembayaran</h4>
                        <div class="list-group">
                            <label class="list-group-item d-flex gap-3 py-3 shadow-sm border rounded mb-2" style="cursor: pointer;">
                                <input class="form-check-input flex-shrink-0" type="radio" name="metode_pembayaran" value="Transfer Bank" checked>
                                <span>
                                    <strong class="d-block">Transfer Bank (Manual)</strong>
                                    <small class="text-muted">BCA, Mandiri, atau BRI. Verifikasi manual oleh admin.</small>
                                </span>
                            </label>
                            <label class="list-group-item d-flex gap-3 py-3 shadow-sm border rounded" style="cursor: pointer;">
                                <input class="form-check-input flex-shrink-0" type="radio" name="metode_pembayaran" value="E-Wallet">
                                <span>
                                    <strong class="d-block">E-Wallet</strong>
                                    <small class="text-muted">Gopay, OVO, atau Dana.</small>
                                </span>
                            </label>
                        </div>
                    </div>
                </div>

                <hr class="my-4">
                <button class="w-100 btn btn-primary btn-lg fw-bold py-3 shadow" type="submit">
                    Selesaikan Pemesanan <i class="bi bi-arrow-right ms-2"></i>
                </button>
            </form>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm sticky-top" style="top: 100px; border-radius: 15px;">
                <div class="card-header bg-white py-3 border-bottom-0">
                    <h5 class="mb-0 fw-bold">Ringkasan Pesanan</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush mb-3">
                        <?php foreach ($items as $id => $qty): 
                            $buku = $produkClass->getById($id);
                            if (!$buku) continue;
                            $subtotal = $buku['harga'] * $qty;
                            $totalBelanja += $subtotal;
                        ?>
                        <li class="list-group-item d-flex justify-content-between lh-sm px-0 py-3">
                            <div style="max-width: 70%;">
                                <h6 class="my-0 fw-bold text-truncate"><?= Utils::clean($buku['judul_buku']) ?></h6>
                                <small class="text-muted"><?= $qty ?> x <?= Utils::rp($buku['harga']) ?></small>
                            </div>
                            <span class="text-muted fw-bold"><?= Utils::rp($subtotal) ?></span>
                        </li>
                        <?php endforeach; ?>
                        
                        <li class="list-group-item d-flex justify-content-between px-0 bg-light p-3 my-2 rounded">
                            <div class="text-success">
                                <h6 class="my-0 fw-bold">Promo Ongkir</h6>
                                <small>Potongan otomatis (Flat)</small>
                            </div>
                            <span class="text-success">−Rp0</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0 pt-3 border-0">
                            <span class="h5 fw-bold">Total Pembayaran</span>
                            <strong class="h5 fw-bold text-primary"><?= Utils::rp($totalBelanja) ?></strong>
                        </li>
                    </ul>

                    <div class="alert alert-info border-0 small mb-0" role="alert">
                        <i class="bi bi-shield-lock-fill me-2"></i>
                        Transaksi Anda aman dan terenkripsi.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../views/footer.php'; ?>