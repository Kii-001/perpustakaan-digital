<?php
include 'includes/config.php';
include 'includes/auth.php';
redirectIfNotLoggedIn();

if (!isset($_GET['id'])) {
    header('Location: user/buku.php');
    exit();
}

$id = $_GET['id'];
$buku = $pdo->prepare("SELECT * FROM buku WHERE id = ?")->execute([$id])->fetch();

if (!$buku || !$buku['file_pdf']) {
    header('Location: user/buku.php');
    exit();
}
?>

<?php include 'includes/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Membaca: <?php echo $buku['judul']; ?></h1>
    <a href="user/buku.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <embed src="assets/uploads/books/<?php echo $buku['file_pdf']; ?>" type="application/pdf" width="100%" height="600px">
    </div>
</div>

<?php include 'includes/footer.php'; ?>