<?php
session_start();
require_once '../classes/Produk.php';
require_once '../classes/Utils.php';

$produkClass = new Produk();
$semuaBuku = $produkClass->getAll();

// Ambil 12 buku terbaru agar tampilan grid lebih penuh dan profesional
$produkTerbaru = array_slice($semuaBuku, 0, 12);
?>

<?php include '../views/header.php'; ?>

<style>
    /* Global Clean Look */
    body { background-color: #ffffff; color: #333; }
    
    /* Carousel Styling */
    .gramedia-carousel-img { height: 400px; object-fit: cover; border-radius: 12px; }
    
    /* Category Icons - Horizontal Scroll on Mobile */
    .category-scroll {
        display: flex;
        overflow-x: auto;
        gap: 15px;
        padding: 10px 0;
        scrollbar-width: none;
    }
    .category-scroll::-webkit-scrollbar { display: none; }
    
    .category-icon-box { 
        min-width: 200px;
        transition: 0.3s; 
        border: 1px solid #eee; 
        background: #fff; 
        border-radius: 12px;
    }
    .category-icon-box:hover { border-color: #28a745; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }

    /* Product Card Styling Ala Gramedia */
    .product-card { 
        border: none; 
        transition: 0.3s; 
        background: transparent; 
        height: 100%;
    }
    
    /* FIX UKURAN GAMBAR: Menggunakan Aspect Ratio 3:4 */
    .product-img-container { 
        background: #f8f9fa; 
        border-radius: 8px; 
        padding: 12px; 
        width: 100%;
        aspect-ratio: 3 / 4; /* Ukuran kotak fix seragam */
        display: flex; 
        align-items: center; 
        justify-content: center; 
        transition: 0.3s;
        overflow: hidden;
    }
    
    .product-img-container img { 
        max-width: 100%; 
        max-height: 100%; 
        object-fit: contain; /* Menjaga rasio gambar asli agar tidak gepeng */
        box-shadow: 0 4px 8px rgba(0,0,0,0.1); /* Bayangan tipis pada cover buku */
    }

    .product-card:hover .product-img-container { 
        background: #f0f0f0;
        transform: translateY(-5px); 
    }
    
    /* Text Styling */
    .author-name { 
        color: #666; 
        font-size: 0.75rem; 
        margin-bottom: 2px; 
        font-weight: 500;
        display: block;
        text-transform: uppercase;
    }
    
    .product-title { 
        font-size: 0.85rem; 
        font-weight: 700; 
        line-height: 1.4; 
        height: 2.4rem; 
        overflow: hidden; 
        display: -webkit-box; 
        -webkit-line-clamp: 2; 
        -webkit-box-orient: vertical; 
        color: #2d2d2d;
        margin-bottom: 8px;
    }
    
    .product-price { 
        color: #0044ff; 
        font-weight: 800; 
        font-size: 1rem; 
    }
    
    section { margin-bottom: 60px; }
    .section-title { font-weight: 800; color: #2d2d2d; margin-bottom: 25px; }
</style>

<div class="container py-4">
    <section>
        <div id="promoCarousel" class="carousel slide shadow-sm" style="border-radius: 12px; overflow: hidden;" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="../public/uploads/images/banner2.jpg" class="d-block w-100 gramedia-carousel-img" alt="Banner 1" onerror="this.src='https://placehold.co/1200x400/0044ff/white?text=Katalog+Buku+Terbaru'">
                </div>
                <div class="carousel-item">
                    <img src="../public/uploads/images/banner2.jpg" class="d-block w-100 gramedia-carousel-img" alt="Banner 2" onerror="this.src='https://placehold.co/1200x400/001d66/white?text=Perlengkapan+Alat+Tulis'">
                </div>
            </div>
        </div>
    </section>

<div class="row text-center mb-5 justify-content-center">
    <?php 
    $icons = [
        [
            'name' => 'Buku', 
            'img'  => 'https://cdn-icons-png.flaticon.com/512/330/330731.png', 
            'link' => 'katalog.php?kategori=buku',
            'desc' => 'Novel, Pelajaran, Motivasi'
        ],
        [
            'name' => 'Alat Tulis', 
            'img'  => 'https://cdn-icons-png.flaticon.com/512/2091/2091584.png', 
            'link' => 'katalog.php?kategori=alat-tulis',
            'desc' => 'Pulpen, Pensil, Buku Tulis'
        ],
        [
            'name' => 'Alat Seni', 
            'img'  => 'https://cdn-icons-png.flaticon.com/512/1048/1048953.png', 
            'link' => 'katalog.php?kategori=alat-seni',
            'desc' => 'Cat Air, Kuas, Kanvas'
        ]
    ];
    foreach($icons as $icon): ?>
    <div class="col-6 col-md-3 mb-4">
        <a href="<?= $icon['link'] ?>" class="category-icon-box d-block text-decoration-none p-3 shadow-sm rounded-3 bg-white border h-100">
            <img src="<?= $icon['img'] ?>" width="60" height="60" class="mb-3" style="object-fit: contain;"
                 onerror="this.src='https://placehold.co/60x60?text=Icon'">
            <h6 class="fw-bold mb-1 text-dark"><?= $icon['name'] ?></h6>
            <p class="text-muted small mb-0 d-none d-md-block" style="font-size: 0.75rem;"><?= $icon['desc'] ?></p>
        </a>
    </div>
    <?php endforeach; ?>
</div>
    <section>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="section-title m-0">Produk Terbaru</h4>
            <a href="katalog.php" class="text-primary fw-bold text-decoration-none small">Lihat Semua <i class="bi bi-chevron-right"></i></a>
        </div>
        
        <div class="row row-cols-2 row-cols-md-4 row-cols-lg-6 g-3 g-lg-4">
            <?php foreach ($produkTerbaru as $b): ?>
            <div class="col">
                <div class="product-card">
                    <a href="detail.php?id=<?= $b['id_produk'] ?>" class="text-decoration-none">
                        <div class="product-img-container mb-2">
                            <img src="../public/uploads/<?= !empty($b['foto_buku']) ? $b['foto_buku'] : 'default.png' ?>" 
                                 alt="<?= $b['judul_buku'] ?>"
                                 onerror="this.src='../public/uploads/default.png'">
                        </div>
                        <div class="content-box">
                            <span class="author-name"><?= Utils::clean($b['penulis'] ?? 'Gramedia') ?></span>
                            <h6 class="product-title"><?= Utils::clean($b['judul_buku']) ?></h6>
                            <div class="product-price"><?= Utils::rp($b['harga']) ?></div>
                        </div>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
</div>

<?php include '../views/footer.php'; ?>