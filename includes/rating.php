<?php
// Tambahkan table ratings di database
/*
CREATE TABLE ratings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    buku_id INT,
    rating TINYINT CHECK (rating >= 1 AND rating <= 5),
    review TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (buku_id) REFERENCES buku(id) ON DELETE CASCADE,
    UNIQUE KEY unique_rating (user_id, buku_id)
);
*/

function getBookRating($pdo, $buku_id) {
    $stmt = $pdo->prepare("
        SELECT 
            AVG(rating) as average_rating,
            COUNT(*) as total_ratings
        FROM ratings 
        WHERE buku_id = ?
    ");
    $stmt->execute([$buku_id]);
    return $stmt->fetch();
}

function getUserRating($pdo, $user_id, $buku_id) {
    $stmt = $pdo->prepare("SELECT * FROM ratings WHERE user_id = ? AND buku_id = ?");
    $stmt->execute([$user_id, $buku_id]);
    return $stmt->fetch();
}

function saveRating($pdo, $user_id, $buku_id, $rating, $review = null) {
    // Check if user has borrowed this book
    $has_borrowed = $pdo->prepare("
        SELECT id FROM peminjaman 
        WHERE user_id = ? AND buku_id = ? AND status = 'dikembalikan'
    ")->execute([$user_id, $buku_id])->fetch();
    
    if (!$has_borrowed) {
        return ['success' => false, 'error' => 'Anda harus meminjam dan mengembalikan buku sebelum memberikan rating'];
    }
    
    $stmt = $pdo->prepare("
        INSERT INTO ratings (user_id, buku_id, rating, review) 
        VALUES (?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE rating = VALUES(rating), review = VALUES(review)
    ");
    
    if ($stmt->execute([$user_id, $buku_id, $rating, $review])) {
        return ['success' => true];
    } else {
        return ['success' => false, 'error' => 'Gagal menyimpan rating'];
    }
}

function getRecentReviews($pdo, $limit = 5) {
    $stmt = $pdo->prepare("
        SELECT r.*, u.nama, u.username, b.judul 
        FROM ratings r
        JOIN users u ON r.user_id = u.id
        JOIN buku b ON r.buku_id = b.id
        ORDER BY r.created_at DESC 
        LIMIT ?
    ");
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}
?>

<!-- Komponen Rating Stars -->
<div class="rating-stars">
    <?php for ($i = 1; $i <= 5; $i++): ?>
        <i class="fas fa-star <?php echo $i <= $rating ? 'text-warning' : 'text-muted'; ?>" 
           data-rating="<?php echo $i; ?>"></i>
    <?php endfor; ?>
    <small class="text-muted ms-2">(<?php echo $total_ratings; ?> ulasan)</small>
</div>