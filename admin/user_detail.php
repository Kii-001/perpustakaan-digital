<?php
include '../includes/config.php';
include '../includes/auth.php';
redirectIfNotLoggedIn();
redirectIfNotAdmin();

if (!isset($_GET['id'])) {
    header('Location: user.php');
    exit();
}

$user_id = $_GET['id'];
$user = $pdo->prepare("SELECT * FROM users WHERE id = ? AND role = 'user'")->execute([$user_id])->fetch();

if (!$user) {
    header('Location: user.php');
    exit();
}

// Ambil riwayat peminjaman user
$peminjaman = $pdo->prepare("
    SELECT p.*, b.judul, b.cover 
    FROM peminjaman p 
    JOIN buku b ON p.buku_id = b.id 
    WHERE p.user_id = ? 
    ORDER BY p.tanggal_pinjam DESC
")->execute([$user_id])->fetchAll();

// Statistik user
$total_pinjam = $pdo->prepare("SELECT COUNT(*) FROM peminjaman WHERE user_id = ?")->execute([$user_id])->fetchColumn();
$sedang_dipinjam = $pdo->prepare("SELECT COUNT(*) FROM peminjaman WHERE user_id = ? AND status = 'dipinjam'")->execute([$user_id])->fetchColumn();
$total_denda = $pdo->prepare("SELECT SUM(denda) FROM peminjaman WHERE user_id = ? AND denda > 0")->execute([$user_id])->fetchColumn();
?>

<?php include '../includes/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Detail User: <?php echo $user['nama']; ?></h1>
    <a href="user.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Informasi User</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th>Username</th>
                        <td><?php echo $user['username']; ?></td>
                    </tr>
                    <tr>
                        <th>Nama</th>
                        <td><?php echo $user['nama']; ?></td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td><?php echo $user['email']; ?></td>
                    </tr>
                    <tr>
                        <th>Tanggal Daftar</th>
                        <td><?php echo date('d-m-Y H:i', strtotime($user['created_at'])); ?></td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">Statistik</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <div class="border rounded p-3">
                            <h4 class="text-primary"><?php echo $total_pinjam; ?></h4>
                            <small>Total Pinjaman</small>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="border rounded p-3">
                            <h4 class="text-warning"><?php echo $sedang_dipinjam; ?></h4>
                            <small>Sedang Dipinjam</small>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="border rounded p-3">
                            <h4 class="text-danger">Rp <?php echo number_format($total_denda, 0, ',', '.'); ?></h4>
                            <small>Total Denda</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Riwayat Peminjaman</h5>
            </div>
            <div class="card-body">
                <?php if (count($peminjaman) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Buku</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Batas Kembali</th>
                                    <th>Status</th>
                                    <th>Denda</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($peminjaman as $p): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if ($p['cover']): ?>
                                                <img src="../assets/uploads/books/<?php echo $p['cover']; ?>" alt="Cover" style="width: 40px; height: 60px; object-fit: cover;" class="me-3">
                                            <?php else: ?>
                                                <div class="bg-light d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 60px;">
                                                    <i class="fas fa-book text-muted"></i>
                                                </div>
                                            <?php endif; ?>
                                            <?php echo $p['judul']; ?>
                                        </div>
                                    </td>
                                    <td><?php echo $p['tanggal_pinjam']; ?></td>
                                    <td><?php echo $p['tanggal_kembali']; ?></td>
                                    <td>
                                        <span class="badge bg-<?php 
                                            echo $p['status'] == 'dipinjam' ? 'warning' : 
                                                 ($p['status'] == 'dikembalikan' ? 'success' : 'danger'); 
                                        ?>">
                                            <?php echo $p['status']; ?>
                                        </span>
                                    </td>
                                    <td>Rp <?php echo number_format($p['denda'], 0, ',', '.'); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center">User belum pernah meminjam buku.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>