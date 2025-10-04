<?php
include '../includes/config.php';
include '../includes/auth.php';
redirectIfNotLoggedIn();
redirectIfNotAdmin();

// Tambah buku
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah'])) {
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $penerbit = $_POST['penerbit'];
    $tahun_terbit = $_POST['tahun_terbit'];
    $kategori = $_POST['kategori'];
    $deskripsi = $_POST['deskripsi'];
    $stok = $_POST['stok'];
    
    // Upload cover
    $cover = '';
    if ($_FILES['cover']['name']) {
        $cover = time() . '_' . $_FILES['cover']['name'];
        move_uploaded_file($_FILES['cover']['tmp_name'], '../assets/uploads/books/' . $cover);
    }
    
    // Upload PDF
    $file_pdf = '';
    if ($_FILES['file_pdf']['name']) {
        $file_pdf = time() . '_' . $_FILES['file_pdf']['name'];
        move_uploaded_file($_FILES['file_pdf']['tmp_name'], '../assets/uploads/books/' . $file_pdf);
    }
    
    $stmt = $pdo->prepare("INSERT INTO buku (judul, penulis, penerbit, tahun_terbit, kategori, deskripsi, cover, file_pdf, stok) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$judul, $penulis, $penerbit, $tahun_terbit, $kategori, $deskripsi, $cover, $file_pdf, $stok]);
    
    header('Location: buku.php?success=Buku berhasil ditambahkan');
    exit();
}

// Hapus buku
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $pdo->prepare("DELETE FROM buku WHERE id = ?")->execute([$id]);
    header('Location: buku.php?success=Buku berhasil dihapus');
    exit();
}

$buku = $pdo->query("SELECT * FROM buku ORDER BY id DESC")->fetchAll();
?>

<?php include '../includes/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Kelola Buku</h1>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahBukuModal">
        <i class="fas fa-plus"></i> Tambah Buku
    </button>
</div>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success"><?php echo $_GET['success']; ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Cover</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($buku as $b): ?>
                    <tr>
                        <td>
                            <?php if ($b['cover']): ?>
                                <img src="../assets/uploads/books/<?php echo $b['cover']; ?>" alt="Cover" style="width: 50px; height: 70px; object-fit: cover;">
                            <?php else: ?>
                                <div class="bg-light d-flex align-items-center justify-content-center" style="width: 50px; height: 70px;">
                                    <i class="fas fa-book text-muted"></i>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td><?php echo $b['judul']; ?></td>
                        <td><?php echo $b['penulis']; ?></td>
                        <td><?php echo $b['kategori']; ?></td>
                        <td><?php echo $b['stok']; ?></td>
                        <td>
                            <a href="edit_buku.php?id=<?php echo $b['id']; ?>" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="buku.php?hapus=<?php echo $b['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus buku?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Buku -->
<div class="modal fade" id="tambahBukuModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Buku Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Judul Buku</label>
                                <input type="text" class="form-control" name="judul" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Penulis</label>
                                <input type="text" class="form-control" name="penulis" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Penerbit</label>
                                <input type="text" class="form-control" name="penerbit">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tahun Terbit</label>
                                <input type="number" class="form-control" name="tahun_terbit">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <input type="text" class="form-control" name="kategori">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="deskripsi" rows="3"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Cover Buku</label>
                                <input type="file" class="form-control" name="cover" accept="image/*">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">File PDF</label>
                                <input type="file" class="form-control" name="file_pdf" accept=".pdf">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" class="form-control" name="stok" value="1" min="1" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="tambah" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>