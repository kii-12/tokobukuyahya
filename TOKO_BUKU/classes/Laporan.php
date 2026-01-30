<?php
require_once __DIR__ . '/../config/Database.php';

class Laporan {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Mendapatkan Statistik Ringkas
     */
    public function getSummary() {
        $stats = [];
        
        // Total Pendapatan dari pesanan yang 'Selesai'
        $query1 = "SELECT SUM(total_bayar) as total FROM orders WHERE status_pesanan = 'Selesai'";
        $res1 = $this->db->query($query1)->fetch();
        $stats['pendapatan'] = $res1['total'] ?? 0;

        // Jumlah Pesanan Masuk
        $query2 = "SELECT COUNT(id_order) as total FROM orders";
        $res2 = $this->db->query($query2)->fetch();
        $stats['total_pesanan'] = $res2['total'] ?? 0;

        // Jumlah Buku Terdaftar
        $query3 = "SELECT COUNT(id_produk) as total FROM produk";
        $res3 = $this->db->query($query3)->fetch();
        $stats['total_buku'] = $res3['total'] ?? 0;

        return $stats;
    }

    /**
     * Mendapatkan Daftar Buku Best Seller
     * Perbaikan: Menambahkan p.foto_buku agar gambar bisa muncul di semua halaman laporan
     */
    public function getBestSellers($limit = 5) {
        // Menambahkan p.foto_buku ke dalam SELECT dan GROUP BY
        $query = "SELECT p.judul_buku, p.harga, p.foto_buku, SUM(od.jumlah) as total_terjual 
                  FROM order_detail od
                  JOIN produk p ON od.id_produk = p.id_produk
                  JOIN orders o ON od.id_order = o.id_order
                  WHERE o.status_pesanan = 'Selesai'
                  GROUP BY od.id_produk, p.judul_buku, p.harga, p.foto_buku
                  ORDER BY total_terjual DESC 
                  LIMIT :limit";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Mendapatkan Data Penjualan Bulanan
     */
    public function getMonthlySales() {
        $query = "SELECT DATE_FORMAT(tgl_pesan, '%M %Y') as bulan, SUM(total_bayar) as total 
                  FROM orders 
                  WHERE status_pesanan = 'Selesai' 
                  AND tgl_pesan >= DATE_SUB(NOW(), INTERVAL 1 YEAR)
                  GROUP BY YEAR(tgl_pesan), MONTH(tgl_pesan)
                  ORDER BY tgl_pesan ASC";
        
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Laporan Detail Berdasarkan Rentang Tanggal
     */
    public function getReportByRange($tgl_mulai, $tgl_selesai) {
        $query = "SELECT o.*, u.nama as nama_pembeli 
                  FROM orders o
                  JOIN users u ON o.id_user = u.id_user
                  WHERE o.tgl_pesan BETWEEN :mulai AND :selesai
                  ORDER BY o.tgl_pesan DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([
            ':mulai'   => $tgl_mulai . " 00:00:00",
            ':selesai' => $tgl_selesai . " 23:59:59"
        ]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}