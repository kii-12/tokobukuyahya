<?php
/**
 * ROOT ROUTER
 * File ini berfungsi sebagai pengatur lalu lintas utama saat 
 * pertama kali domain/folder proyek diakses.
 */

// 1. Jalankan session untuk mengecek status login
session_start();

// 2. Logika Pengalihan (Routing)
if (isset($_SESSION['user_id'])) {
    
    // Jika sudah login, cek rolenya
    if ($_SESSION['role'] === 'admin') {
        // Arahkan ke Dashboard Admin
        header("Location: admin/index.php");
        exit;
    } else {
        // Arahkan ke Katalog Toko untuk User biasa
        header("Location: user/index.php");
        exit;
    }

} else {
    
    // 3. Jika belum login (Pengunjung baru)
    // Biasanya diarahkan ke Katalog Produk agar mereka bisa melihat-lihat dulu
    header("Location: user/index.php");
    exit;
}