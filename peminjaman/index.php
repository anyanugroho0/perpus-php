<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

$title = 'Data Peminjaman';
require_once __DIR__ . '/../includes/header.php';

$sql = "SELECT p.*, a.nama, b.judul
        FROM peminjaman p
        JOIN anggota a ON p.id_anggota = a.id_anggota
        JOIN buku b ON p.id_buku = b.id_buku
        ORDER BY p.id_pinjam DESC";

$stmt = $pdo->query($sql);
$peminjaman = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Peminjaman</h3>
    <a href="tambah.php" class="btn btn-primary">+ Tambah Peminjaman</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID Pinjam</th>
                        <th>Nama Anggota</th>
                        <th>Judul Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($peminjaman as $p): ?>
                        <tr>
                            <td><?= e($p['id_pinjam']) ?></td>
                            <td><?= e($p['nama']) ?></td>
                            <td><?= e($p['judul']) ?></td>
                            <td><?= e($p['tgl_pinjam']) ?></td>
                            <td><?= e($p['tgl_kembali']) ?></td>
                            <td><?= e($p['status']) ?></td>
                            <td>
                                <?php if ($p['status'] !== 'Kembali'): ?>
                                    <a href="kembalikan.php?id=<?= e($p['id_pinjam']) ?>"
                                       class="btn btn-sm btn-success">Kembalikan</a>
                                <?php endif; ?>
                                <a href="hapus.php?id=<?= e($p['id_pinjam']) ?>"
                                   class="btn btn-sm btn-danger">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (!$peminjaman): ?>
                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada data peminjaman.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>