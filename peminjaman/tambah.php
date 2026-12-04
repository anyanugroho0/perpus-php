<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

$title = 'Tambah Peminjaman';
$errors = [];

$anggota = $pdo->query("SELECT * FROM anggota ORDER BY nama ASC")->fetchAll();
$buku = $pdo->query("SELECT * FROM buku WHERE stok > 0 ORDER BY judul ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_anggota = $_POST['id_anggota'] ?? '';
    $id_buku = $_POST['id_buku'] ?? '';
    $tgl_pinjam = $_POST['tgl_pinjam'] ?? '';
    $tgl_kembali = $_POST['tgl_kembali'] ?? '';

    if ($id_anggota === '' || $id_buku === '') {
        $errors[] = 'Anggota dan buku wajib dipilih.';
    }

    if ($tgl_pinjam === '' || $tgl_kembali === '') {
        $errors[] = 'Tanggal pinjam dan tanggal kembali wajib diisi.';
    }

    if (!$errors) {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare(
                "SELECT stok FROM buku WHERE id_buku = :id FOR UPDATE"
            );
            $stmt->execute([':id' => $id_buku]);
            $data_buku = $stmt->fetch();

            if (!$data_buku || $data_buku['stok'] < 1) {
                throw new Exception('Stok buku tidak tersedia.');
            }

            $sql = "INSERT INTO peminjaman
                    (id_anggota, id_buku, tgl_pinjam, tgl_kembali, status)
                    VALUES (:anggota, :buku, :pinjam, :kembali, 'dipinjam')";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':anggota' => $id_anggota,
                ':buku' => $id_buku,
                ':pinjam' => $tgl_pinjam,
                ':kembali' => $tgl_kembali,
            ]);

            $stmt = $pdo->prepare(
                "UPDATE buku SET stok = stok - 1 WHERE id_buku = :id"
            );
            $stmt->execute([':id' => $id_buku]);

            $pdo->commit();

            set_flash('success', 'Peminjaman berhasil ditambahkan.');
            redirect('index.php');
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $errors[] = 'Gagal menyimpan peminjaman: ' . $e->getMessage();
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<h3 class="mb-3">Tambah Peminjaman</h3>

<?php tampil_errors($errors); ?>

<form method="post" class="card shadow-sm">
    <div class="card-body">
        <div class="mb-3">
            <label class="form-label">Anggota</label>
            <select name="id_anggota" class="form-select" required>
                <option value="">-- Pilih Anggota --</option>
                <?php foreach ($anggota as $a): ?>
                    <option value="<?= e($a['id_anggota']) ?>">
                        <?= e($a['nama']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Buku</label>
            <select name="id_buku" class="form-select" required>
                <option value="">-- Pilih Buku --</option>
                <?php foreach ($buku as $b): ?>
                    <option value="<?= e($b['id_buku']) ?>">
                        <?= e($b['judul']) ?> (Stok: <?= e($b['stok']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Pinjam</label>
            <input type="date" name="tgl_pinjam"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Kembali</label>
            <input type="date" name="tgl_kembali"
                   class="form-control" required>
        </div>
    </div>

    <div class="card-footer">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>