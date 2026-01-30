<?php
require_once __DIR__ . '/../config/Database.php';

class User {
    private $db;
    private $table = "users";

    public function __construct() {
        // Mengambil koneksi database dari Singleton
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Mendapatkan Detail User berdasarkan ID (Fungsi Utama)
     * Digunakan untuk auto-fill form checkout dan profil
     */
    public function getById($id) {
        $query = "SELECT id_user, nama, email, telepon, alamat, foto_profil, role 
                  FROM " . $this->table . " WHERE id_user = :id";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Alias untuk getById agar konsisten dengan pemanggilan sebelumnya
     */
    public function getUserDetails($id) {
        return $this->getById($id);
    }

    /**
     * Registrasi User Baru dengan Password Hashing
     */
    public function register($nama, $email, $password, $telepon, $alamat) {
        try {
            // Cek apakah email sudah ada
            if ($this->isEmailTaken($email)) return "Email sudah terdaftar!";

            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            $query = "INSERT INTO " . $this->table . " 
                      (nama, email, password, telepon, alamat) 
                      VALUES (:nama, :email, :password, :telepon, :alamat)";
            
            $stmt = $this->db->prepare($query);
            return $stmt->execute([
                ':nama'     => $nama,
                ':email'    => $email,
                ':password' => $hashed_password,
                ':telepon'  => $telepon,
                ':alamat'   => $alamat
            ]);
        } catch (PDOException $e) {
            return "Error: " . $e->getMessage();
        }
    }

    /**
     * Autentikasi Login & Inisialisasi Session
     */
    public function login($email, $password) {
        $query = "SELECT * FROM " . $this->table . " WHERE email = :email LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            // Set Session Data
            $_SESSION['user_id'] = $user['id_user'];
            $_SESSION['nama']    = $user['nama'];
            $_SESSION['role']    = $user['role'];
            $_SESSION['foto_profil'] = $user['foto_profil']; // Tambahan agar sidebar bisa tampil foto
            return true;
        }
        return false;
    }

    /**
     * Update Data Profil
     */
    public function updateProfile($id, $data) {
        $query = "UPDATE " . $this->table . " SET 
                  nama = :nama, 
                  telepon = :telepon, 
                  alamat = :alamat 
                  WHERE id_user = :id";
        
        $stmt = $this->db->prepare($query);
        return $stmt->execute([
            ':nama'    => $data['nama'],
            ':telepon' => $data['telepon'],
            ':alamat'  => $data['alamat'],
            ':id'      => $id
        ]);
    }

    /**
     * Validasi Email Unik
     */
    private function isEmailTaken($email) {
        $query = "SELECT id_user FROM " . $this->table . " WHERE email = :email";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':email' => $email]);
        return $stmt->rowCount() > 0;
    }

    /**
     * Cek Status Login
     */
    public static function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    /**
     * Logout
     */
    public function logout() {
        session_unset();
        session_destroy();
        return true;
    }
}