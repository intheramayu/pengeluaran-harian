CREATE DATABASE IF NOT EXISTS pengeluaran_harian
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE pengeluaran_harian;

CREATE TABLE IF NOT EXISTS pengeluaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE NOT NULL,
    keterangan VARCHAR(255) NOT NULL,
    kategori VARCHAR(100) NOT NULL,
    nominal DECIMAL(12,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_pengeluaran_tanggal (tanggal)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
