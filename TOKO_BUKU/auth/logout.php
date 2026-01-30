<?php
/**
 * Memulai sesi untuk mengenali sesi mana yang akan dihancurkan
 */
session_start();

/**
 * 1. Menghapus semua variabel sesi yang terdaftar
 */
$_SESSION = array();

/**
 * 2. Menghapus cookie sesi dari browser jika ada.
 * Ini memastikan sesi benar-benar mati di sisi client juga.
 */
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

/**
 * 3. Menghancurkan data sesi di sisi server
 */
session_destroy();

/**
 * 4. Redirect ke halaman login dengan pesan sukses
 * Kita panggil file Utils jika ingin memberikan notifikasi flash
 */
require_once '../classes/Utils.php';
// Karena session sudah dihancurkan, kita harus memulai session baru sebentar 
// hanya untuk mengirimkan pesan flash "Berhasil Logout"
session_start();
Utils::setFlash('success', 'Anda telah berhasil keluar dari sistem.');

header("Location: login.php");
exit;