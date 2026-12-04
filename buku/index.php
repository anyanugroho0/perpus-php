<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

$title = 'Data Buku';
require_once __DIR__ . '/../includes/header.php';

$stmt = $pdo->query("SELECT * FROM buku ORDER BY id_buku ASC");
$buku = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Buku</h3>
    <a href="tambah.php" class="btn btn-primary">+ Tambah Buku</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID Buku</th>
                        <th>Judul</th>
                        <th>Pengarang</th>
                        <th>Penerbit</th>
                        <th>Tahun Terbit</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($buku as $b): ?>
                        <tr>
                            <td><?= e($b['id_buku']) ?></td>
                            <td><?= e($b['judul']) ?></td>
                            <td><?= e($b['pengarang']) ?></td>
                            <td><?= e($b['penerbit']) ?></td>
                            <td><?= e($b['tahun_terbit']) ?></td>
                            <td><?= e($b['stok']) ?></td>
                            <td>
                                <a href="edit.php?id=<?= e($b['id_buku']) ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="hapus.php?id=<?= e($b['id_buku']) ?>" class="btn btn-sm btn-danger">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (!$buku): ?>
                        <tr>
                            <td colspan="7" class="text-center">Belum ada data buku.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>