<?php

class Cart {
    public function __construct() {
        // Memastikan session dimulai saat class dipanggil
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        // Inisialisasi keranjang jika belum ada
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    /**
     * Tambah Produk ke Keranjang
     */
    public function add($id_produk, $qty = 1) {
        // Jika produk sudah ada di keranjang, tambahkan jumlahnya
        if (isset($_SESSION['cart'][$id_produk])) {
            $_SESSION['cart'][$id_produk] += $qty;
        } else {
            // Jika belum ada, set jumlah baru
            $_SESSION['cart'][$id_produk] = $qty;
        }
        return true;
    }

    /**
     * Update Jumlah Produk (biasanya dari halaman keranjang)
     */
    public function update($id_produk, $qty) {
        if (isset($_SESSION['cart'][$id_produk])) {
            if ($qty <= 0) {
                $this->remove($id_produk);
            } else {
                $_SESSION['cart'][$id_produk] = $qty;
            }
            return true;
        }
        return false;
    }

    /**
     * Hapus Item Tertentu
     */
    public function remove($id_produk) {
        if (isset($_SESSION['cart'][$id_produk])) {
            unset($_SESSION['cart'][$id_produk]);
            return true;
        }
        return false;
    }

    /**
     * Ambil Semua Item di Keranjang
     */
    public function getItems() {
        return $_SESSION['cart'];
    }

    /**
     * Hitung Total Barang (Quantity)
     */
    public function getTotalItems() {
        return array_sum($_SESSION['cart']);
    }

    /**
     * Kosongkan Keranjang (Setelah Checkout)
     */
    public function clear() {
        $_SESSION['cart'] = [];
        return true;
    }

    /**
     * Menghitung Total Harga (Membutuhkan data dari DB)
     * @param $produkObj Instance dari class Produk
     */
    public function calculateTotal($produkObj) {
        $total = 0;
        foreach ($_SESSION['cart'] as $id => $qty) {
            $p = $produkObj->getById($id);
            if ($p) {
                $total += $p['harga'] * $qty;
            }
        }
        return $total;
    }
}