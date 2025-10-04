<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

include '../includes/config.php';

// Simple API Key authentication
$api_key = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
$valid_api_key = 'perpustakaan_digital_2024';

if ($api_key !== $valid_api_key) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        getBooks();
        break;
    case 'POST':
        // Untuk fitur pinjam dari mobile
        pinjamBuku();
        break;
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
}

function getBooks() {
    global $pdo;
    
    $page = $_GET['page'] ?? 1;
    $limit = $_GET['limit'] ?? 10;
    $search = $_GET['search'] ?? '';
    $kategori = $_GET['kategori'] ?? '';
    
    $offset = ($page - 1) * $limit;
    
    // Build query
    $where_conditions = ["b.stok > 0"];
    $params = [];
    
    if (!empty($search)) {
        $where_conditions[] = "(b.judul LIKE ? OR b.penulis LIKE ?)";
        $search_like = "%$search%";
        $params = array_merge($params, [$search_like, $search_like]);
    }
    
    if (!empty($kategori)) {
        $where_conditions[] = "b.kategori = ?";
        $params[] = $kategori;
    }
    
    $where_sql = implode(' AND ', $where_conditions);
    
    // Get total count
    $count_sql = "SELECT COUNT(*) FROM buku b WHERE $where_sql";
    $stmt = $pdo->prepare($count_sql);
    $stmt->execute($params);
    $total = $stmt->fetchColumn();
    
    // Get books
    $sql = "
        SELECT b.*, COUNT(p.id) as total_pinjam 
        FROM buku b 
        LEFT JOIN peminjaman p ON b.id = p.buku_id 
        WHERE $where_sql 
        GROUP BY b.id 
        ORDER BY b.created_at DESC 
        LIMIT ? OFFSET ?
    ";
    
    $params[] = $limit;
    $params[] = $offset;
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $books = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Process images and files URLs
    foreach ($books as &$book) {
        if ($book['cover']) {
            $book['cover_url'] = "https://yourdomain.com/assets/uploads/books/" . $book['cover'];
        }
        if ($book['file_pdf']) {
            $book['pdf_url'] = "https://yourdomain.com/assets/uploads/books/" . $book['file_pdf'];
        }
    }
    
    echo json_encode([
        'success' => true,
        'data' => $books,
        'pagination' => [
            'page' => (int)$page,
            'limit' => (int)$limit,
            'total' => (int)$total,
            'pages' => ceil($total / $limit)
        ]
    ]);
}

function pinjamBuku() {
    global $pdo;
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    $user_id = $input['user_id'] ?? null;
    $buku_id = $input['buku_id'] ?? null;
    
    if (!$user_id || !$buku_id) {
        http_response_code(400);
        echo json_encode(['error' => 'User ID dan Book ID diperlukan']);
        return;
    }
    
    // Check if book exists and available
    $book = $pdo->prepare("SELECT * FROM buku WHERE id = ? AND stok > 0")->execute([$buku_id])->fetch();
    if (!$book) {
        http_response_code(404);
        echo json_encode(['error' => 'Buku tidak tersedia']);
        return;
    }
    
    // Check if user already borrowed this book
    $existing = $pdo->prepare("SELECT id FROM peminjaman WHERE user_id = ? AND buku_id = ? AND status = 'dipinjam'")->execute([$user_id, $buku_id])->fetch();
    if ($existing) {
        http_response_code(400);
        echo json_encode(['error' => 'Anda sudah meminjam buku ini']);
        return;
    }
    
    // Process borrowing
    $tanggal_pinjam = date('Y-m-d');
    $tanggal_kembali = date('Y-m-d', strtotime('+7 days'));
    
    try {
        $pdo->beginTransaction();
        
        $stmt = $pdo->prepare("INSERT INTO peminjaman (user_id, buku_id, tanggal_pinjam, tanggal_kembali, status) VALUES (?, ?, ?, ?, 'dipinjam')");
        $stmt->execute([$user_id, $buku_id, $tanggal_pinjam, $tanggal_kembali]);
        
        $pdo->prepare("UPDATE buku SET stok = stok - 1 WHERE id = ?")->execute([$buku_id]);
        
        $pdo->commit();
        
        echo json_encode([
            'success' => true,
            'message' => 'Buku berhasil dipinjam',
            'tanggal_kembali' => $tanggal_kembali
        ]);
        
    } catch (Exception $e) {
        $pdo->rollBack();
        http_response_code(500);
        echo json_encode(['error' => 'Gagal meminjam buku: ' . $e->getMessage()]);
    }
}
?>