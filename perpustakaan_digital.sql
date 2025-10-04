
CREATE DATABASE digital;
USE digital;

-- Table users
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    role ENUM('admin','user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table buku
CREATE TABLE buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    penerbit VARCHAR(100),
    tahun_terbit YEAR,
    isbn VARCHAR(20),
    kategori VARCHAR(50),
    deskripsi TEXT,
    file_pdf VARCHAR(255),
    cover VARCHAR(255),
    stok INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table peminjaman
CREATE TABLE peminjaman (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    buku_id INT,
    tanggal_pinjam DATE,
    tanggal_kembali DATE,
    tanggal_dikembalikan DATE,
    status ENUM('dipinjam','dikembalikan','terlambat') DEFAULT 'dipinjam',
    denda DECIMAL(10,2) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (buku_id) REFERENCES buku(id) ON DELETE CASCADE
);

-- Table notifications
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    message TEXT NOT NULL,
    type ENUM('info','success','warning','danger') DEFAULT 'info',
    link VARCHAR(255),
    is_read TINYINT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert default data
INSERT INTO users (username, password, nama, email, role) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@perpustakaan.com', 'admin'),
('user1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'User Satu', 'user1@email.com', 'user');

-- Insert sample books
INSERT INTO buku (judul, penulis, penerbit, tahun_terbit, kategori, deskripsi, stok) VALUES
('Pemrograman Web Modern', 'Budi Santoso', 'Informatika', 2023, 'Teknologi', 'Buku panduan lengkap pemrograman web modern dengan PHP, JavaScript, dan MySQL', 5),
('Data Science untuk Pemula', 'Sari Indah', 'Gramedia', 2022, 'Sains', 'Pengenalan data science dengan Python dan machine learning untuk pemula', 3),
('Kriptografi dan Keamanan Data', 'Rudi Hermawan', 'Andi Offset', 2021, 'Keamanan', 'Konsep kriptografi modern dan implementasinya dalam keamanan data', 2),
('Artificial Intelligence', 'Dewi Kartika', 'Erlangga', 2023, 'AI', 'Dasar-dasar artificial intelligence dan machine learning', 4),
('Blockchain Revolution', 'Ahmad Fauzi', 'Media Kita', 2022, 'Blockchain', 'Revolusi blockchain dan cryptocurrency dalam ekonomi digital', 3);

-- Create indexes for better performance
CREATE INDEX idx_peminjaman_user ON peminjaman(user_id);
CREATE INDEX idx_peminjaman_buku ON peminjaman(buku_id);
CREATE INDEX idx_peminjaman_status ON peminjaman(status);
CREATE INDEX idx_buku_kategori ON buku(kategori);
CREATE INDEX idx_notifications_user ON notifications(user_id);
CREATE INDEX idx_notifications_read ON notifications(is_read);