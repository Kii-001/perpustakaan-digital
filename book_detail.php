<?php
include 'includes/config.php';
include 'includes/auth.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$buku_id = $_GET['id'];
$buku = $pdo->prepare("SELECT * FROM buku WHERE id = ?")->execute([$buku_id])->fetch();

if (!$buku) {
    header('Location: index.php');
    exit();
}

// Get rating info
$rating_info = getBookRating($pdo, $buku_id);
$user_rating = isLoggedIn() ? getUserRating($pdo, $_SESSION['user_id'], $buku_id) : null;

// Get recent reviews
$reviews = $pdo->prepare("
    SELECT r.*, u.nama, u.username 
    FROM ratings r
    JOIN users u ON r.user_id = u.id
    WHERE r.buku_id = ?
    ORDER BY r.created_at DESC
    LIMIT 10
")->execute([$buku_id])->fetchAll();

// Handle rating submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isLoggedIn() && !isAdmin()) {
    $rating = $_POST['rating'];
    $review = $_POST['review'];
    
    $result = saveRating($pdo, $_SESSION['user_id'], $buku_id, $rating, $review);
    
    if ($result['success']) {
        header('Location: book_detail.php?id=' . $buku_id . '&success=Rating berhasil disimpan');
    } else {
        header('Location: book_detail.php?id=' . $buku_id . '&error=' . urlencode($result['error']));
    }
    exit();
}
?>

<?php include 'includes/header.php'; ?>

