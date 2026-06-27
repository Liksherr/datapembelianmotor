<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek apakah user sudah login
function cekLogin() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: index.php');
        exit;
    }
}

// Generate kode pembelian otomatis
function generateKode($conn) {
    $tahun = date('Y');
    $stmt = $conn->query("SELECT MAX(kode_pembelian) as max_kode FROM pembelian_motor WHERE kode_pembelian LIKE 'PM-$tahun%'");
    $row = $stmt->fetch();
    
    if ($row['max_kode']) {
        $lastNum = (int) substr($row['max_kode'], -4);
        $newNum = $lastNum + 1;
    } else {
        $newNum = 1;
    }
    
    return 'PM-' . $tahun . str_pad($newNum, 4, '0', STR_PAD_LEFT);
}

// Format Rupiah
function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// Format tanggal Indonesia
function formatTanggal($tanggal) {
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $t = strtotime($tanggal);
    return date('d', $t) . ' ' . $bulan[(int)date('m', $t)] . ' ' . date('Y', $t);
}

// Flash message
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}
