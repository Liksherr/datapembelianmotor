<?php
// ============================================
// Konfigurasi Database
// ============================================
$host = 'localhost';
$dbname = 'data_pembelian_motor';
$username = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('<div style="text-align:center;margin-top:100px;font-family:sans-serif;">
        <h2>⚠️ Koneksi Database Gagal</h2>
        <p>Pastikan MySQL sudah berjalan dan database <b>data_pembelian_motor</b> sudah di-import.</p>
        <p style="color:#dc3545;">' . $e->getMessage() . '</p>
    </div>');
}
