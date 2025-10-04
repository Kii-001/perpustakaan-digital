<?php
include '../includes/config.php';
include '../includes/auth.php';
redirectIfNotLoggedIn();

$buku = $pdo->query("SELECT * FROM buku WHERE stok > 0 ORDER BY id DESC")->fetchAll();
?>

<?php include '../includes/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Katalog Buku</h1>
</div>

<div class="row">
    <?php foreach ($buku as $b): ?>
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
            <?php if ($b['cover']): ?>
                <img src="../assets/uploads/books/<?php echo $b['cover']; ?>" class="card-img-top" alt="Cover" style="height: 300px; object-fit: cover;">
            <?php else: ?>
                <div class="bg-light d-flex align-items-center justify-content-center" style="height: 300px;">
                    <i class="fas fa-book fa-5x text-muted"></i>
                </div>
            <?php endif; ?>
            <div class="card-body">
                <h5 class="card-title"><?php echo $b['judul']; ?></h5>
                <p class="card-text text-muted">Oleh: <?php echo $b['penulis']; ?></p>
                <p class="card-text"><?php echo substr($b['deskripsi'], 0, 100); ?>...</p>
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">Stok: <?php echo $b['stok']; ?></small>
                    <div>
                        <?php if ($b['file_pdf']): ?>
                            <a href="../baca_buku.php?id=<?php echo $b['id']; ?>" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-book-open"></i> Baca
                            </a>
                        <?php endif; ?>
                        <a href="pinjam.php?id=<?php echo $b['id']; ?>" class="btn btn-sm btn-primary">
                            <i class="fas fa-hand-holding"></i> Pinjam
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php include '../includes/footer.php'; ?>