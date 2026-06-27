<?php
require_once 'config/database.php';
require_once 'config/functions.php';
cekLogin();

$id = $_GET['id'] ?? null;

if (!$id) {
    setFlash('danger', 'ID data tidak ditemukan!');
    header('Location: data.php');
    exit;
}

// Ambil data untuk menghapus gambar
$stmt = $conn->prepare("SELECT gambar FROM pembelian_motor WHERE id = ?");
$stmt->execute([$id]);
$motor = $stmt->fetch();

if (!$motor) {
    setFlash('danger', 'Data tidak ditemukan!');
    header('Location: data.php');
    exit;
}

// Hapus gambar dari folder uploads
if ($motor['gambar'] && file_exists('uploads/' . $motor['gambar'])) {
    unlink('uploads/' . $motor['gambar']);
}

// Hapus dari database
$stmt = $conn->prepare("DELETE FROM pembelian_motor WHERE id = ?");
$stmt->execute([$id]);

setFlash('success', 'Data pembelian motor berhasil dihapus!');
header('Location: data.php');
exit;
