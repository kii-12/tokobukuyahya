<?php
session_start();

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../classes/Produk.php';
require_once __DIR__ . '/../classes/Utils.php';
require_once __DIR__ . '/../auth/middleware.php';

// 1. Proteksi Halaman
Middleware::adminOnly();

// 2. Inisialisasi Data
$produkClass = new Produk();
$allProduk = $produkClass->getAll();

// 3. Ambil Data Kategori Langsung dari Database
$db = Database::getInstance()->getConnection();
$queryKat = "SELECT * FROM kategori ORDER BY id_kategori ASC";
$stmtKat = $db->prepare($queryKat);
$stmtKat->execute();
$listKategori = $stmtKat->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include __DIR__ . '/../views/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 col-lg-2 p-0 border-end bg-dark shadow-sm" style="min-height: 100vh;">
            <?php include __DIR__ . '/../views/sidebar_admin.php'; ?>
        </div>

        <main class="col-md-9 col-lg-10 ms-sm-auto px-md-4 py-4 bg-light">
            <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-4 border-bottom">
                <div>
                    <h1 class="h3 fw-bold text-dark mb-0">Manajemen Inventaris</h1>
                    <p class="text-muted small">Kelola koleksi buku, alat tulis, dan peralatan seni Anda.</p>
                </div>
                <button class="btn btn-primary shadow-sm px-4" data-bs-toggle="modal" data-bs-target="#modalProduk" onclick="resetForm()">
                    <i class="bi bi-plus-lg me-2"></i>Tambah Produk Baru
                </button>
            </div>

            <?php if ($msg = Utils::getFlash('success')): ?>
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> <?= $msg ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-primary text-white">
                                <tr>
                                    <th class="ps-4 border-0">Foto</th>
                                    <th class="border-0">Produk & Merk/Penulis</th>
                                    <th class="border-0">Kategori</th>
                                    <th class="border-0">Harga</th>
                                    <th class="border-0">Stok</th>
                                    <th class="text-center border-0 pe-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($allProduk)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted fst-italic">
                                            <i class="bi bi-box-seam fs-1 d-block mb-3 opacity-25"></i>
                                            Belum ada data produk tersedia.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($allProduk as $p): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <img src="../public/uploads/<?= $p['foto_buku'] ?: 'default.png' ?>" 
                                                 class="rounded shadow-sm border" width="50" height="55" style="object-fit: cover;">
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark"><?= Utils::clean($p['judul_buku']) ?></div>
                                            <small class="text-muted"><?= Utils::clean($p['penulis'] ?: '-') ?></small>
                                        </td>
                                        <td>
                                            <span class="badge bg-info text-dark px-2">
                                                <?= $p['nama_kategori'] ?: 'Umum' ?>
                                            </span>
                                        </td>
                                        <td class="fw-bold text-primary"><?= Utils::rp($p['harga']) ?></td>
                                        <td>
                                            <?php if($p['stok'] <= 5): ?>
                                                <span class="badge bg-danger rounded-pill">Sisa: <?= $p['stok'] ?></span>
                                            <?php else: ?>
                                                <span class="badge bg-success rounded-pill"><?= $p['stok'] ?> pcs</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center pe-4">
                                            <div class="btn-group">
                                                <button class="btn btn-sm btn-outline-warning" onclick='editProduk(<?= json_encode($p) ?>)'>
                                                    <i class="bi bi-pencil-square"></i>
                                                </button>
                                                <a href="actions/produk_handler.php?delete=<?= $p['id_produk'] ?>" 
                                                   class="btn btn-sm btn-outline-danger" 
                                                   onclick="return confirm('Hapus produk ini?')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<div class="modal fade" id="modalProduk" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form action="actions/produk_handler.php" method="POST" enctype="multipart/form-data" class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-dark text-white border-0">
                <h5 class="modal-title fw-bold" id="modalTitle">Tambah Produk Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" name="action" id="form_action" value="add">
                <input type="hidden" name="id_produk" id="prod_id">
                <input type="hidden" name="foto_lama" id="prod_foto_lama">

                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-bold small">Nama Produk / Judul Buku</label>
                        <input type="text" name="judul_buku" id="prod_judul" class="form-control" placeholder="Nama produk lengkap" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small">Kategori</label>
                        <select name="id_kategori" id="prod_kategori" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            
                            <optgroup label="BUKU">
                                <?php foreach ($listKategori as $kat): ?>
                                    <?php if ($kat['id_kategori'] >= 1 && $kat['id_kategori'] <= 5): ?>
                                        <option value="<?= $kat['id_kategori'] ?>"><?= $kat['nama_kategori'] ?></option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </optgroup>

                            <optgroup label="ALAT TULIS">
                                <?php foreach ($listKategori as $kat): ?>
                                    <?php if ($kat['id_kategori'] >= 6 && $kat['id_kategori'] <= 10): ?>
                                        <option value="<?= $kat['id_kategori'] ?>"><?= $kat['nama_kategori'] ?></option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </optgroup>

                            <optgroup label="ALAT SENI">
                                <?php foreach ($listKategori as $kat): ?>
                                    <?php if ($kat['id_kategori'] >= 11 && $kat['id_kategori'] <= 15): ?>
                                        <option value="<?= $kat['id_kategori'] ?>"><?= $kat['nama_kategori'] ?></option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </optgroup>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Penulis / Merk</label>
                        <input type="text" name="penulis" id="prod_penulis" class="form-control" placeholder="Contoh: Andrea Hirata / Joyko">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Penerbit / Distributor</label>
                        <input type="text" name="penerbit" id="prod_penerbit" class="form-control" placeholder="Nama supplier/penerbit">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Harga Satuan</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">Rp</span>
                            <input type="number" name="harga" id="prod_harga" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Stok</label>
                        <input type="number" name="stok" id="prod_stok" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold small">Deskripsi / Spesifikasi</label>
                        <textarea name="deskripsi" id="prod_deskripsi" class="form-control" rows="3" placeholder="Detail info produk..."></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold small">Foto Produk</label>
                        <input type="file" name="foto_buku" class="form-control">
                        <div id="preview_container" class="mt-3 bg-light p-2 rounded text-center border d-none">
                            <small class="text-muted d-block mb-2">Foto Saat Ini:</small>
                            <img id="img_preview" src="" class="img-thumbnail" width="100">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light border-0 px-4">
                <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="submit" class="btn btn-primary px-4 fw-bold">Simpan Produk</button>
            </div>
        </form>
    </div>
