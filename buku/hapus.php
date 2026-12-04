<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

$id = $_GET['id'] ?? '';

if ($id === '') {
    set_flash('danger', 'ID buku tidak ditemukan.');
    redirect('index.php');
}

$stmt = $pdo->prepare("DELETE FROM buku WHERE id_buku = :id");
$stmt->execute([':id' => $id]);

if ($stmt->rowCount() > 0) {
    set_flash('success', 'Buku berhasil dihapus.');
} else {
    set_flash('danger', 'Data buku tidak ditemukan.');
}

redirect('index.php');