<?php
include '../includes/config.php';
include '../includes/auth.php';
redirectIfNotLoggedIn();
redirectIfNotAdmin();

if (!isset($_GET['id'])) {
    header('Location: buku.php');
    exit();
}

$id = $_GET['id'];
$buku = $pdo->prepare("SELECT * FROM buku WHERE id = ?")->execute([$id])->fetch();

if (!$buku) {
    header('Location: buku.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $penerbit = $_POST['penerbit'];
    $tahun_terbit = $_POST['tahun_terbit'];
    $kategori = $_POST['kategori'];
    $deskripsi = $_POST['deskripsi'];
    $stok = $_POST['stok'];
    
    // Handle file uploads
    $cover = $buku['cover'];
    $file_pdf = $buku['file_pdf'];
    
    if ($_FILES['cover']['name']) {
        // Hapus cover lama jika ada
        if ($cover && file_exists("../assets/uploads/books/" . $cover)) {
            unlink("../assets/uploads/books/" . $cover);
        }
        $cover = time() . '_' . $_FILES['cover']['name'];
        move_uploaded_file($_FILES['cover']['tmp_name'], "../assets/uploads/books/" . $cover);
    }
    
    if ($_FILES['file_pdf']['name']) {
        // Hapus file PDF lama jika ada
        if ($file_pdf && file_exists("../assets/uploads/books/" . $file_pdf)) {
            unlink("../assets/uploads/books/" . $file_pdf);
        }
        $file_pdf = time() . '_' . $_FILES['file_pdf']['name'];
        move_uploaded_file($_FILES['file_pdf']['tmp_name'], "../assets/uploads/books/" . $file_pdf);
    }
    
    $stmt = $pdo->prepare("UPDATE buku SET judul = ?, penulis = ?, penerbit = ?, tahun_terbit = ?, kategori = ?, deskripsi = ?, cover = ?, file_pdf = ?, stok = ? WHERE id = ?");
    $stmt->execute([$judul, $penulis, $penerbit, $tahun_terbit, $kategori, $deskripsi, $cover, $file_pdf, $stok, $id]);
    
    header('Location: buku.php?success=Buku berhasil diupdate');
    exit();
}
?>

<?php include '../includes/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Edit Buku</h1>
    <a href="buku.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Judul Buku</label>
                        <input type="text" class="form-control" name="judul" value="<?php echo htmlspecialchars($buku['judul']); ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Penulis</label>
                        <input type="text" class="form-control" name="penulis" value="<?php echo htmlspecialchars($buku['penulis']); ?>" required>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Penerbit</label>
                        <input type="text" class="form-control" name="penerbit" value="<?php echo htmlspecialchars($buku['penerbit']); ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Tahun Terbit</label>
                        <input type="number" class="form-control" name="tahun_terbit" value="<?php echo $buku['tahun_terbit']; ?>">
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <input type="text" class="form-control" name="kategori" value="<?php echo htmlspecialchars($buku['kategori']); ?>">
            </div>
            
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea class="form-control" name="deskripsi" rows="3"><?php echo htmlspecialchars($buku['deskripsi']); ?></textarea>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Cover Buku</label>
                        <input type="file" class="form-control" name="cover" accept="image/*">
                        <?php if ($buku['cover']): ?>
                            <small class="text-muted">Cover saat ini: <?php echo $buku['cover']; ?></small>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">File PDF</label>
                        <input type="file" class="form-control" name="file_pdf" accept=".pdf">
                        <?php if ($buku['file_pdf']): ?>
                            <small class="text-muted">File saat ini: <?php echo $buku['file_pdf']; ?></small>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" class="form-control" name="stok" value="<?php echo $buku['stok']; ?>" min="0" required>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Update Buku</button>
                <a href="buku.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>