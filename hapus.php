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

$stmt = $conn->prepare("SELECT gambar FROM pengadaan_atk WHERE id = ?");
$stmt->execute([$id]);
$atk = $stmt->fetch();

if (!$atk) {
    setFlash('danger', 'Data tidak ditemukan!');
    header('Location: data.php');
    exit;
}

if ($atk['gambar'] && file_exists('uploads/' . $atk['gambar'])) {
    unlink('uploads/' . $atk['gambar']);
}

$stmt = $conn->prepare("DELETE FROM pengadaan_atk WHERE id = ?");
$stmt->execute([$id]);

setFlash('success', 'Data pengadaan ATK berhasil dihapus!');
header('Location: data.php');
exit;
