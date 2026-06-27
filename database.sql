-- ============================================
-- Database: data_pembelian_motor
-- Import file ini ke phpMyAdmin
-- ============================================

CREATE DATABASE IF NOT EXISTS data_pembelian_motor;
USE data_pembelian_motor;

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
-- Tabel Pembelian Motor
-- ============================================
CREATE TABLE IF NOT EXISTS pembelian_motor (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_pembelian VARCHAR(20) NOT NULL UNIQUE,
    nama_motor VARCHAR(100) NOT NULL,
    merk VARCHAR(50) NOT NULL,
    tipe VARCHAR(50) NOT NULL,
    warna VARCHAR(30) NOT NULL,
    tahun_pembuatan YEAR NOT NULL,
    harga DECIMAL(15,2) NOT NULL,
    tanggal_pembelian DATE NOT NULL,
    metode_pembayaran VARCHAR(50) NOT NULL,
    keterangan TEXT,
    gambar VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- Data Contoh (Sample Data)
-- ============================================
INSERT INTO pembelian_motor (kode_pembelian, nama_motor, merk, tipe, warna, tahun_pembuatan, harga, tanggal_pembelian, metode_pembayaran, keterangan) VALUES
('PM-20260001', 'Beat Street CBS', 'Honda', 'Matic', 'Hitam', 2026, 18500000.00, '2026-01-15', 'Cash', 'Pembelian unit baru dengan bonus helm'),
('PM-20260002', 'NMAX 155 ABS', 'Yamaha', 'Matic', 'Biru', 2026, 34500000.00, '2026-02-20', 'Kredit', 'Cicilan 36 bulan, DP 30%'),
('PM-20260003', 'Satria F150 FI', 'Suzuki', 'Sport', 'Merah', 2025, 26800000.00, '2026-03-10', 'Cash', 'Unit ready stock dealer'),
('PM-20260004', 'Ninja ZX-25R', 'Kawasaki', 'Sport', 'Hijau', 2026, 96900000.00, '2026-04-05', 'Kredit', 'Cicilan 48 bulan dengan asuransi'),
('PM-20260005', 'Supra X 125 FI', 'Honda', 'Bebek', 'Merah-Hitam', 2025, 19200000.00, '2026-05-12', 'Cash', 'Bonus jaket dan service gratis 4x');
