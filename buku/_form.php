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