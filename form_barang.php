<?php
// Form bersama untuk tambah.php dan edit.php. Variabel: $data, $mode ('tambah' atau 'edit')
$daftar_kategori = ambil_semua('SELECT id, nama_kategori FROM kategori ORDER BY nama_kategori');
?>
<form method="post" enctype="multipart/form-data" class="kartu form-grid">
    <?= input_csrf() ?>

    <label>Kode barang
        <input type="text" name="kode_barang" maxlength="20" required value="<?= e($data['kode_barang']) ?>">
    </label>

    <label>Nama barang
        <input type="text" name="nama_barang" maxlength="100" required value="<?= e($data['nama_barang']) ?>">
    </label>

    <label>Kategori
        <select name="kategori_id" required>
            <option value="">-- Pilih kategori --</option>
            <?php foreach ($daftar_kategori as $kategori): ?>
                <option value="<?= (int) $kategori['id'] ?>" <?= (int) $data['kategori_id'] === (int) $kategori['id'] ? 'selected' : '' ?>>
                    <?= e($kategori['nama_kategori']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>Satuan
        <input type="text" name="satuan" maxlength="20" required placeholder="unit, pcs, rim" value="<?= e($data['satuan']) ?>">
    </label>

    <?php if ($mode === 'tambah'): ?>
        <label>Stok awal
            <input type="number" name="stok_awal" min="0" max="1000000" required value="<?= e((string) $data['stok_awal']) ?>">
        </label>
    <?php endif; ?>

    <label>Stok minimum (batas "Menipis")
        <input type="number" name="stok_minimum" min="0" max="1000000" required value="<?= e((string) $data['stok_minimum']) ?>">
    </label>

    <label class="penuh">Foto barang (JPG, PNG, WEBP, maksimal 2 MB)
        <input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp">
    </label>

    <?php if (!empty($data['foto'])): ?>
        <p class="penuh">Foto saat ini:<br>
            <img class="pratinjau" src="../assets/uploads/<?= e($data['foto']) ?>" alt="Foto <?= e($data['nama_barang']) ?>">
        </p>
    <?php endif; ?>

    <div class="penuh aksi">
        <button type="submit" class="tombol">Simpan</button>
        <a class="tombol tombol-garis" href="dashboard.php">Batal</a>
    </div>
</form>
