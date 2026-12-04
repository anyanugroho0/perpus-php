<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

$title = 'Tambah Buku';
$errors = [];

$buku = [
    'id_buku' => '',
    'judul' => '',
    'pengarang' => '',
    'penerbit' => '',
    'tahun_terbit' => '',
    'stok' => '0',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $buku = ambil_input_buku($_POST);
    $errors = validasi_buku($buku);

    if (!$errors) {
        try {
            $sql = "INSERT INTO buku
                    (id_buku, judul, pengarang, penerbit, tahun_terbit, stok)
                    VALUES
                    (:id, :judul, :pengarang, :penerbit, :tahun, :stok)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute(param_buku($buku));

            set_flash('success', 'Buku berhasil ditambahkan.');
            redirect('index.php');
        } catch (PDOException $e) {
            $errors[] = 'Gagal menyimpan data. Pastikan ID buku belum digunakan.';
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<h3 class="mb-3">Tambah Buku</h3>

<?php tampil_errors($errors); ?>

<form method="post" class="card shadow-sm">
    <div class="card-body">
        <div class="mb-3">
            <label class="form-label">ID Buku</label>
            <input type="text" name="id_buku" class="form-control"
                   value="<?= e($buku['id_buku']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text" name="judul" class="form-control"
                   value="<?= e($buku['judul']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Pengarang</label>
            <input type="text" name="pengarang" class="form-control"
                   value="<?= e($buku['pengarang']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Penerbit</label>
            <input type="text" name="penerbit" class="form-control"
                   value="<?= e($buku['penerbit']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Tahun Terbit</label>
            <input type="number" name="tahun_terbit" class="form-control"
                   value="<?= e($buku['tahun_terbit']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Stok</label>
            <input type="number" name="stok" class="form-control"
                   value="<?= e($buku['stok']) ?>" min="0" required>
        </div>
    </div>

    <div class="card-footer">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>