</div>

<script>
function editProduk(data) {
    document.getElementById('modalTitle').innerText = "Edit Data Produk";
    document.getElementById('form_action').value = "edit";
    document.getElementById('prod_id').value = data.id_produk;
    document.getElementById('prod_judul').value = data.judul_buku;
    document.getElementById('prod_kategori').value = data.id_kategori;
    document.getElementById('prod_penulis').value = data.penulis;
    document.getElementById('prod_penerbit').value = data.penerbit;
    document.getElementById('prod_harga').value = data.harga;
    document.getElementById('prod_stok').value = data.stok;
    document.getElementById('prod_deskripsi').value = data.deskripsi;
    document.getElementById('prod_foto_lama').value = data.foto_buku;

    const preview = document.getElementById('preview_container');
    const img = document.getElementById('img_preview');
    
    if(data.foto_buku && data.foto_buku !== 'default.png') {
        img.src = "../public/uploads/" + data.foto_buku;
        preview.classList.remove('d-none');
    } else {
        preview.classList.add('d-none');
    }

    var myModal = new bootstrap.Modal(document.getElementById('modalProduk'));
    myModal.show();
}

function resetForm() {
    document.getElementById('modalTitle').innerText = "Tambah Produk Baru";
    document.getElementById('form_action').value = "add";
    document.getElementById('preview_container').classList.add('d-none');
    document.querySelector('form').reset();
}
</script>

<?php include __DIR__ . '/../views/footer.php'; ?>