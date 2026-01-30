<?php
// Mendapatkan nama file untuk efek menu 'active'
$active_page = basename($_SERVER['PHP_SELF']);
?>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-header border-0 bg-primary py-4 text-center">
        <div class="position-relative d-inline-block">
            <img src="../public/uploads/profil/<?= $_SESSION['foto_profil'] ?: 'default.png' ?>" 
                 class="rounded-circle border border-3 border-white shadow-sm mb-2" 
                 style="width: 85px; height: 85px; object-fit: cover;">
            <a href="profil.php" class="position-absolute bottom-0 end-0 bg-white rounded-circle p-1 shadow-sm text-primary" style="line-height: 1;">
                <i class="bi bi-pencil-square small"></i>
            </a>
        </div>
        <h6 class="text-white mb-0 fw-bold mt-2"><?= $_SESSION['nama'] ?></h6>
        <p class="text-white-50 small mb-0"><?= $_SESSION['role'] === 'user' ? 'Pelanggan Setia' : 'Administrator' ?></p>
    </div>

    <div class="list-group list-group-flush">
        <a href="profil.php" class="list-group-item list-group-item-action py-3 px-4 d-flex align-items-center <?= ($active_page == 'profil.php') ? 'active fw-bold' : '' ?>">
            <i class="bi bi-person-gear fs-5 me-3"></i> 
            <span>Pengaturan Akun</span>
        </a>

        <a href="pesanan.php" class="list-group-item list-group-item-action py-3 px-4 d-flex align-items-center <?= ($active_page == 'pesanan.php') ? 'active fw-bold' : '' ?>">
            <i class="bi bi-bag-check fs-5 me-3"></i> 
            <span>Pesanan Saya</span>
            <?php 
            // Opsional: Jika ingin menambahkan badge pesanan aktif
            // echo '<span class="badge rounded-pill bg-danger ms-auto">2</span>'; 
            ?>
        </a>

        <a href="riwayat.php" class="list-group-item list-group-item-action py-3 px-4 d-flex align-items-center <?= ($active_page == 'riwayat.php') ? 'active fw-bold' : '' ?>">
            <i class="bi bi-clock-history fs-5 me-3"></i> 
            <span>Riwayat Transaksi</span>
        </a>

        <a href="../auth/logout.php" class="list-group-item list-group-item-action py-3 px-4 d-flex align-items-center text-danger border-top">
            <i class="bi bi-box-arrow-right fs-5 me-3"></i> 
            <span>Keluar Akun</span>
        </a>
    </div>

    <div class="card-footer bg-light border-0 py-3 text-center">
        <small class="text-muted">Butuh bantuan? <br> <a href="#" class="text-decoration-none fw-bold">Hubungi CS</a></small>
    </div>
</div>

<style>
    /* Styling khusus agar Sidebar User terlihat "Premium" */
    .list-group-item {
        border-color: #f1f1f1;
        font-size: 0.95rem;
        transition: all 0.2s ease-in-out;
    }
    .list-group-item:hover:not(.active) {
        background-color: #f8f9fa;
        padding-left: 30px !important; /* Animasi geser dikit */
        color: #0d6efd;
    }
    .list-group-item.active {
        background-color: #e7f1ff; /* Biru sangat muda */
        color: #0d6efd;
        border-right: 4px solid #0d6efd; /* Indikator garis di kanan */
        border-left: 0;
    }
</style>