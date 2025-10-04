<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="../index.php">
                <i class="fas fa-book"></i> Perpustakaan Digital
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <?php if (isLoggedIn()): ?>
                        <!-- Notifikasi Bell -->
                        <li class="nav-item dropdown">
                            <a class="nav-link position-relative" href="#" id="notificationDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-bell"></i>
                                <?php
                                $unread_count = 0;
                                if (isAdmin()) {
                                    $unread_count = $pdo->query("SELECT COUNT(*) FROM notifications WHERE is_read = 0")->fetchColumn();
                                } else {
                                    $unread_count = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0")->execute([$_SESSION['user_id']])->fetchColumn();
                                }
                                if ($unread_count > 0): ?>
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                        <?php echo $unread_count; ?>
                                    </span>
                                <?php endif; ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationDropdown">
                                <li><h6 class="dropdown-header">Notifikasi</h6></li>
                                <?php
                                $notifications = getUnreadNotifications($pdo, isAdmin() ? null : $_SESSION['user_id']);
                                if (count($notifications) > 0): 
                                    foreach ($notifications as $notif): ?>
                                        <li>
                                            <a class="dropdown-item" href="<?php echo $notif['link'] ?: '#'; ?>">
                                                <div class="d-flex w-100 justify-content-between">
                                                    <small class="text-<?php echo $notif['type']; ?>"><?php echo $notif['message']; ?></small>
                                                    <small><?php echo time_elapsed_string($notif['created_at']); ?></small>
                                                </div>
                                            </a>
                                        </li>
                                    <?php endforeach; 
                                else: ?>
                                    <li><a class="dropdown-item text-muted" href="#">Tidak ada notifikasi baru</a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-center" href="clear_notifications.php">Tandai sudah dibaca</a></li>
                            </ul>
                        </li>

                        <?php if (isAdmin()): ?>
                            <li class="nav-item"><a class="nav-link" href="../admin/dashboard.php">Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="../admin/buku.php">Kelola Buku</a></li>
                            <li class="nav-item"><a class="nav-link" href="../admin/user.php">Data User</a></li>
                            <li class="nav-item"><a class="nav-link" href="../admin/peminjaman.php">Peminjaman</a></li>
                            <li class="nav-item"><a class="nav-link" href="../admin/laporan.php">Laporan</a></li>
                        <?php else: ?>
                            <li class="nav-item"><a class="nav-link" href="../user/dashboard.php">Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="../user/buku.php">Katalog Buku</a></li>
                            <li class="nav-item"><a class="nav-link" href="../user/denda.php">Denda</a></li>
                        <?php endif; ?>
                        
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user"></i> <?php echo $_SESSION['nama']; ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="<?php echo isAdmin() ? '../admin/profile.php' : '../user/profile.php'; ?>">
                                    <i class="fas fa-user-edit"></i> Edit Profile
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="../logout.php">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="../login.php">Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="../register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container mt-4">