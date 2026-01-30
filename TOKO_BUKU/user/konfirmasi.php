<?php
require_once '../config/Database.php';
require_once '../classes/Transaksi.php';
require_once '../classes/Utils.php';
require_once '../auth/middleware.php';

// Proteksi Halaman
Middleware::auth();

$db = Database::getInstance()->getConnection();
$transaksiClass = new Transaksi($db);

// Proses Update Status jika tombol diklik
if (isset($_POST['konfirmasi_id'])) {
    $id_p = $_POST['konfirmasi_id'];
    if ($transaksiClass->updateStatus($id_p, 'Selesai')) {
        Utils::setFlash('konfirmasi', 'Pesanan telah diterima dan status diperbarui ke Selesai.', 'success');
    } else {
        Utils::setFlash('konfirmasi', 'Gagal memperbarui status.', 'danger');
    }
    header("Location: konfirmasi.php");
    exit;
}

// Ambil daftar transaksi yang statusnya 'Dikirim' atau 'Dikemas' (Belum Selesai)
$query = "SELECT j.*, u.nama_lengkap 
          FROM penjualan j 
          JOIN users u ON j.id_user = u.id_user 
          WHERE j.status != 'Selesai' 
          ORDER BY j.tgl_transaksi DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$pesananAktif = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Konfirmasi Penerimaan | Toko Buku Yahya</title>
    <link rel="stylesheet" href="../public/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .container { display: flex; min-height: 100vh; }
        .content { flex: 1; padding: 25px; background: #f4f7f6; }
        .card { background: #fff; border-radius: 8px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #e67e22; color: white; }
        .badge { padding: 5px 10px; border-radius: 4px; font-size: 11px; font-weight: bold; }
        .badge-pending { background: #f1c40f; color: #fff; }
        .badge-dikirim { background: #3498db; color: #fff; }
        .btn-confirm { 
            background: #27ae60; color: white; border: none; 
            padding: 8px 12px; border-radius: 4px; cursor: pointer; 
            font-size: 12px; transition: 0.3s;
        }
        .btn-confirm:hover { background: #219150; }
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 4px; }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-danger { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>

<div class="container">
    <?php include '../views/sidebar_user.php'; ?>

    <div class="content">
        <div class="card">
            <h2><i class="fa fa-truck"></i> Konfirmasi Penerimaan Barang</h2>
            <p>Kelola pesanan yang telah sampai ke tangan pelanggan atau dalam proses pengiriman.</p>

            <?php Utils::displayFlash('konfirmasi'); ?>

            <table>
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Waktu Transaksi</th>
                        <th>Total</th>
                        <th>Status Saat Ini</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pesananAktif)): ?>
                        <tr>
                            <td colspan="5" style="text-align:center;">Tidak ada pesanan aktif yang perlu dikonfirmasi.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($pesananAktif as $p): ?>
                        <tr>
                            <td><strong><?= $p['no_invoice']; ?></strong></td>
                            <td><?= Utils::tglIndonesia($p['tgl_transaksi']); ?></td>
                            <td><?= Utils::formatRupiah($p['total_bayar']); ?></td>
                            <td>
                                <span class="badge badge-<?= strtolower($p['status']); ?>">
                                    <?= $p['status']; ?>
                                </span>
                            </td>
                            <td>
                                <form action="" method="POST" onsubmit="return confirm('Konfirmasi bahwa barang telah diterima pelanggan?');">
                                    <input type="hidden" name="konfirmasi_id" value="<?= $p['id_penjualan']; ?>">
                                    <button type="submit" class="btn-confirm">
                                        <i class="fa fa-check"></i> Pesanan Diterima
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../views/footer.php'; ?>
</body>
</html>