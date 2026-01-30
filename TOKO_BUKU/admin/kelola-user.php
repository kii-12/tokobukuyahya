<?php
session_start();

// 1. Proteksi Halaman Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// 2. Import Class
require_once '../classes/User.php';
require_once '../classes/Utils.php';

$userClass = new User();
// Kita asumsikan ada method getAllUsers() di class User Anda
// Jika belum ada, Anda bisa menambahkannya di classes/User.php
$query = Database::getInstance()->getConnection()->query("SELECT * FROM users ORDER BY created_at DESC");
$allUsers = $query->fetchAll();
?>

<?php include '../views/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 p-0">
            <?php include '../views/sidebar_admin.php'; ?>
        </div>

        <main class="col-md-10 ms-sm-auto px-md-4 py-4">
            <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Manajemen User</h1>
                <span class="badge bg-primary">Total: <?= count($allUsers) ?> Pengguna</span>
            </div>

            <?php if ($msg = Utils::getFlash('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= $msg ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card shadow">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>Foto</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Telepon</th>
                                    <th>Role</th>
                                    <th>Bergabung</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($allUsers as $u): ?>
                                <tr>
                                    <td>
                                        <img src="../public/uploads/profil/<?= $u['foto_profil'] ?>" 
                                             alt="avatar" class="rounded-circle" width="40" height="40">
                                    </td>
                                    <td><strong><?= Utils::clean($u['nama']) ?></strong></td>
                                    <td><?= $u['email'] ?></td>
                                    <td><?= $u['telepon'] ?: '-' ?></td>
                                    <td>
                                        <span class="badge <?= $u['role'] == 'admin' ? 'bg-danger' : 'bg-info' ?>">
                                            <?= strtoupper($u['role']) ?>
                                        </span>
                                    </td>
                                    <td><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button class="btn btn-warning" onclick="editUser(<?= htmlspecialchars(json_encode($u)) ?>)" title="Edit Role">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            
                                            <?php if ($u['id_user'] != $_SESSION['user_id']): ?>
                                            <a href="actions/user_handler.php?delete=<?= $u['id_user'] ?>" 
                                               class="btn btn-danger" 
                                               onclick="return confirm('Hapus user ini? Semua riwayat pesanan mereka akan tetap ada namun anonim.')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<div class="modal fade" id="modalEditUser" tabindex="-1">
    <div class="modal-dialog">
        <form action="actions/user_handler.php" method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ubah Role Pengguna</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id_user" id="edit_id">
                <div class="mb-3">
                    <label>Nama Pengguna</label>
                    <input type="text" id="edit_nama" class="form-control" readonly>
                </div>
                <div class="mb-3">
                    <label>Role</label>
                    <select name="role" id="edit_role" class="form-select">
                        <option value="user">User (Pelanggan)</option>
                        <option value="admin">Admin (Pengelola)</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" name="update_role" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
function editUser(data) {
    document.getElementById('edit_id').value = data.id_user;
    document.getElementById('edit_nama').value = data.nama;
    document.getElementById('edit_role').value = data.role;
    
    var myModal = new bootstrap.Modal(document.getElementById('modalEditUser'));
    myModal.show();
}
</script>

<?php include '../views/footer.php'; ?>