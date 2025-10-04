<?php
include 'includes/config.php';
include 'includes/auth.php';

$search_term = $_GET['q'] ?? '';
$kategori = $_GET['kategori'] ?? '';
$sort = $_GET['sort'] ?? 'terbaru';

// Build query
$where_conditions = ["b.stok > 0"];
$params = [];

if (!empty($search_term)) {
    $where_conditions[] = "(b.judul LIKE ? OR b.penulis LIKE ? OR b.deskripsi LIKE ? OR b.penerbit LIKE ?)";
    $search_like = "%$search_term%";
    $params = array_merge($params, [$search_like, $search_like, $search_like, $search_like]);
}

if (!empty($kategori)) {
    $where_conditions[] = "b.kategori = ?";
    $params[] = $kategori;
}

$where_sql = implode(' AND ', $where_conditions);

// Sort order
$order_sql = match($sort) {
    'terlama' => 'b.created_at ASC',
    'judul_asc' => 'b.judul ASC',
    'judul_desc' => 'b.judul DESC',
    'populer' => 'total_pinjam DESC',
    default => 'b.created_at DESC'
};

// Get categories for filter
$kategories = $pdo->query("SELECT DISTINCT kategori FROM buku WHERE kategori IS NOT NULL AND kategori != '' ORDER BY kategori")->fetchAll();

// Execute search query
$sql = "
    SELECT b.*, COUNT(p.id) as total_pinjam 
    FROM buku b 
    LEFT JOIN peminjaman p ON b.id = p.buku_id 
    WHERE $where_sql 
    GROUP BY b.id 
    ORDER BY $order_sql
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$buku = $stmt->fetchAll();
?>

<?php include 'includes/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Pencarian Buku</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <span class="text-muted">Ditemukan <?php echo count($buku); ?> hasil</span>
    </div>
</div>

<!-- Search Form -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-6">
                <input type="text" class="form-control" name="q" value="<?php echo htmlspecialchars($search_term); ?>" 
                       placeholder="Cari judul, penulis, penerbit...">
            </div>
            <div class="col-md-3">
                <select class="form-select" name="kategori">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($kategories as $kat): ?>
                        <option value="<?php echo $kat['kategori']; ?>" <?php echo $kategori == $kat['kategori'] ? 'selected' : ''; ?>>
                            <?php echo $kat['kategori']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select" name="sort">
                    <option value="terbaru" <?php echo $sort == 'terbaru' ? 'selected' : ''; ?>>Terbaru</option>
                    <option value="terlama" <?php echo $sort == 'terlama' ? 'selected' : ''; ?>>Terlama</option>
                    <option value="judul_asc" <?php echo $sort == 'judul_asc' ? 'selected' : ''; ?>>Judul A-Z</option>
                    <option value="judul_desc" <?php echo $sort == 'judul_desc' ? 'selected' : ''; ?>>Judul Z-A</option>
                    <option value="populer" <?php echo $sort == 'populer' ? 'selected' : ''; ?>>Paling Populer</option>
                </select>
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Results -->
<?php if (count($buku) > 0): ?>
    <div class="row">
        <?php foreach ($buku as $b): ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm book-card">
                <div class="position-relative">
                    <?php if ($b['cover']): ?>
                        <img src="assets/uploads/books/<?php echo $b['cover']; ?>" class="card-img-top" alt="Cover" style="height: 300px; object-fit: cover;">
                    <?php else: ?>
                        <div class="bg-light d-flex align-items-center justify-content-center" style="height: 300px;">
                            <i class="fas fa-book fa-3x text-muted"></i>
                        </div>
                    <?php endif; ?>
                    <?php if ($b['total_pinjam'] > 0): ?>
                        <span class="position-absolute top-0 end-0 badge bg-warning m-2">
                            <i class="fas fa-fire"></i> Populer
                        </span>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <h5 class="card-title"><?php echo $b['judul']; ?></h5>
                    <p class="card-text text-muted">
                        <i class="fas fa-user-edit"></i> <?php echo $b['penulis']; ?>
                    </p>
                    <p class="card-text"><?php echo substr($b['deskripsi'], 0, 100); ?>...</p>
                    
                    <div class="book-meta mb-3">
                        <?php if ($b['penerbit']): ?>
                            <small class="text-muted d-block">
                                <i class="fas fa-building"></i> <?php echo $b['penerbit']; ?>
                            </small>
                        <?php endif; ?>
                        <?php if ($b['tahun_terbit']): ?>
                            <small class="text-muted d-block">
                                <i class="fas fa-calendar"></i> <?php echo $b['tahun_terbit']; ?>
                            </small>
                        <?php endif; ?>
                        <?php if ($b['kategori']): ?>
                            <span class="badge bg-secondary"><?php echo $b['kategori']; ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-footer bg-transparent">
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            Stok: <span class="fw-bold <?php echo $b['stok'] > 0 ? 'text-success' : 'text-danger'; ?>">
                                <?php echo $b['stok']; ?>
                            </span>
                        </small>
                        <div>
                            <?php if ($b['file_pdf']): ?>
                                <a href="baca_buku.php?id=<?php echo $b['id']; ?>" class="btn btn-sm btn-outline-primary" title="Baca Buku">
                                    <i class="fas fa-book-open"></i>
                                </a>
                            <?php endif; ?>
                            <?php if (isLoggedIn() && !isAdmin() && $b['stok'] > 0): ?>
                                <a href="user/pinjam.php?id=<?php echo $b['id']; ?>" class="btn btn-sm btn-primary">
                                    <i class="fas fa-hand-holding"></i> Pinjam
                                </a>
                            <?php elseif (!isLoggedIn()): ?>
                                <a href="login.php" class="btn btn-sm btn-outline-secondary">Login untuk Pinjam</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="text-center py-5">
        <i class="fas fa-search fa-4x text-muted mb-3"></i>
        <h4 class="text-muted">Tidak ada buku yang ditemukan</h4>
        <p class="text-muted">Coba gunakan kata kunci lain atau filter yang berbeda</p>
        <a href="search.php" class="btn btn-primary">Reset Pencarian</a>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>