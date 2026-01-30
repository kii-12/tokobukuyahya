<?php
session_start();
require_once '../classes/Utils.php';
require_once '../classes/Produk.php';

$produkClass = new Produk();
$items = $_SESSION['cart'] ?? [];
$totalBelanja = 0;
?>

<?php include '../views/header.php'; ?>

<style>
    /* Ukuran gambar disesuaikan agar proporsional di tabel */
    .cart-item-img { width: 70px; height: 100px; object-fit: cover; border-radius: 5px; shadow: 0 2px 5px rgba(0,0,0,0.1); }
    .table-cart th { border-top: none; color: #666; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; }
    .qty-input { width: 65px; text-align: center; font-weight: bold; }
    .summary-card { border: none; border-radius: 15px; background-color: #fdfdfd; border: 1px solid #eee; }
    .btn-checkout { padding: 12px; font-size: 1.1rem; }
</style>

<div class="container py-5">
    <div class="d-flex align-items-center mb-4">
        <h2 class="fw-bold m-0">Keranjang Belanja</h2>
        <span class="badge bg-primary ms-3 rounded-pill"><?= count($items) ?> Produk</span>
    </div>

    <?php if (empty($items)): ?>
        <div class="text-center py-5 shadow-sm bg-white rounded-4">
            <i class="bi bi-cart-x display-1 text-muted"></i>
            <h4 class="mt-3 fw-bold">Keranjangmu masih kosong</h4>
            <p class="text-muted">Yuk, cari buku menarik untuk menemanimu hari ini!</p>
            <a href="katalog.php" class="btn btn-primary px-4 py-2 mt-2">Mulai Belanja</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-cart align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4 py-3">Produk</th>
                                        <th>Harga</th>
                                        <th>Jumlah</th>
                                        <th>Subtotal</th>
                                        <th class="pe-4"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($items as $id => $qty): 
                                        $buku = $produkClass->getById($id);
                                        if (!$buku) continue; // Skip jika buku tidak ada di DB
                                        
                                        $subtotal = $buku['harga'] * $qty;
                                        $totalBelanja += $subtotal;
                                    ?>
                                    <tr>
                                        <td class="ps-4 py-3">
                                            <div class="d-flex align-items-center">
                                                <img src="../public/uploads/<?= $buku['foto_buku'] ?>" 
                                                     class="cart-item-img me-3"
                                                     onerror="this.src='https://placehold.co/200x300?text=No+Image'">
                                                <div>
                                                    <h6 class="mb-1 fw-bold text-dark"><?= Utils::clean($buku['judul_buku']) ?></h6>
                                                    <small class="text-muted"><i class="bi bi-person me-1"></i><?= Utils::clean($buku['penulis']) ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span class="text-dark fw-medium"><?= Utils::rp($buku['harga']) ?></span></td>
                                        <td>
                                            <form action="actions/cart_action.php" method="GET" class="d-flex align-items-center">
                                                <input type="hidden" name="act" value="update">
                                                <input type="hidden" name="id" value="<?= $id ?>">
                                                <input type="number" name="qty" value="<?= $qty ?>" min="1" max="<?= $buku['stok'] ?>" 
                                                       class="form-control form-control-sm qty-input shadow-sm" 
                                                       onchange="this.form.submit()">
                                            </form>
                                        </td>
                                        <td class="fw-bold text-primary"><?= Utils::rp($subtotal) ?></td>
                                        <td class="pe-4 text-end">
                                            <a href="actions/cart_action.php?act=remove&id=<?= $id ?>" 
                                               class="btn btn-sm btn-outline-danger border-0" 
                                               onclick="return confirm('Hapus buku ini dari keranjang?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="katalog.php" class="btn btn-link text-decoration-none text-muted p-0">
                        <i class="bi bi-arrow-left me-2"></i>Lanjut Belanja
                    </a>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card summary-card shadow-sm">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4 text-dark">Ringkasan Belanja</h5>
                        
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Total Harga (<?= count($items) ?> barang)</span>
                            <span class="text-dark fw-medium"><?= Utils::rp($totalBelanja) ?></span>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-4">
                            <span class="text-muted">Biaya Pengiriman</span>
                            <span class="text-success fw-bold">Gratis</span>
                        </div>
                        
                        <hr class="my-4">
                        
                        <div class="d-flex justify-content-between mb-4">
                            <span class="h5 fw-bold text-dark">Total Bayar</span>
                            <span class="h5 fw-bold text-primary"><?= Utils::rp($totalBelanja) ?></span>
                        </div>
                        
                        <div class="d-grid">
                            <a href="checkout.php" class="btn btn-primary btn-lg fw-bold btn-checkout shadow">
                                Lanjut Ke Pembayaran
                            </a>
                        </div>
                        
                        <div class="mt-3 text-center">
                            <small class="text-muted">
                                <i class="bi bi-shield-lock me-1"></i> Keamanan transaksi terjamin
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include '../views/footer.php'; ?>