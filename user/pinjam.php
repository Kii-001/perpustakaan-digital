<?php
include '../includes/config.php';
include '../includes/auth.php';
redirectIfNotLoggedIn();

if (!isset($_GET['id'])) {
    header('Location: buku.php');
    exit();
}

$buku_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Cek buku
$buku = $pdo->prepare("SELECT * FROM buku WHERE id = ?")->execute([$buku_id])->fetch();
if (!$buku || $buku['stok'] <= 0) {
    header('Location: buku.php?error=Buku tidak tersedia');
    exit();
}

// Cek apakah user sudah meminjam buku yang sama dan belum dikembalikan
$cek_pinjaman = $pdo->prepare("SELECT id FROM peminjaman WHERE user_id = ? AND buku_id = ? AND status = 'dipinjam'")->execute([$user_id, $buku_id])->fetch();
if ($cek_pinjaman) {
    header('Location: buku.php?error=Anda sudah meminjam buku ini');
    exit();
}

// Proses peminjaman
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tanggal_pinjam = date('Y-m-d');
    $tanggal_kembali = date('Y-m-d', strtotime('+7 days')); // 7 hari batas peminjaman
    
    $stmt = $pdo->prepare("INSERT INTO peminjaman (user_id, buku_id, tanggal_pinjam, tanggal_kembali, status) VALUES (?, ?, ?, ?, 'dipinjam')");
    $stmt->execute([$user_id, $buku_id, $tanggal_pinjam, $tanggal_kembali]);
    
    // Kurangi stok buku
    $pdo->prepare("UPDATE buku SET stok = stok - 1 WHERE id = ?")->execute([$buku_id]);
    
    header('Location: dashboard.php?success=Buku berhasil dipinjam');
    exit();
}
?>

<?php include '../includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-warning text-white">
                <h4 class="mb-0"><i class="fas fa-hand-holding"></i> Pinjam Buku</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <?php if ($buku['cover']): ?>
                            <img src="../assets/uploads/books/<?php echo $buku['cover']; ?>" class="img-fluid rounded" alt="Cover">
                        <?php else: ?>
                            <div class="bg-light d-flex align-items-center justify-content-center rounded" style="height: 200px;">
                                <i class="fas fa-book fa-3x text-muted"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-8">
                        <h3><?php echo $buku['judul']; ?></h3>
                        <p class="text-muted">Oleh: <?php echo $buku['penulis']; ?></p>
                        <p><strong>Penerbit:</strong> <?php echo $buku['penerbit']; ?></p>
                        <p><strong>Tahun:</strong> <?php echo $buku['tahun_terbit']; ?></p>
                        <p><strong>Kategori:</strong> <?php echo $buku['kategori']; ?></p>
                        <p><?php echo $buku['deskripsi']; ?></p>
                    </div>
                </div>
                
                <hr>
                
                <div class="alert alert-info">
                    <h5><i class="fas fa-info-circle"></i> Informasi Peminjaman</h5>
                    <ul class="mb-0">
                        <li>Batas peminjaman: <strong>7 hari</strong></li>
                        <li>Denda keterlambatan: <strong>Rp 2.000/hari</strong></li>
                        <li>Buku harus dikembalikan sebelum: <strong><?php echo date('d-m-Y', strtotime('+7 days')); ?></strong></li>
                    </ul>
                </div>
                
                <form method="POST">
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-warning btn-lg" onclick="return confirm('Yakin ingin meminjam buku ini?')">
                            <i class="fas fa-check"></i> Konfirmasi Peminjaman
                        </button>
                        <a href="buku.php" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>