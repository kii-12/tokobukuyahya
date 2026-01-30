<?php
require_once __DIR__ . '/../config/Database.php';

class Produk {
    private $db;
    private $table = "produk";

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Mengambil semua produk dengan relasi kategori
     */
    public function getAll() {
        $query = "SELECT p.*, k.nama_kategori 
                  FROM " . $this->table . " p
                  LEFT JOIN kategori k ON p.id_kategori = k.id_kategori 
                  ORDER BY p.id_produk DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Detail produk berdasarkan ID
     */
    public function getById($id) {
        $query = "SELECT p.*, k.nama_kategori 
                  FROM " . $this->table . " p 
                  LEFT JOIN kategori k ON p.id_kategori = k.id_kategori 
                  WHERE p.id_produk = :id";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Tambah Produk Baru
     * Perbaikan: Casting integer pada id_kategori agar sinkron dengan tabel kategori
     */
    public function create($data) {
        $query = "INSERT INTO " . $this->table . " 
                  (id_kategori, judul_buku, penulis, penerbit, harga, stok, deskripsi, foto_buku) 
                  VALUES (:id_kat, :judul, :penulis, :penerbit, :harga, :stok, :deskripsi, :foto)";
        
        $stmt = $this->db->prepare($query);
        
        // Pastikan id_kategori dikirim sebagai integer jika ada, jika tidak set NULL
        $id_kategori = (!empty($data['id_kategori'])) ? (int)$data['id_kategori'] : null;

        return $stmt->execute([
            ':id_kat'    => $id_kategori,
            ':judul'     => $data['judul_buku'],
            ':penulis'   => $data['penulis'],
            ':penerbit'  => $data['penerbit'],
            ':harga'     => $data['harga'],
            ':stok'      => $data['stok'],
            ':deskripsi' => $data['deskripsi'],
            ':foto'      => $data['foto_buku']
        ]);
    }

    /**
     * Update Produk
     */
    public function update($id, $data) {
        $query = "UPDATE " . $this->table . " SET 
                  id_kategori = :id_kat, 
                  judul_buku = :judul, 
                  penulis = :penulis, 
                  penerbit = :penerbit, 
                  harga = :harga, 
                  stok = :stok, 
                  deskripsi = :deskripsi";
        
        if (isset($data['foto_buku'])) {
            $query .= ", foto_buku = :foto";
        }
        
        $query .= " WHERE id_produk = :id";

        $stmt = $this->db->prepare($query);
        
        // Casting integer untuk keamanan relasi Foreign Key
        $id_kategori = (!empty($data['id_kategori'])) ? (int)$data['id_kategori'] : null;

        $params = [
            ':id_kat'    => $id_kategori,
            ':judul'     => $data['judul_buku'],
            ':penulis'   => $data['penulis'],
            ':penerbit'  => $data['penerbit'],
            ':harga'     => $data['harga'],
            ':stok'      => $data['stok'],
            ':deskripsi' => $data['deskripsi'],
            ':id'        => $id
        ];

        if (isset($data['foto_buku'])) {
            $params[':foto'] = $data['foto_buku'];
        }

        return $stmt->execute($params);
    }

    /**
     * Hapus Produk & File Fotonya
     */
    public function delete($id) {
        $produk = $this->getById($id);
        
        if ($produk) {
            // Sesuaikan path folder upload Anda
            if (!empty($produk['foto_buku']) && $produk['foto_buku'] != 'default.png') {
                $path = __DIR__ . "/../public/uploads/" . $produk['foto_buku'];
                if (file_exists($path)) {
                    unlink($path);
                }
            }

            $query = "DELETE FROM " . $this->table . " WHERE id_produk = :id";
            $stmt = $this->db->prepare($query);
            return $stmt->execute([':id' => $id]);
        }
        return false;
    }

    /**
     * Update Stok Secara Otomatis
     */
    public function reduceStock($id, $qty) {
        $query = "UPDATE " . $this->table . " SET stok = stok - :qty WHERE id_produk = :id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([':qty' => $qty, ':id' => $id]);
    }
}