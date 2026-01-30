<?php

class Utils {
    
    /**
     * Format Angka ke Rupiah
     * Contoh: 50000 -> Rp 50.000
     */
    public static function rp($angka) {
        return "Rp " . number_format($angka, 0, ',', '.');
    }

    /**
     * Sanitasi Input (Mencegah XSS)
     * Membersihkan input dari tag HTML berbahaya
     */
    public static function clean($data) {
        return htmlspecialchars(strip_tags(trim($data)));
    }

    /**
     * Flash Message (Notifikasi Sesi)
     * Untuk menampilkan pesan sukses/gagal setelah redirect
     */
    public static function setFlash($name, $message) {
        $_SESSION['flash'][$name] = $message;
    }

    public static function getFlash($name) {
        if (isset($_SESSION['flash'][$name])) {
            $message = $_SESSION['flash'][$name];
            unset($_SESSION['flash'][$name]);
            return $message;
        }
        return null;
    }

    /**
     * Upload File (Buku atau Profil)
     * @param $file array (dari $_FILES['nama_input'])
     * @param $targetDir string (folder tujuan)
     * @return string|bool (nama file baru jika sukses, false jika gagal)
     */
    public static function uploadFile($file, $targetDir) {
        $namaFile = $file['name'];
        $ukuranFile = $file['size'];
        $error = $file['error'];
        $tmpName = $file['tmp_name'];

        // Cek apakah tidak ada gambar yang diupload
        if ($error === 4) return false;

        // Validasi Ekstensi
        $ekstensiValid = ['jpg', 'jpeg', 'png', 'webp'];
        $ekstensiFile = explode('.', $namaFile);
        $ekstensiFile = strtolower(end($ekstensiFile));

        if (!in_array($ekstensiFile, $ekstensiValid)) {
            return false;
        }

        // Validasi Ukuran (Max 2MB)
        if ($ukuranFile > 2000000) {
            return false;
        }

        // Generate Nama Baru agar tidak bentrok
        $namaFileBaru = uniqid() . '.' . $ekstensiFile;

        // Pindahkan ke folder tujuan
        if (move_uploaded_file($tmpName, $targetDir . $namaFileBaru)) {
            return $namaFileBaru;
        }

        return false;
    }

    /**
     * Redirect Cepat
     */
    public static function redirect($url) {
        header("Location: " . $url);
        exit;
    }
}