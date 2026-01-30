<?php
session_start();
require_once '../classes/Produk.php';
require_once '../classes/Utils.php';
require_once '../config/Database.php';

$produkClass = new Produk();
$db = Database::getInstance()->getConnection();

/**
 * 1. DEFINISI KATEGORI (Statis untuk Sidebar yang rapi)
 */
$kategori_list = [
    'Buku' => ['Novel / Fiksi', 'Buku Pelajaran / Pendidikan', 'Buku Motivasi & Pengembangan Diri', 'Buku Anak', 'Buku Agama / Religi'],
    'Alat Tulis' => ['Pulpen', 'Pensil', 'Penghapus', 'Penggaris', 'Buku Tulis'],
    'Alat Seni' => ['Pensil Gambar', 'Cat Air', 'Kuas Lukis', 'Spidol / Marker', 'Kanvas / Kertas Gambar']
];

/**
 * 2. LOGIKA FILTER & SORTING
 */
$keyword = isset($_GET['search']) ? Utils::clean($_GET['search']) : null;
$cat_name = isset($_GET['cat']) ? Utils::clean($_GET['cat']) : null;
$sort    = isset($_GET['sort']) ? $_GET['sort'] : 'terbaru';

// Query Dasar
$sql = "SELECT p.*, k.nama_kategori FROM produk p 
        LEFT JOIN kategori k ON p.id_kategori = k.id_kategori WHERE 1=1";
$params = [];

if ($keyword) {
    $sql .= " AND (p.judul_buku LIKE ? OR p.penulis LIKE ?)";
    $params[] = "%$keyword%";
    $params[] = "%$keyword%";
}

if ($cat_name) {
    $sql .= " AND (k.nama_kategori = ? OR p.judul_buku LIKE ?)";
    $params[] = $cat_name;
    $params[] = "%$cat_name%";
}

// Sorting
switch ($sort) {
    case 'harga_asc': $sql .= " ORDER BY p.harga ASC"; break;
    case 'harga_desc': $sql .= " ORDER BY p.harga DESC"; break;
    default: $sql .= " ORDER BY p.id_produk DESC"; break;
}

$stmt = $db->prepare($sql);
$stmt->execute($params);
$buku = $stmt->fetchAll();
?>

<?php include '../views/header.php'; ?>

