<?php
require_once __DIR__ . '/../config/Database.php';

class Order {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Proses Checkout: Simpan ke tabel orders dan order_detail
     */
    public function createOrder($id_user, $total_bayar, $alamat, $metode, $items, $produkObj) {
        try {
            // Mulai Transaksi Database
            $this->db->beginTransaction();

            // 1. Insert ke tabel orders (Ditambahkan tgl_pesan dan status_pesanan default)
            $queryOrder = "INSERT INTO orders (id_user, tgl_pesan, total_bayar, alamat_pengiriman, metode_pembayaran, status_pesanan) 
                           VALUES (:id_user, NOW(), :total, :alamat, :metode, 'Pending')";
            $stmtOrder = $this->db->prepare($queryOrder);
            $stmtOrder->execute([
                ':id_user' => $id_user,
                ':total'   => $total_bayar,
                ':alamat'  => $alamat,
                ':metode'  => $metode
            ]);

            // Ambil ID order yang baru saja dibuat
            $id_order = $this->db->lastInsertId();

            // 2. Insert ke tabel order_detail & Update Stok
            $queryDetail = "INSERT INTO order_detail (id_order, id_produk, jumlah, harga_at_purchase, subtotal) 
                            VALUES (:id_order, :id_p, :qty, :harga, :subtotal)";
            $stmtDetail = $this->db->prepare($queryDetail);

            foreach ($items as $id_produk => $qty) {
                // Ambil info produk terbaru
                $p = $produkObj->getById($id_produk);
                
                if (!$p) {
                    throw new Exception("Produk dengan ID $id_produk tidak ditemukan.");
                }

                $subtotal = $p['harga'] * $qty;

                // Cek ketersediaan stok
                if ($p['stok'] < $qty) {
                    throw new Exception("Stok buku '" . $p['judul_buku'] . "' tidak mencukupi.");
                }

                // Simpan Detail
                $stmtDetail->execute([
                    ':id_order' => $id_order,
                    ':id_p'     => $id_produk,
                    ':qty'      => $qty,
                    ':harga'    => $p['harga'],
                    ':subtotal' => $subtotal
                ]);

                // Update Stok Buku
                $produkObj->reduceStock($id_produk, $qty);
            }

            // Jika semua lancar, simpan permanen
            $this->db->commit();
            return $id_order;

        } catch (Exception $e) {
            // Jika ada error, batalkan semua perubahan di DB
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            return $e->getMessage();
        }
    }

    /**
     * Ambil Pesanan Aktif (Pending, Diproses, Dikirim)
     * Solusi untuk Fatal Error: Undefined method
     */
    public function getUserActiveOrders($id_user) {
        $query = "SELECT * FROM orders 
                  WHERE id_user = :uid 
                  AND status_pesanan NOT IN ('Selesai', 'Dibatalkan') 
                  ORDER BY tgl_pesan DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':uid' => $id_user]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Ambil Riwayat Pesanan (Selesai, Dibatalkan)
     */
    public function getUserHistory($id_user) {
        $query = "SELECT * FROM orders 
                  WHERE id_user = :uid 
                  AND status_pesanan IN ('Selesai', 'Dibatalkan') 
                  ORDER BY tgl_pesan DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':uid' => $id_user]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Ambil Detail Pesanan (Untuk Nota/Invoice)
     */
    public function getOrderDetail($id_order) {
        $query = "SELECT od.*, p.judul_buku, p.foto_buku 
                  FROM order_detail od
                  JOIN produk p ON od.id_produk = p.id_produk
                  WHERE od.id_order = :id";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':id' => $id_order]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Update Status Pesanan (Untuk Admin atau Konfirmasi User)
     */
    public function updateStatus($id_order, $status) {
        $query = "UPDATE orders SET status_pesanan = :status WHERE id_order = :id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([':status' => $status, ':id' => $id_order]);
    }
}