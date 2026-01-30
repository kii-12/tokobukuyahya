<?php
// Mendapatkan nama file saat ini untuk logika "active" menu
$current_page = basename($_SERVER['PHP_SELF']);
?>

<div class="d-flex flex-column flex-shrink-0 p-3 bg-white shadow-sm" style="min-height: 100vh;">
    <a href="index.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-primary text-decoration-none">
        <i class="bi bi-shield-lock-fill fs-4 me-2"></i>
        <span class="fs-5 fw-bold">Admin Panel</span>
    </a>
    <hr>

    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="index.php" class="nav-link <?= ($current_page == 'index.php') ? 'active' : 'text-dark' ?> mb-2 py-2">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>

        <li>
            <a href="kelola-produk.php" class="nav-link <?= ($current_page == 'kelola-produk.php') ? 'active' : 'text-dark' ?> mb-2 py-2">
                <i class="bi bi-journal-text me-2"></i> Data Buku
            </a>
        </li>

        <li>
            <a href="pesanan.php" class="nav-link <?= ($current_page == 'pesanan.php') ? 'active' : 'text-dark' ?> mb-2 py-2">
                <i class="bi bi-cart-check me-2"></i> Pesanan 
            </a>
        </li>

        <li>
            <a href="laporan.php" class="nav-link <?= ($current_page == 'laporan.php') ? 'active' : 'text-dark' ?> mb-2 py-2">
                <i class="bi bi-graph-up-arrow me-2"></i> Laporan
            </a>
        </li>

        <li>
            <a href="kelola-user.php" class="nav-link <?= ($current_page == 'kelola-user.php') ? 'active' : 'text-dark' ?> mb-2 py-2">
                <i class="bi bi-people me-2"></i> Pengguna
            </a>
        </li>
    </ul>

    <hr>

    <div class="dropdown">
        <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
            <img src="../public/uploads/profil/<?= $_SESSION['foto_profil'] ?? 'default.png' ?>" alt="" width="32" height="32" class="rounded-circle me-2 border">
            <strong class="small"><?= explode(' ', $_SESSION['nama'] ?? 'Admin')[0] ?></strong>
        </a>
        <ul class="dropdown-menu shadow border-0 mt-2">
            <li><a class="dropdown-item py-2" href="../user/index.php"><i class="bi bi-shop me-2"></i>Lihat Toko</a></li>
            <li><a class="dropdown-item py-2" href="../user/profil.php"><i class="bi bi-person me-2"></i>Profil</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item py-2 text-danger" href="../auth/logout.php"><i class="bi bi-box-arrow-right me-2"></i>Keluar</a></li>
        </ul>
    </div>
</div>

<style>
    /* Custom Styling Sidebar */
    .nav-pills .nav-link {
        border-radius: 10px;
        transition: all 0.3s ease;
        font-weight: 500;
        font-size: 0.95rem;
    }
    .nav-pills .nav-link.active {
        background-color: #0d6efd;
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.2);
    }
    .nav-pills .nav-link:hover:not(.active) {
        background-color: #f0f4f8;
        color: #0d6efd !important;
    }
</style>