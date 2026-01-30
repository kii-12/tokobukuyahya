<?php
session_start();

// 1. Proteksi Halaman
require_once '../auth/middleware.php';
Middleware::adminOnly();

// 2. Load Core Logic
require_once '../classes/Laporan.php';
require_once '../classes/Utils.php';

$laporan = new Laporan();
$summary = $laporan->getSummary();
$bestSellers = $laporan->getBestSellers(5);
$monthlySales = $laporan->getMonthlySales(); 
?>

<?php include '../views/header.php'; ?>

<style>
    .border-left-primary { border-left: 0.25rem solid #4e73df !important; }
    .border-left-success { border-left: 0.25rem solid #1cc88a !important; }
    .border-left-info { border-left: 0.25rem solid #36b9cc !important; }
    .border-left-warning { border-left: 0.25rem solid #f6c23e !important; }
    .card-stats:hover { transform: translateY(-3px); transition: 0.3s; }
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 p-0 shadow-sm bg-dark" style="min-height: 100vh;">
            <?php include '../views/sidebar_admin.php'; ?>
        </div>

        <main class="col-md-10 ms-sm-auto px-md-4 py-4 bg-light">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom">
                <h1 class="h2 fw-bold text-dark">Dashboard Analitik</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <span class="badge bg-white text-dark border d-flex align-items-center px-3 shadow-sm">
                        <i class="bi bi-calendar3 me-2"></i> <?= date('d M Y') ?>
                    </span>
                </div>
            </div>

            <div class="row">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card card-stats border-left-primary shadow-sm h-100 py-2 border-0">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Pendapatan</div>
                                    <div class="h5 mb-0 fw-bold text-dark"><?= Utils::rp($summary['pendapatan'] ?? 0) ?></div>
                                </div>
                                <div class="col-auto">
                                    <i class="bi bi-wallet2 fs-2 text-secondary opacity-25"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card card-stats border-left-success shadow-sm h-100 py-2 border-0">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Pesanan Selesai</div>
                                    <div class="h5 mb-0 fw-bold text-dark"><?= $summary['total_pesanan'] ?? 0 ?></div>
                                </div>
                                <div class="col-auto">
                                    <i class="bi bi-cart-check fs-2 text-secondary opacity-25"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card card-stats border-left-info shadow-sm h-100 py-2 border-0">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Koleksi Buku</div>
                                    <div class="h5 mb-0 fw-bold text-dark"><?= $summary['total_buku'] ?? 0 ?> Judul</div>
                                </div>
                                <div class="col-auto">
                                    <i class="bi bi-book fs-2 text-secondary opacity-25"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card card-stats border-left-warning shadow-sm h-100 py-2 border-0">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Status Sistem</div>
                                    <div class="h5 mb-0 fw-bold text-success">Online <span class="spinner-grow spinner-grow-sm"></span></div>
                                </div>
                                <div class="col-auto">
                                    <i class="bi bi-hdd-network fs-2 text-secondary opacity-25"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-2">
                <div class="col-lg-8">
                    <div class="card shadow-sm mb-4 border-0">
                        <div class="card-header py-3 bg-white border-bottom">
                            <h6 class="m-0 fw-bold text-primary">Grafik Pendapatan (6 Bulan Terakhir)</h6>
                        </div>
                        <div class="card-body">
                            <div style="height: 320px;">
                                <canvas id="mySalesChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card shadow-sm mb-4 border-0">
                        <div class="card-header py-3 bg-white border-bottom">
                            <h6 class="m-0 fw-bold text-primary">Top 5 Buku Terlaris</h6>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table align-middle mb-0">
                                    <thead class="bg-light small">
                                        <tr>
                                            <th class="ps-3 text-uppercase">Buku</th>
                                            <th class="text-center text-uppercase">Terjual</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(empty($bestSellers)): ?>
                                            <tr><td colspan="2" class="text-center py-4 text-muted small">Belum ada data penjualan.</td></tr>
                                        <?php else: ?>
                                            <?php foreach ($bestSellers as $buku): ?>
                                            <tr>
                                                <td class="ps-3">
                                                    <div class="fw-bold text-truncate" style="max-width: 150px;">
                                                        <?= Utils::clean($buku['judul_buku'] ?? 'Tanpa Judul') ?>
                                                    </div>
                                                    <small class="text-muted"><?= Utils::rp($buku['harga'] ?? 0) ?></small>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-primary rounded-pill">
                                                        <?= $buku['total_terjual'] ?? 0 ?>
                                                    </span>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const rawData = <?= json_encode($monthlySales ?: []) ?>;
    const labels = rawData.length ? rawData.map(item => item.bulan) : ['No Data'];
    const totals = rawData.length ? rawData.map(item => item.total) : [0];

    new Chart(document.getElementById('mySalesChart'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Pendapatan',
                data: totals,
                borderColor: '#4e73df',
                backgroundColor: 'rgba(78, 115, 223, 0.05)',
                borderWidth: 3,
                tension: 0.3,
                fill: true
            }]
        },
        options: {
            maintainAspectRatio: false,
            scales: {
                y: { 
                    beginAtZero: true,
                    ticks: { callback: v => 'Rp ' + v.toLocaleString() }
                }
            }
        }
    });
</script>

<?php include '../views/footer.php'; ?>