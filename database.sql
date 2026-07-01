-- ============================================
-- Database: data_pengadaan_atk
-- Import file ini ke phpMyAdmin
-- ============================================

CREATE DATABASE IF NOT EXISTS data_pengadaan_atk;
USE data_pengadaan_atk;

-- ============================================
-- Tabel Users (untuk Login)
-- ============================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Insert default admin user (password: admin123)
INSERT INTO users (username, password, nama_lengkap) VALUES
('admin', '$2y$10$MLCxY2pFyOEzfigUdpEeDeCEPHHQQhwql3qr3RF9.7mdy36S9jNK.', 'Administrator');

-- ============================================
-- Tabel Pengadaan ATK
-- ============================================
CREATE TABLE IF NOT EXISTS pengadaan_atk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_pengadaan VARCHAR(20) NOT NULL UNIQUE,
    nama_barang VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    satuan VARCHAR(20) NOT NULL,
    jumlah INT NOT NULL,
    harga DECIMAL(15,2) NOT NULL,
    tanggal_pengadaan DATE NOT NULL,
    metode_pembayaran VARCHAR(50) NOT NULL,
    keterangan TEXT,
    gambar VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- Data Contoh (Sample Data)
-- ============================================
INSERT INTO pengadaan_atk (kode_pengadaan, nama_barang, kategori, satuan, jumlah, harga, tanggal_pengadaan, metode_pembayaran, keterangan) VALUES
('ATK-20260001', 'Pensil 2B', 'Tulis', 'Pack', 20, 150000.00, '2026-01-15', 'Tunai', 'Pembelian pensil untuk kebutuhan kantor'),
('ATK-20260002', 'Kertas HVS A4', 'Cetak', 'Rim', 10, 320000.00, '2026-02-20', 'Transfer', 'Kertas untuk pencetakan dokumen'),
('ATK-20260003', 'Map Folder', 'Kantor', 'Dus', 5, 180000.00, '2026-03-10', 'Tunai', 'Map folder warna biru'),
('ATK-20260004', 'Spidol Permanent', 'Tulis', 'Box', 3, 240000.00, '2026-04-05', 'Transfer', 'Spidol untuk papan tulis'),
('ATK-20260005', 'Tinta Printer', 'Cetak', 'Pcs', 8, 450000.00, '2026-05-12', 'Tunai', 'Tinta printer warna hitam');
