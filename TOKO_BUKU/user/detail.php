<?php
session_start();
require_once '../classes/Produk.php';
require_once '../classes/Utils.php';

$id_produk = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$produkClass = new Produk();
$buku = $produkClass->getById($id_produk);

// Jika buku tidak ditemukan, arahkan ke katalog
if (!$buku) {
    Utils::redirect('katalog.php');
}
?>

<?php include '../views/header.php'; ?>

<style>
    .breadcrumb-item a { text-decoration: none; color: #666; font-size: 0.9rem; }
    .book-cover-detail { border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 350px; height: auto; object-fit: cover; }
    .book-title { font-size: 1.8rem; font-weight: 800; color: #333; }
    .author-name { color: #0044ff; text-decoration: none; font-weight: 600; }
    .spec-label { color: #999; font-size: 0.85rem; margin-bottom: 2px; }
    .spec-value { font-weight: 600; font-size: 0.9rem; color: #333; }
    .sticky-buy { position: sticky; top: 100px; }
    .synopsis-text { line-height: 1.8; color: #444; text-align: justify; }
</style>

<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
            <li class="breadcrumb-item"><a href="katalog.php">Koleksi</a></li>
            <li class="breadcrumb-item active text-truncate" style="max-width: 200px;"><?= $buku['judul_buku'] ?></li>
        </ol>
    </nav>

    <div class="row g-5">
        <div class="col-md-4">
            <div class="text-center">
                <img src="../public/uploads/<?= $buku['foto_buku'] ?>" 
                     alt="<?= $buku['judul_buku'] ?>" 
                     class="book-cover-detail mb-3"
                     onerror="this.src='https://placehold.co/400x600?text=Gambar+Tidak+Tersedia'">
            </div>
        </div>

        <div class="col-md-5">
            <p class="text-muted mb-1"><?= Utils::clean($buku['penerbit']) ?></p>
            <h1 class="book-title mb-2"><?= Utils::clean($buku['judul_buku']) ?></h1>
            <p class="mb-4">Penulis: <span class="author-name"><?= Utils::clean($buku['penulis']) ?></span></p>

            <h5 class="fw-bold mb-3 border-bottom pb-2">Deskripsi Buku</h5>
            <div class="synopsis-text">
                <?= nl2br(Utils::clean($buku['deskripsi'])) ?>
            </div>

            <h5 class="fw-bold mt-5 mb-3 border-bottom pb-2">Detail Produk</h5>
            <div class="row">
                <div class="col-6 mb-3">
                    <div class="spec-label">Kategori</div>
                    <div class="spec-value"><?= $buku['nama_kategori'] ?></div>
                </div>
                <div class="col-6 mb-3">
                    <div class="spec-label">Stok Tersedia</div>
                    <div class="spec-value text-<?= $buku['stok'] > 0 ? 'success' : 'danger' ?>">
                        <?= $buku['stok'] ?> unit
                    </div>
                </div>
                <div class="col-6 mb-3">
                    <div class="spec-label">Berat</div>
                    <div class="spec-value">0.35 kg</div> 
                </div>
                <div class="col-6 mb-3">
                    <div class="spec-label">Penerbit</div>
                    <div class="spec-value"><?= $buku['penerbit'] ?></div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 sticky-buy">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-muted mb-2">Harga Per Buku</h6>
                    <h3 class="text-primary fw-bold mb-4"><?= Utils::rp($buku['harga']) ?></h3>

                    <form id="purchaseForm" action="actions/cart_action.php" method="GET">
                        <input type="hidden" name="act" value="add">
                        <input type="hidden" name="id" value="<?= $buku['id_produk'] ?>">
                        
                        <div class="mb-3">
                            <label class="small fw-bold mb-2">Jumlah Belanja</label>
                            <input type="number" name="qty" id="qtyInput" class="form-control text-center" value="1" min="1" max="<?= $buku['stok'] ?>">
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg fw-bold" <?= $buku['stok'] <= 0 ? 'disabled' : '' ?>>
                                <i class="bi bi-cart-plus"></i> + Keranjang
                            </button>
                            <button type="button" onclick="buyNow()" class="btn btn-outline-primary fw-bold" <?= $buku['stok'] <= 0 ? 'disabled' : '' ?>>
                                Beli Sekarang
                            </button>
                        </div>
                    </form>
                    
                    <hr>
                    <div class="d-flex align-items-center text-muted small">
                        <i class="bi bi-shield-check fs-4 me-2 text-success"></i>
                        <span>Produk 100% Original & Terpercaya</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
/**
 * Fungsi untuk mengarahkan langsung ke checkout (Beli Sekarang)
 * Membawa id produk dan jumlah yang diinput user
 */
function buyNow() {
    const qty = document.getElementById('qtyInput').value;
    const productId = "<?= $buku['id_produk'] ?>";
    window.location.href = `checkout.php?direct_id=${productId}&qty=${qty}`;
}
</script>

<?php include '../views/footer.php'; ?>