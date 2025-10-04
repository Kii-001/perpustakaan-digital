<?php
include 'includes/config.php';
include 'includes/auth.php';

// Ambil buku terbaru
$buku_terbaru = $pdo->query("SELECT * FROM buku WHERE stok > 0 ORDER BY created_at DESC LIMIT 6")->fetchAll();

// Statistik
$total_buku = $pdo->query("SELECT COUNT(*) FROM buku")->fetchColumn();
$total_user = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
$total_peminjaman = $pdo->query("SELECT COUNT(*) FROM peminjaman WHERE status = 'dipinjam'")->fetchColumn();
?>

<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero bg-primary text-white py-5 mb-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="display-4 fw-bold">Selamat Datang di Perpustakaan Digital</h1>
                <p class="lead">Jelajahi ribuan buku digital berkualitas dengan mudah dan gratis. Baca kapan saja, di mana saja.</p>
                <?php if (!isLoggedIn()): ?>
                    <div class="mt-4">
                        <a href="register.php" class="btn btn-light btn-lg me-3">Daftar Sekarang</a>
                        <a href="login.php" class="btn btn-outline-light btn-lg">Login</a>
                    </div>
                <?php else: ?>
                    <div class="mt-4">
                        <?php if (isAdmin()): ?>
                            <a href="admin/dashboard.php" class="btn btn-light btn-lg">Dashboard Admin</a>
                        <?php else: ?>
                            <a href="user/dashboard.php" class="btn btn-light btn-lg">Dashboard Saya</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="col-md-6 text-center">
                <i class="fas fa-book-open display-1"></i>
            </div>
        </div>
    </div>
</section>

<!-- Statistik -->
<section class="stats py-5">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <i class="fas fa-book fa-3x text-primary mb-3"></i>
                        <h3 class="text-primary"><?php echo $total_buku; ?></h3>
                        <p class="text-muted">Total Buku</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <i class="fas fa-users fa-3x text-success mb-3"></i>
                        <h3 class="text-success"><?php echo $total_user; ?></h3>
                        <p class="text-muted">Anggota</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <i class="fas fa-book-reader fa-3x text-warning mb-3"></i>
                        <h3 class="text-warning"><?php echo $total_peminjaman; ?></h3>
                        <p class="text-muted">Sedang Dipinjam</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <i class="fas fa-clock fa-3x text-info mb-3"></i>
                        <h3 class="text-info">24/7</h3>
                        <p class="text-muted">Akses Online</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Buku Terbaru -->
<section class="new-books py-5 bg-light">
    <div class="container">
        <div class="row mb-4">
            <div class="col">
                <h2 class="text-center">Buku Terbaru</h2>
                <p class="text-center text-muted">Temukan koleksi buku terbaru kami</p>
            </div>
        </div>
        <div class="row">
            <?php foreach ($buku_terbaru as $buku): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <?php if ($buku['cover']): ?>
                        <img src="assets/uploads/books/<?php echo $buku['cover']; ?>" class="card-img-top" alt="Cover" style="height: 250px; object-fit: cover;">
                    <?php else: ?>
                        <div class="bg-light d-flex align-items-center justify-content-center" style="height: 250px;">
                            <i class="fas fa-book fa-3x text-muted"></i>
                        </div>
                    <?php endif; ?>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $buku['judul']; ?></h5>
                        <p class="card-text text-muted">Oleh: <?php echo $buku['penulis']; ?></p>
                        <p class="card-text"><?php echo substr($buku['deskripsi'], 0, 100); ?>...</p>
                    </div>
                    <div class="card-footer bg-transparent">
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">Stok: <?php echo $buku['stok']; ?></small>
                            <?php if (isLoggedIn() && !isAdmin()): ?>
                                <a href="user/pinjam.php?id=<?php echo $buku['id']; ?>" class="btn btn-sm btn-primary">Pinjam</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php if (isLoggedIn() && !isAdmin()): ?>
        <div class="row mt-4">
            <div class="col text-center">
                <a href="user/buku.php" class="btn btn-primary">Lihat Semua Buku</a>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Footer -->
<footer class="bg-dark text-white py-4 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <h5><i class="fas fa-book"></i> Perpustakaan Digital</h5>
                <p>Membaca adalah jendela dunia. Mari bersama membangun budaya literasi digital.</p>
            </div>
            <div class="col-md-3">
                <h5>Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="index.php" class="text-white">Home</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li><a href="<?php echo isAdmin() ? 'admin/dashboard.php' : 'user/dashboard.php'; ?>" class="text-white">Dashboard</a></li>
                    <?php else: ?>
                        <li><a href="login.php" class="text-white">Login</a></li>
                        <li><a href="register.php" class="text-white">Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="col-md-3">
                <h5>Kontak</h5>
                <ul class="list-unstyled">
                    <li><i class="fas fa-envelope"></i> info@perpustakaandigital.com</li>
                    <li><i class="fas fa-phone"></i> (021) 1234-5678</li>
                    <li><i class="fas fa-map-marker-alt"></i> Jakarta, Indonesia</li>
                </ul>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col text-center">
                <p>&copy; 2024 Perpustakaan Digital. All rights reserved.</p>
            </div>
        </div>
    </div>
</footer>

<?php include 'includes/footer.php'; ?>