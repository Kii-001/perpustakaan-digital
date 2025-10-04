<?php
include 'includes/config.php';

// Script untuk mengecek dan update denda otomatis
function updateDendaTerlambat($pdo) {
    // Cari peminjaman yang terlambat dan belum dikembalikan
    $today = date('Y-m-d');
    $stmt = $pdo->prepare("
        SELECT id, tanggal_kembali 
        FROM peminjaman 
        WHERE status = 'dipinjam' AND tanggal_kembali < ?
    ");
    $stmt->execute([$today]);
    $terlambat = $stmt->fetchAll();
    
    foreach ($terlambat as $pinjam) {
        // Hitung hari terlambat
        $terlambat_hari = (strtotime($today) - strtotime($pinjam['tanggal_kembali'])) / (60 * 60 * 24);
        $denda = $terlambat_hari * 2000; // Rp 2.000 per hari
        
        // Update status dan denda
        $pdo->prepare("
            UPDATE peminjaman 
            SET status = 'terlambat', denda = ? 
            WHERE id = ?
        ")->execute([$denda, $pinjam['id']]);
        
        // Tambahkan notifikasi
        $user_id = $pdo->prepare("SELECT user_id FROM peminjaman WHERE id = ?")->execute([$pinjam['id']])->fetchColumn();
        addNotification(
            $pdo, 
            $user_id, 
            "Peminjaman buku terlambat. Denda: Rp " . number_format($denda, 0, ',', '.'), 
            'warning',
            'user/denda.php'
        );
    }
    
    return count($terlambat);
}

// Jalankan fungsi
$total_updated = updateDendaTerlambat($pdo);
echo "Updated $total_updated late returns.";
?>

<!-- File ini bisa dijadikan cron job yang berjalan setiap hari -->