<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

$id = $_GET['id'] ?? '';

if ($id === '') {
    set_flash('danger', 'ID peminjaman tidak ditemukan.');
    redirect('index.php');
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        "SELECT id_buku, status FROM peminjaman
         WHERE id_pinjam = :id FOR UPDATE"
    );
    $stmt->execute([':id' => $id]);
    $pinjam = $stmt->fetch();

    if (!$pinjam) {
        throw new Exception('Data peminjaman tidak ditemukan.');
    }

    if ($pinjam['status'] !== 'Dikembalikan') {
        $stmt = $pdo->prepare(
            "UPDATE peminjaman
             SET status = 'kembali'
             WHERE id_pinjam = :id"
        );
        $stmt->execute([':id' => $id]);

        $stmt = $pdo->prepare(
            "UPDATE buku SET stok = stok + 1
             WHERE id_buku = :id_buku"
        );
        $stmt->execute([':id_buku' => $pinjam['id_buku']]);
    }

    $pdo->commit();

    set_flash('success', 'Buku berhasil dikembalikan.');
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    set_flash('danger', 'Gagal mengembalikan buku: ' . $e->getMessage());
}

redirect('index.php');