<div class="row">
    <div class="col-md-4">
        <div class="card sticky-top" style="top: 100px;">
            <div class="card-body text-center">
                <?php if ($buku['cover']): ?>
                    <img src="assets/uploads/books/<?php echo $buku['cover']; ?>" class="img-fluid rounded" alt="Cover">
                <?php else: ?>
                    <div class="bg-light d-flex align-items-center justify-content-center rounded" style="height: 300px;">
                        <i class="fas fa-book fa-5x text-muted"></i>
                    </div>
                <?php endif; ?>
                
                <div class="mt-4">
                    <!-- Rating Display -->
                    <div class="rating-display mb-3">
                        <div class="h4 text-warning">
                            <?php
                            $avg_rating = $rating_info['average_rating'] ?? 0;
                            $full_stars = floor($avg_rating);
                            $has_half_star = ($avg_rating - $full_stars) >= 0.5;
                            
                            for ($i = 1; $i <= 5; $i++) {
                                if ($i <= $full_stars) {
                                    echo '<i class="fas fa-star"></i>';
                                } elseif ($i == $full_stars + 1 && $has_half_star) {
                                    echo '<i class="fas fa-star-half-alt"></i>';
                                } else {
                                    echo '<i class="far fa-star"></i>';
                                }
                            }
                            ?>
                        </div>
                        <div>
                            <strong><?php echo number_format($avg_rating, 1); ?></strong>
                            <small class="text-muted">(<?php echo $rating_info['total_ratings'] ?? 0; ?> ulasan)</small>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="d-grid gap-2">
                        <?php if ($buku['file_pdf']): ?>
                            <a href="baca_buku.php?id=<?php echo $buku['id']; ?>" class="btn btn-primary">
                                <i class="fas fa-book-open"></i> Baca Buku
                            </a>
                        <?php endif; ?>
                        
                        <?php if (isLoggedIn() && !isAdmin() && $buku['stok'] > 0): ?>
                            <a href="user/pinjam.php?id=<?php echo $buku['id']; ?>" class="btn btn-success">
                                <i class="fas fa-hand-holding"></i> Pinjam Buku
                            </a>
                        <?php elseif (!isLoggedIn()): ?>
                            <a href="login.php" class="btn btn-outline-primary">Login untuk Pinjam</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <!-- Book Information -->
        <div class="card mb-4">
            <div class="card-body">
                <h1 class="h3"><?php echo $buku['judul']; ?></h1>
                <p class="text-muted h5">Oleh: <?php echo $buku['penulis']; ?></p>
                
                <div class="row mt-4">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <?php if ($buku['penerbit']): ?>
                                <tr>
                                    <th width="120">Penerbit</th>
                                    <td><?php echo $buku['penerbit']; ?></td>
                                </tr>
                            <?php endif; ?>
                            <?php if ($buku['tahun_terbit']): ?>
                                <tr>
                                    <th>Tahun</th>
                                    <td><?php echo $buku['tahun_terbit']; ?></td>
                                </tr>
                            <?php endif; ?>
                            <?php if ($buku['kategori']): ?>
                                <tr>
                                    <th>Kategori</th>
                                    <td><span class="badge bg-secondary"><?php echo $buku['kategori']; ?></span></td>
                                </tr>
                            <?php endif; ?>
                            <tr>
                                <th>Stok</th>
                                <td>
                                    <span class="badge bg-<?php echo $buku['stok'] > 0 ? 'success' : 'danger'; ?>">
                                        <?php echo $buku['stok']; ?> tersedia
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <div class="mt-3">
                    <h5>Deskripsi</h5>
                    <p class="text-justify"><?php echo nl2br(htmlspecialchars($buku['deskripsi'])); ?></p>
                </div>
            </div>
        </div>
        
        <!-- Rating Form -->
        <?php if (isLoggedIn() && !isAdmin()): ?>
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Beri Rating</h5>
                </div>
                <div class="card-body">
                    <?php if (isset($_GET['success'])): ?>
                        <div class="alert alert-success"><?php echo $_GET['success']; ?></div>
                    <?php endif; ?>
                    
                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger"><?php echo $_GET['error']; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Rating</label>
                            <div class="rating-input">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="fas fa-star star-rating <?php echo $i <= ($user_rating['rating'] ?? 0) ? 'text-warning' : 'text-muted'; ?>" 
                                       data-rating="<?php echo $i; ?>"></i>
                                <?php endfor; ?>
                                <input type="hidden" name="rating" id="ratingValue" value="<?php echo $user_rating['rating'] ?? 0; ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Ulasan (opsional)</label>
                            <textarea class="form-control" name="review" rows="3" placeholder="Bagikan pengalaman Anda membaca buku ini..."><?php echo $user_rating['review'] ?? ''; ?></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Simpan Rating</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Reviews -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Ulasan Pembaca</h5>
            </div>
            <div class="card-body">
                <?php if (count($reviews) > 0): ?>
                    <?php foreach ($reviews as $review): ?>
                        <div class="review-item mb-4 pb-4 border-bottom">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <strong><?php echo $review['nama']; ?></strong>
                                    <small class="text-muted">@<?php echo $review['username']; ?></small>
                                </div>
                                <small class="text-muted"><?php echo date('d M Y', strtotime($review['created_at'])); ?></small>
                            </div>
                            
                            <div class="rating-stars mb-2">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="fas fa-star <?php echo $i <= $review['rating'] ? 'text-warning' : 'text-muted'; ?>" style="font-size: 0.8rem;"></i>
                                <?php endfor; ?>
                            </div>
                            
                            <?php if ($review['review']): ?>
                                <p class="mb-0"><?php echo nl2br(htmlspecialchars($review['review'])); ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted text-center">Belum ada ulasan untuk buku ini.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
// Rating stars interaction
document.querySelectorAll('.star-rating').forEach(star => {
    star.addEventListener('click', function() {
        const rating = this.getAttribute('data-rating');
        document.getElementById('ratingValue').value = rating;
        
        // Update stars display
        document.querySelectorAll('.star-rating').forEach(s => {
            if (s.getAttribute('data-rating') <= rating) {
                s.classList.add('text-warning');
                s.classList.remove('text-muted');
            } else {
                s.classList.remove('text-warning');
                s.classList.add('text-muted');
            }
        });
    });
    
    star.addEventListener('mouseover', function() {
        const rating = this.getAttribute('data-rating');
        document.querySelectorAll('.star-rating').forEach(s => {
            if (s.getAttribute('data-rating') <= rating) {
                s.classList.add('text-warning');
            } else {
                s.classList.remove('text-warning');
            }
        });
    });
});

document.querySelector('.rating-input').addEventListener('mouseleave', function() {
    const currentRating = document.getElementById('ratingValue').value;
    document.querySelectorAll('.star-rating').forEach(s => {
        if (s.getAttribute('data-rating') <= currentRating) {
            s.classList.add('text-warning');
            s.classList.remove('text-muted');
        } else {
            s.classList.remove('text-warning');
            s.classList.add('text-muted');
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>