<style>
    .sidebar-sticky { position: sticky; top: 100px; }
    .filter-section { border-bottom: 1px solid #f0f0f0; padding-bottom: 1.5rem; margin-bottom: 1.5rem; }
    .filter-title { font-weight: 800; font-size: 0.75rem; text-transform: uppercase; color: #2d4373; letter-spacing: 1.2px; margin-bottom: 15px; display: block; }
    
    /* Sub-category styling */
    .cat-item { font-size: 0.9rem; color: #555; text-decoration: none; display: block; padding: 5px 0; transition: 0.3s; }
    .cat-item:hover { color: #e62129; padding-left: 5px; }
    .cat-item.active { color: #e62129; font-weight: bold; }
    
    /* Product Card Professional */
    .product-card { border: none; transition: 0.4s; border-radius: 12px; background: #fff; border: 1px solid #f1f1f1; }
    .product-card:hover { transform: translateY(-8px); box-shadow: 0 15px 30px rgba(0,0,0,0.08); border-color: #2d4373; }
    .img-container { height: 220px; padding: 15px; background: #f9f9f9; display: flex; align-items: center; justify-content: center; overflow: hidden; }
    .img-container img { max-height: 100%; transition: 0.5s; }
    .product-card:hover .img-container img { transform: scale(1.05); }
</style>

<div class="container py-5">
    <div class="row">
        <aside class="col-lg-3">
            <div class="sidebar-sticky pe-lg-4">
                <div class="filter-section">
                    <span class="filter-title">Urutkan Koleksi</span>
                    <select class="form-select border-0 bg-light shadow-sm" onchange="location = this.value;">
                        <option value="katalog.php?sort=terbaru" <?= $sort == 'terbaru' ? 'selected' : '' ?>>Rekomendasi / Terbaru</option>
                        <option value="katalog.php?sort=harga_asc" <?= $sort == 'harga_asc' ? 'selected' : '' ?>>Harga: Rendah ke Tinggi</option>
                        <option value="katalog.php?sort=harga_desc" <?= $sort == 'harga_desc' ? 'selected' : '' ?>>Harga: Tinggi ke Rendah</option>
                    </select>
                </div>

                <div class="filter-section">
                    <span class="filter-title">Kategori Utama</span>
                    <div class="accordion accordion-flush" id="accCategory">
                        <?php foreach ($kategori_list as $main => $subs): ?>
                        <div class="accordion-item border-0">
                            <h2 class="accordion-header">
                                <button class="accordion-button bg-white px-0 fw-bold py-2 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= str_replace(' ', '', $main) ?>">
                                    <?= $main ?>
                                </button>
                            </h2>
                            <div id="collapse<?= str_replace(' ', '', $main) ?>" class="accordion-collapse collapse show">
                                <div class="accordion-body px-0 py-1">
                                    <?php foreach ($subs as $sub): ?>
                                    <a href="katalog.php?cat=<?= urlencode($sub) ?>" class="cat-item <?= ($cat_name == $sub) ? 'active' : '' ?>">
                                        <?= $sub ?>
                                    </a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="p-4 rounded-4 bg-dark text-white shadow-lg">
                    <h6 class="fw-bold"><i class="bi bi-whatsapp me-2"></i>Personal Shopper</h6>
                    <p class="small opacity-75 mb-3">Sulit menemukan item yang dicari? Kami bantu carikan!</p>
                    <a href="#" class="btn btn-outline-light btn-sm w-100 rounded-pill">Hubungi Kami</a>
                </div>
            </div>
        </aside>

        <main class="col-lg-9">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 pb-3 border-bottom">
                <div class="mb-3 mb-md-0">
                    <h4 class="fw-bold m-0" style="color: #2d4373;">
                        <?= $keyword ? "Pencarian: '$keyword'" : ($cat_name ? $cat_name : "Koleksi Terlengkap") ?>
                    </h4>
                    <span class="text-muted small">Menampilkan <strong><?= count($buku) ?></strong> produk berkualitas</span>
                </div>
            </div>

            <?php if (empty($buku)): ?>
                <div class="text-center py-5">
                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="120" class="mb-4 opacity-50">
                    <h5 class="fw-bold text-muted">Item tidak ditemukan</h5>
                    <p class="text-muted">Gunakan kata kunci yang lebih umum atau jelajahi kategori lain.</p>
                    <a href="katalog.php" class="btn btn-primary rounded-pill px-4">Reset Filter</a>
                </div>
            <?php endif; ?>

            <div class="row row-cols-2 row-cols-md-3 row-cols-xl-4 g-4">
                <?php foreach ($buku as $b): ?>
                <div class="col">
                    <div class="card h-100 product-card shadow-sm">
                        <div class="img-container">
                            <img src="../public/uploads/<?= !empty($b['foto_buku']) ? $b['foto_buku'] : 'default.png' ?>" 
                                 alt="<?= $b['judul_buku'] ?>"
                                 onerror="this.src='../public/uploads/default.png'">
                        </div>
                        <div class="card-body p-3">
                            <small class="text-muted fw-bold d-block mb-1" style="font-size: 0.65rem; letter-spacing: 0.5px;"><?= strtoupper($b['nama_kategori'] ?? 'UMUM') ?></small>
                            <h6 class="fw-bold text-truncate-2 mb-2" style="font-size: 0.9rem;">
                                <a href="detail.php?id=<?= $b['id_produk'] ?>" class="text-dark text-decoration-none hover-red">
                                    <?= Utils::clean($b['judul_buku']) ?>
                                </a>
                            </h6>
                            <p class="small text-muted mb-3 text-truncate"><?= Utils::clean($b['penulis']) ?></p>
                            <div class="d-flex align-items-center justify-content-between mt-auto">
                                <span class="fw-bold text-primary"><?= Utils::rp($b['harga']) ?></span>
                            </div>
                        </div>
                        <div class="px-3 pb-3">
                            <?php if ($b['stok'] > 0): ?>
                                <a href="actions/cart_action.php?act=add&id=<?= $b['id_produk'] ?>" class="btn btn-primary btn-sm w-100 rounded-pill shadow-sm">
                                    <i class="bi bi-plus-lg me-1"></i> Keranjang
                                </a>
                            <?php else: ?>
                                <button class="btn btn-light btn-sm w-100 rounded-pill text-muted" disabled>Habis</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </main>
    </div>
</div>

<?php include '../views/footer.php'; ?>