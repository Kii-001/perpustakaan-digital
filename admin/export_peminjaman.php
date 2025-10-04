<?php
function getUnreadNotifications($pdo, $user_id = null) {
    if ($user_id) {
        $stmt = $pdo->prepare("
            SELECT * FROM notifications 
            WHERE user_id = ? AND is_read = 0 
            ORDER BY created_at DESC 
            LIMIT 10
        ");
        $stmt->execute([$user_id]);
    } else {
        $stmt = $pdo->query("
            SELECT * FROM notifications 
            WHERE is_read = 0 
            ORDER BY created_at DESC 
            LIMIT 10
        ");
    }
    return $stmt->fetchAll();
}

function addNotification($pdo, $user_id, $message, $type = 'info', $link = null) {
    $stmt = $pdo->prepare("
        INSERT INTO notifications (user_id, message, type, link, created_at) 
        VALUES (?, ?, ?, ?, NOW())
    ");
    return $stmt->execute([$user_id, $message, $type, $link]);
}

function markAsRead($pdo, $notification_id) {
    $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE id = ?");
    return $stmt->execute([$notification_id]);
}
?>

<!-- Tambahkan table notifications di database.sql -->
<!-- 
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    message TEXT NOT NULL,
    type ENUM('info','success','warning','danger') DEFAULT 'info',
    link VARCHAR(255),
    is_read TINYINT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
-->