<?php
include '../includes/config.php';
include '../includes/auth.php';
redirectIfNotLoggedIn();
redirectIfNotAdmin();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['backup'])) {
    backupDatabase();
}

function backupDatabase() {
    global $pdo;
    
    $host = 'localhost';
    $dbname = 'perpustakaan_digital';
    $username = 'root';
    $password = '';
    
    $backup_file = 'backup/backup_' . date('Y-m-d_H-i-s') . '.sql';
    
    // Create backup directory if not exists
    if (!is_dir('backup')) {
        mkdir('backup', 0755, true);
    }
    
    // MySQL dump command
    $command = "mysqldump --host={$host} --user={$username} --password={$password} {$dbname} > {$backup_file}";
    
    system($command, $output);
    
    if ($output === 0) {
        return ['success' => true, 'file' => $backup_file];
    } else {
        return ['success' => false, 'error' => 'Backup gagal'];
    }
}

// Get existing backups
$backups = [];
if (is_dir('backup')) {
    $files = scandir('backup', SCANDIR_SORT_DESCENDING);
    foreach ($files as $file) {
        if ($file !== '.' && $file !== '..' && pathinfo($file, PATHINFO_EXTENSION) === 'sql') {
            $file_path = 'backup/' . $file;
            $backups[] = [
                'name' => $file,
                'path' => $file_path,
                'size' => filesize($file_path),
                'modified' => filemtime($file_path)
            ];
        }
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Backup Database</h1>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-warning">
                <h5 class="mb-0 text-white">Buat Backup</h5>
            </div>
            <div class="card-body">
                <p>Backup database akan menyimpan semua data termasuk buku, user, dan riwayat peminjaman.</p>
                <form method="POST">
                    <button type="submit" name="backup" class="btn btn-warning" onclick="return confirm('Buat backup database sekarang?')">
                        <i class="fas fa-database"></i> Buat Backup Sekarang
                    </button>
                </form>
                
                <?php if (isset($_POST['backup'])): ?>
                    <?php $result = backupDatabase(); ?>
                    <?php if ($result['success']): ?>
                        <div class="alert alert-success mt-3">
                            <i class="fas fa-check-circle"></i> Backup berhasil dibuat: <?php echo $result['file']; ?>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-danger mt-3">
                            <i class="fas fa-exclamation-circle"></i> <?php echo $result['error']; ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-info">
                <h5 class="mb-0 text-white">Backup yang Tersedia</h5>
            </div>
            <div class="card-body">
                <?php if (count($backups) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Nama File</th>
                                    <th>Ukuran</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($backups as $backup): ?>
                                <tr>
                                    <td><?php echo $backup['name']; ?></td>
                                    <td><?php echo formatBytes($backup['size']); ?></td>
                                    <td><?php echo date('d-m-Y H:i', $backup['modified']); ?></td>
                                    <td>
                                        <a href="<?php echo $backup['path']; ?>" class="btn btn-sm btn-success" download>
                                            <i class="fas fa-download"></i>
                                        </a>
                                        <a href="restore_backup.php?file=<?php echo urlencode($backup['name']); ?>" class="btn btn-sm btn-warning" 
                                           onclick="return confirm('Restore backup <?php echo $backup['name']; ?>? Tindakan ini akan mengganti data saat ini.')">
                                            <i class="fas fa-undo"></i>
                                        </a>
                                        <a href="delete_backup.php?file=<?php echo urlencode($backup['name']); ?>" class="btn btn-sm btn-danger"
                                           onclick="return confirm('Hapus backup <?php echo $backup['name']; ?>?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center">Belum ada backup</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
function formatBytes($bytes, $precision = 2) {
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    $bytes /= pow(1024, $pow);
    return round($bytes, $precision) . ' ' . $units[$pow];
}
?>

<?php include '../includes/footer.php'; ?>