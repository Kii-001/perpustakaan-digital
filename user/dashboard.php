<?php
// File: user/dashboard.php
include '../includes/config.php';
include '../includes/auth.php';

if ($_SESSION['role'] != 'user') {
    header("Location: ../admin/dashboard.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Hitung statistik user
$buku_dipinjam = $pdo->prepare("SELECT COUNT(*) FROM peminjaman WHERE user_id = ? AND status = 'dipinjam'");
$buku_dipinjam->execute([$user_id]);
$total_dipinjam = $buku_dipinjam->fetchColumn();

$riwayat_peminjaman = $pdo->prepare("SELECT COUNT(*) FROM peminjaman WHERE user_id = ?");
$riwayat_peminjaman->execute([$user_id]);
$total_riwayat = $riwayat_peminjaman->fetchColumn();

$denda_belum_bayar = $pdo->prepare("
    SELECT SUM(d.jumlah_denda) 
    FROM denda d 
    JOIN peminjaman p ON d.peminjaman_id = p.id 
    WHERE p.user_id = ? AND d.status = 'belum_bayar'
");
$denda_belum_bayar->execute([$user_id]);
$total_denda = $denda_belum_bayar->fetchColumn();

// Buku yang sedang dipinjam
$buku_saya = $pdo->prepare("
    SELECT p.*, b.judul, b.penulis, b.gambar 
    FROM peminjaman p 
    JOIN buku b ON p.buku_id = b.id 
    WHERE p.user_id = ? AND p.status = 'dipinjam'
    ORDER BY p.tanggal_harus_kembali ASC
");
$buku_saya->execute([$user_id]);
$buku_dipinjam_list = $buku_saya->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Perpustakaan Digital</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <div class="main-content">
            <?php include 'includes/header.php'; ?>
            
            <div class="cards-grid">
                <div class="card">
                    <div class="card-icon primary">
                        <i>📚</i>
                    </div>
                    <h3><?php echo $total_dipinjam; ?></h3>
                    <p>Sedang Dipinjam</p>
                </div>
                
                <div class="card">
                    <div class="card-icon success">
                        <i>📖</i>
                    </div>
                    <h3><?php echo $total_riwayat; ?></h3>
                    <p>Total Peminjaman</p>
                </div>
                
                <div class="card">
                    <div class="card-icon danger">
                        <i>💰</i>
                    </div>
                    <h3>Rp <?php echo number_format($total_denda, 0, ',', '.'); ?></h3>
                    <p>Denda Belum Bayar</p>
                </div>
            </div>
            
            <div class="table-container">
                <h2>Buku yang Sedang Dipinjam</h2>
                
                <?php if (count($buku_dipinjam_list) > 0): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Harus Kembali</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($buku_dipinjam_list as $buku): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($buku['judul']); ?></strong><br>
                                <small>Oleh: <?php echo htmlspecialchars($buku['penulis']); ?></small>
                            </td>
                            <td><?php echo formatTanggal($buku['tanggal_pinjam']); ?></td>
                            <td>
                                <?php 
                                $harus_kembali = strtotime($buku['tanggal_harus_kembali']);
                                $sekarang = time();
                                $selisih = ($harus_kembali - $sekarang) / (60 * 60 * 24);
                                
                                if ($selisih < 0) {
                                    echo '<span style="color: var(--danger);">' . formatTanggal($buku['tanggal_harus_kembali']) . ' (Terlambat)</span>';
                                } else {
                                    echo formatTanggal($buku['tanggal_harus_kembali']);
                                }
                                ?>
                            </td>
                            <td>
                                <a href="peminjaman/kembalikan.php?id=<?php echo $buku['id']; ?>" class="btn btn-success btn-sm">Kembalikan</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <p style="text-align: center; padding: 20px; color: var(--gray);">
                    Tidak ada buku yang sedang dipinjam.
                </p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script src="../assets/js/main.js"></script>
</body>
</html>