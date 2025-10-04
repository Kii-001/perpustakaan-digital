<?php
include '../includes/config.php';
include '../includes/auth.php';
redirectIfNotLoggedIn();
redirectIfNotAdmin();

// Update status pengembalian
if (isset($_GET['kembalikan'])) {
    $id = $_GET['kembalikan'];
    $tanggal_dikembalikan = date('Y-m-d');
    
    // Hitung denda jika terlambat
    $peminjaman = $pdo->prepare("SELECT * FROM peminjaman WHERE id = ?")->execute([$id])->fetch();
    $denda = 0;
    
    if ($tanggal_dikembalikan > $peminjaman['tanggal_kembali']) {
        $terlambat = (strtotime($tanggal_dikembalikan) - strtotime($peminjaman['tanggal_kembali'])) / (60 * 60 * 24);
        $denda = $terlambat * 2000; // Rp 2.000 per hari
    }
    
    $stmt = $pdo->prepare("UPDATE peminjaman SET tanggal_dikembalikan = ?, status = 'dikembalikan', denda = ? WHERE id = ?");
    $stmt->execute([$tanggal_dikembalikan, $denda, $id]);
    
    // Tambah stok buku
    $pdo->prepare("UPDATE buku SET stok = stok + 1 WHERE id = ?")->execute([$peminjaman['buku_id']]);
    
    header('Location: peminjaman.php?success=Buku berhasil dikembalikan');
    exit();
}

$peminjaman = $pdo->query("
    SELECT p.*, u.username, u.nama, b.judul 
    FROM peminjaman p 
    JOIN users u ON p.user_id = u.id 
    JOIN buku b ON p.buku_id = b.id 
    ORDER BY p.tanggal_pinjam DESC
")->fetchAll();
?>

<?php include '../includes/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Kelola Peminjaman</h1>
</div>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success"><?php echo $_GET['success']; ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Batas Kembali</th>
                        <th>Status</th>
                        <th>Denda</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($peminjaman as $p): ?>
                    <tr>
                        <td>
                            <div>
                                <strong><?php echo $p['nama']; ?></strong><br>
                                <small class="text-muted">@<?php echo $p['username']; ?></small>
                            </div>
                        </td>
                        <td><?php echo $p['judul']; ?></td>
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
                        <td>
                            <?php if ($p['status'] == 'dipinjam'): ?>
                                <a href="peminjaman.php?kembalikan=<?php echo $p['id']; ?>" class="btn btn-sm btn-success" onclick="return confirm('Konfirmasi pengembalian?')">
                                    <i class="fas fa-check"></i> Kembalikan
                                </a>
                            <?php else: ?>
                                <span class="text-muted">Selesai</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>