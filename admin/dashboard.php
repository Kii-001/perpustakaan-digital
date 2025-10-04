<?php
include '../includes/config.php';
include '../includes/auth.php';
redirectIfNotLoggedIn();
redirectIfNotAdmin();

// Statistik
$total_buku = $pdo->query("SELECT COUNT(*) FROM buku")->fetchColumn();
$total_user = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
$total_peminjaman = $pdo->query("SELECT COUNT(*) FROM peminjaman WHERE status = 'dipinjam'")->fetchColumn();
$total_denda = $pdo->query("SELECT SUM(denda) FROM peminjaman WHERE denda > 0")->fetchColumn();
?>

<?php include '../includes/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard Admin</h1>
</div>

<!-- Statistik -->
<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo $total_buku; ?></h4>
                        <p>Total Buku</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-book fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo $total_user; ?></h4>
                        <p>Total User</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo $total_peminjaman; ?></h4>
                        <p>Sedang Dipinjam</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-book-reader fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>Rp <?php echo number_format($total_denda, 0, ',', '.'); ?></h4>
                        <p>Total Denda</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-money-bill-wave fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Peminjaman Terbaru -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Peminjaman Terbaru</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Buku</th>
                                <th>Tanggal Pinjam</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stmt = $pdo->query("
                                SELECT p.*, u.nama, b.judul 
                                FROM peminjaman p 
                                JOIN users u ON p.user_id = u.id 
                                JOIN buku b ON p.buku_id = b.id 
                                ORDER BY p.tanggal_pinjam DESC 
                                LIMIT 5
                            ");
                            while ($row = $stmt->fetch()):
                            ?>
                            <tr>
                                <td><?php echo $row['nama']; ?></td>
                                <td><?php echo $row['judul']; ?></td>
                                <td><?php echo $row['tanggal_pinjam']; ?></td>
                                <td>
                                    <span class="badge bg-<?php 
                                        echo $row['status'] == 'dipinjam' ? 'warning' : 
                                             ($row['status'] == 'dikembalikan' ? 'success' : 'danger'); 
                                    ?>">
                                        <?php echo $row['status']; ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>