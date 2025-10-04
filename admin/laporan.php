<?php
include '../includes/config.php';
include '../includes/auth.php';
redirectIfNotLoggedIn();
redirectIfNotAdmin();

// Filter tanggal
$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date = $_GET['end_date'] ?? date('Y-m-t');

// Statistik umum
$total_buku = $pdo->query("SELECT COUNT(*) FROM buku")->fetchColumn();
$total_user = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();

// Statistik periode
$peminjaman_periode = $pdo->prepare("
    SELECT COUNT(*) FROM peminjaman 
    WHERE tanggal_pinjam BETWEEN ? AND ?
")->execute([$start_date, $end_date])->fetchColumn();

$pengembalian_periode = $pdo->prepare("
    SELECT COUNT(*) FROM peminjaman 
    WHERE tanggal_dikembalikan BETWEEN ? AND ?
")->execute([$start_date, $end_date])->fetchColumn();

$denda_periode = $pdo->prepare("
    SELECT SUM(denda) FROM peminjaman 
    WHERE tanggal_dikembalikan BETWEEN ? AND ? AND denda > 0
")->execute([$start_date, $end_date])->fetchColumn();

// Buku paling populer
$buku_populer = $pdo->query("
    SELECT b.judul, b.penulis, COUNT(p.id) as total_pinjam 
    FROM buku b 
    LEFT JOIN peminjaman p ON b.id = p.buku_id 
    GROUP BY b.id 
    ORDER BY total_pinjam DESC 
    LIMIT 5
")->fetchAll();

// User paling aktif
$user_aktif = $pdo->query("
    SELECT u.nama, u.username, COUNT(p.id) as total_pinjam 
    FROM users u 
    LEFT JOIN peminjaman p ON u.id = p.user_id 
    WHERE u.role = 'user'
    GROUP BY u.id 
    ORDER BY total_pinjam DESC 
    LIMIT 5
")->fetchAll();
?>

<?php include '../includes/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Laporan dan Statistik</h1>
</div>

<!-- Filter Form -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Filter Periode</h5>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <label for="start_date" class="form-label">Tanggal Mulai</label>
                <input type="date" class="form-control" id="start_date" name="start_date" value="<?php echo $start_date; ?>">
            </div>
            <div class="col-md-4">
                <label for="end_date" class="form-label">Tanggal Selesai</label>
                <input type="date" class="form-control" id="end_date" name="end_date" value="<?php echo $end_date; ?>">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">Filter</button>
                <a href="laporan.php" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Statistik Utama -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body text-center">
                <h3><?php echo $total_buku; ?></h3>
                <p>Total Buku</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <h3><?php echo $total_user; ?></h3>
                <p>Total User</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body text-center">
                <h3><?php echo $peminjaman_periode; ?></h3>
                <p>Peminjaman (Periode)</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body text-center">
                <h3>Rp <?php echo number_format($denda_periode, 0, ',', '.'); ?></h3>
                <p>Denda (Periode)</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Buku Paling Populer -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Buku Paling Populer</h5>
            </div>
            <div class="card-body">
                <?php if (count($buku_populer) > 0): ?>
                    <div class="list-group">
                        <?php foreach ($buku_populer as $index => $buku): ?>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1"><?php echo $index + 1 . '. ' . $buku['judul']; ?></h6>
                                <small class="text-muted">Oleh: <?php echo $buku['penulis']; ?></small>
                            </div>
                            <span class="badge bg-primary rounded-pill"><?php echo $buku['total_pinjam']; ?> pinjam</span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center">Belum ada data peminjaman.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- User Paling Aktif -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">User Paling Aktif</h5>
            </div>
            <div class="card-body">
                <?php if (count($user_aktif) > 0): ?>
                    <div class="list-group">
                        <?php foreach ($user_aktif as $index => $user): ?>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1"><?php echo $index + 1 . '. ' . $user['nama']; ?></h6>
                                <small class="text-muted">@<?php echo $user['username']; ?></small>
                            </div>
                            <span class="badge bg-success rounded-pill"><?php echo $user['total_pinjam']; ?> pinjam</span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center">Belum ada data user aktif.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Export Laporan -->
<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0">Export Laporan</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                <a href="export_peminjaman.php?start_date=<?php echo $start_date; ?>&end_date=<?php echo $end_date; ?>" class="btn btn-outline-primary w-100 mb-2">
                    <i class="fas fa-file-export"></i> Export Data Peminjaman
                </a>
            </div>
            <div class="col-md-4">
                <a href="export_buku.php" class="btn btn-outline-success w-100 mb-2">
                    <i class="fas fa-file-export"></i> Export Data Buku
                </a>
            </div>
            <div class="col-md-4">
                <a href="export_user.php" class="btn btn-outline-info w-100 mb-2">
                    <i class="fas fa-file-export"></i> Export Data User
                </a>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>