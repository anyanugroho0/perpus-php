<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

$id = $_GET['id'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM buku WHERE id_buku = :id");
$stmt->execute([':id' => $id]);
$buku = $stmt->fetch();

if (!$buku) {
    set_flash('danger', 'Data buku tidak ditemukan.');
    redirect('index.php');
}

$title = 'Edit Buku';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $buku = ambil_input_buku($_POST);
    $errors = validasi_buku($buku);

    if ($buku['id_buku'] !== $id) {
        $errors[] = 'ID buku tidak boleh diubah.';
    }

    if (!$errors) {
        try {
            $sql = "UPDATE buku SET
                    judul = :judul,
                    pengarang = :pengarang,
                    penerbit = :penerbit,
                    tahun_terbit = :tahun,
                    stok = :stok
                    WHERE id_buku = :id";

            $stmt = $pdo->prepare($sql);
            $stmt->execute(param_buku($buku));

            set_flash('success', 'Buku berhasil diperbarui.');
            redirect('index.php');
        } catch (PDOException $e) {
            $errors[] = 'Gagal memperbarui data buku.';
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<h3 class="mb-3">Edit Buku</h3>

<?php tampil_errors($errors); ?>

<form method="post" class="card shadow-sm">
    <div class="card-body">
        <div class="mb-3">
            <label class="form-label">ID Buku</label>
            <input type="text" name="id_buku" class="form-control"
                   value="<?= e($buku['id_buku']) ?>" readonly>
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
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>