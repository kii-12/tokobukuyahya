<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TOKO BUKU YAHYA | Toko Buku Online Terlengkap</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root { 
            --primary-color: #0044ff; 
            --wa-color: #25D366;
            --dark-blue: #001d66;
        }
        
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
        
        /* Top Bar */
        .top-bar {
            background: var(--dark-blue);
            color: white;
            font-size: 0.8rem;
            padding: 8px 0;
            font-weight: 500;
        }

        /* Navbar Styling */
        .navbar { 
            border-bottom: 1px solid #eee; 
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        .navbar-brand { font-weight: 800; color: var(--primary-color) !important; letter-spacing: -1px; }
        .nav-link { font-weight: 600; color: #444 !important; font-size: 0.95rem; }
        
        /* WhatsApp Button */
        .btn-wa {
            background-color: var(--wa-color);
            color: white !important;
            border-radius: 50px;
            padding: 6px 18px !important;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 700 !important;
            transition: all 0.3s ease;
        }
        .btn-wa:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(37, 211, 102, 0.3);
            filter: brightness(1.1);
        }

        /* Profile Initial Icon (Ala Instagram) */
        .profile-avatar-nav {
            width: 35px;
            height: 35px;
            background: linear-gradient(45deg, var(--primary-color), #00d4ff);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-weight: 700;
            font-size: 0.85rem;
            text-transform: uppercase;
            border: 2px solid white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .profile-img-nav { 
            width: 35px; 
            height: 35px; 
            object-fit: cover; 
            border-radius: 50%; 
            border: 2px solid white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .cart-badge { font-size: 0.65rem; padding: 0.25em 0.45em; }
        .dropdown-menu { border: none; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); border-radius: 15px; overflow: hidden; }
    </style>
</head>
<body>

<div class="top-bar d-none d-md-block">
    <div class="container d-flex justify-content-end align-items-center">
        <div class="d-flex gap-4">
            <span><i class="bi bi-whatsapp me-1 text-success"></i> +62 812-7645-071</span>
            <span><i class="bi bi-geo-alt me-1 text-danger"></i> Pekanbaru, Indonesia</span>
        </div>
    </div>
</div>

<nav class="navbar navbar-expand-lg navbar-light sticky-top py-3">
    <div class="container">
        <a class="navbar-brand fs-3" href="../user/index.php">
            <i class="bi bi-book-half me-2"></i>TOKO BUKU YAHYA
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center gap-2">
                <li class="nav-item">
                    <a class="nav-link px-3" href="../user/index.php">Katalog</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link btn-wa" href="https://wa.me/628127645071" target="_blank">
                        <i class="bi bi-whatsapp"></i> Chat Admin
                    </a>
                </li>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item">
                        <a class="nav-link position-relative px-3" href="../user/keranjang.php">
                            <i class="bi bi-bag fs-5"></i>
                            <?php 
                            $total_item = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
                            if ($total_item > 0): 
                            ?>
                                <span class="position-absolute top-1 start-100 translate-middle badge rounded-pill bg-danger cart-badge">
                                    <?= $total_item ?>
                                </span>
                            <?php endif; ?>
                        </a>
                    </li>

                    <li class="nav-item dropdown ms-lg-2">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2 px-3" href="#" role="button" data-bs-toggle="dropdown">
                            <?php if (!empty($_SESSION['foto_profil']) && $_SESSION['foto_profil'] !== 'default.png'): ?>
                                <img src="../public/uploads/profil/<?= $_SESSION['foto_profil'] ?>" class="profile-img-nav">
                            <?php else: ?>
                                <div class="profile-avatar-nav">
                                    <?= strtoupper(substr($_SESSION['nama'], 0, 1)) ?>
                                </div>
                            <?php endif; ?>
                            <span class="d-none d-sm-inline fw-bold"><?= explode(' ', $_SESSION['nama'])[0] ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item py-2" href="../user/profil.php"><i class="bi bi-person me-2"></i> Profil</a></li>
                            <li><a class="dropdown-item py-2" href="../user/pesanan.php"><i class="bi bi-box-seam me-2"></i> Pesanan</a></li>
                            <?php if ($_SESSION['role'] === 'admin'): ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item py-2 text-primary fw-bold" href="../admin/index.php"><i class="bi bi-speedometer2 me-2"></i> Dashboard Admin</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item py-2 text-danger" href="../auth/logout.php"><i class="bi bi-box-arrow-right me-2"></i> Keluar</a></li>
                        </ul>
                    </li>

                <?php else: ?>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-link text-decoration-none text-dark fw-bold" href="../auth/login.php">Masuk</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary px-4 fw-bold shadow-sm" href="../auth/registrasi.php" style="border-radius: 10px;">Daftar</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="main-content-wrapper min-vh-100">