<?php
session_start();

// 1. Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../classes/Laporan.php';
require_once '../classes/Utils.php';

$laporanClass = new Laporan();

// Default filter: Bulan ini
$tgl_mulai = $_GET['tgl_mulai'] ?? date('Y-m-01');
$tgl_selesai = $_GET['tgl_selesai'] ?? date('Y-m-t');

// Ambil data laporan berdasarkan range
$dataLaporan = $laporanClass->getReportByRange($tgl_mulai, $tgl_selesai);

// Hitung total omzet dari data yang tampil
$totalOmzet = 0;
foreach ($dataLaporan as $row) {
    if ($row['status_pesanan'] == 'Selesai') {
        $totalOmzet += $row['total_bayar'];
    }
}
?>

<?php include '../views/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 p-0">
            <?php include '../views/sidebar_admin.php'; ?>
        </div>

        <main class="col-md-10 ms-sm-auto px-md-4 py-4">
            <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom no-print">
                <h1 class="h2">Laporan Penjualan</h1>
                <button class="btn btn-outline-secondary" onclick="window.print()">
                    <i class="bi bi-printer"></i> Cetak Laporan
                </button>
            </div>

            <div class="card shadow-sm mb-4 no-print">
                <div class="card-body">
                    <form method="GET" class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label">Tanggal Mulai</label>
                            <input type="date" name="tgl_mulai" class="form-control" value="<?= $tgl_mulai ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tanggal Selesai</label>
                            <input type="date" name="tgl_selesai" class="form-control" value="<?= $tgl_selesai ?>">
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-filter"></i> Filter Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card shadow">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 text-center">REKAPITULASI PENJUALAN TOKO BUKU</h5>
                    <p class="text-center text-muted mb-0 small">Periode: <?= date('d M Y', strtotime($tgl_mulai)) ?> s/d <?= date('d M Y', strtotime($tgl_selesai)) ?></p>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>ID Order</th>
                                    <th>Tanggal</th>
                                    <th>Nama Pelanggan</th>
                                    <th>Status</th>
                                    <th class="text-end">Total Bayar</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($dataLaporan)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-4">Tidak ada data penjualan pada periode ini.</td>
                                    </tr>
                                <?php else: 
                                    $no = 1;
                                    foreach ($dataLaporan as $l): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td>#ORD-<?= $l['id_order'] ?></td>
                                        <td><?= date('d/m/Y', strtotime($l['tgl_pesan'])) ?></td>
                                        <td><?= Utils::clean($l['nama_pembeli']) ?></td>
                                        <td>
                                            <small><?= $l['status_pesanan'] ?></small>
                                        </td>
                                        <td class="text-end">
                                            <?= ($l['status_pesanan'] == 'Selesai') ? Utils::rp($l['total_bayar']) : '<span class="text-muted">('.Utils::rp($l['total_bayar']).')</span>' ?>
                                        </td>
                                    </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                            <tfoot class="table-group-divider">
                                <tr>
                                    <th colspan="5" class="text-end h5">Total Omzet (Pesanan Selesai):</th>
                                    <th class="text-end h5 text-success"><?= Utils::rp($totalOmzet) ?></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    
                    <div class="mt-4 small text-muted">
                        <p>* Pesanan dengan status selain <strong>Selesai</strong> tidak dihitung dalam total omzet.</p>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<style>
@media print {
    .no-print, .sidebar, .btn, .navbar {
        display: none !important;
    }
    .col-md-10 {
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    .card {
        border: none !important;
        shadow: none !important;
    }
}
</style>

<?php include '../views/footer.php'; ?>