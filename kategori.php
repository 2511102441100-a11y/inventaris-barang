<?php
require_once __DIR__ . '/../includes/fungsi.php';
wajib_login();

$galat = [];
$form  = ['id' => 0, 'nama_kategori' => '', 'deskripsi' => ''];

// Mode edit: isi form dengan data kategori yang dipilih
if (isset($_GET['edit'])) {
    $form = ambil_satu('SELECT * FROM kategori WHERE id = ?', 'i', [(int) input_teks($_GET, 'edit')]) ?? $form;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $id = (int) input_teks($_POST, 'id');

    if (input_teks($_POST, 'aksi') === 'hapus') {
        // DELETE
        try {
            jalankan('DELETE FROM kategori WHERE id = ?', 'i', [$id]);
            set_pesan('sukses', 'Kategori berhasil dihapus.');
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() !== 1451) { // 1451 = masih dipakai tabel lain
                throw $e;
            }
            set_pesan('gagal', 'Kategori masih dipakai barang, jadi tidak bisa dihapus.');
        }
        alihkan('kategori.php');
    }

    $form = ['id' => $id, 'nama_kategori' => input_teks($_POST, 'nama_kategori'), 'deskripsi' => input_teks($_POST, 'deskripsi')];

    if ($form['nama_kategori'] === '' || mb_strlen($form['nama_kategori']) > 50) {
        $galat[] = 'Nama kategori wajib diisi (maksimal 50 karakter).';
    }
    if (mb_strlen($form['deskripsi']) > 255) {
        $galat[] = 'Deskripsi maksimal 255 karakter.';
    }

    if (!$galat) {
        try {
            if ($id > 0) {
                // UPDATE
                jalankan('UPDATE kategori SET nama_kategori = ?, deskripsi = ? WHERE id = ?', 'ssi',
                    [$form['nama_kategori'], $form['deskripsi'], $id]);
                set_pesan('sukses', 'Kategori berhasil diperbarui.');
            } else {
                // CREATE
                jalankan('INSERT INTO kategori (nama_kategori, deskripsi) VALUES (?, ?)', 'ss',
                    [$form['nama_kategori'], $form['deskripsi']]);
                set_pesan('sukses', 'Kategori berhasil ditambahkan.');
            }
            alihkan('kategori.php');
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() !== 1062) {
                throw $e;
            }
            $galat[] = 'Nama kategori sudah ada.';
        }
    }
}

// READ: daftar kategori beserta jumlah barangnya (relasi satu ke banyak)
$daftar_kategori = ambil_semua(
    'SELECT k.id, k.nama_kategori, k.deskripsi, COUNT(b.id) AS jumlah_barang
     FROM kategori k LEFT JOIN barang b ON b.kategori_id = k.id
     GROUP BY k.id, k.nama_kategori, k.deskripsi
     ORDER BY k.nama_kategori'
);

$judul = 'Kategori';
$base  = '../';
$aktif = 'kategori';
require __DIR__ . '/../includes/header.php';
?>
<h1>Kategori barang</h1>

<section>
    <h2><?= $form['id'] ? 'Edit kategori' : 'Tambah kategori' ?></h2>
    <form method="post" action="kategori.php" class="kartu form-grid">
        <?= input_csrf() ?>
        <input type="hidden" name="id" value="<?= (int) $form['id'] ?>">
        <label>Nama kategori
            <input type="text" name="nama_kategori" maxlength="50" required value="<?= e($form['nama_kategori']) ?>">
        </label>
        <label>Deskripsi
            <input type="text" name="deskripsi" maxlength="255" value="<?= e($form['deskripsi']) ?>">
        </label>
        <div class="penuh aksi">
            <button type="submit" class="tombol">Simpan</button>
            <?php if ($form['id']): ?>
                <a class="tombol tombol-garis" href="kategori.php">Batal</a>
            <?php endif; ?>
        </div>
    </form>
</section>

<section>
    <h2>Daftar kategori</h2>
    <table class="tabel">
        <thead><tr><th>Nama</th><th>Deskripsi</th><th>Jumlah barang</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($daftar_kategori as $kategori): ?>
            <tr>
                <td data-label="Nama"><?= e($kategori['nama_kategori']) ?></td>
                <td data-label="Deskripsi"><?= e($kategori['deskripsi']) ?></td>
                <td data-label="Jumlah barang"><?= (int) $kategori['jumlah_barang'] ?></td>
                <td data-label="Aksi">
                    <div class="aksi">
                        <a class="tombol tombol-kecil" href="kategori.php?edit=<?= (int) $kategori['id'] ?>">Edit</a>
                        <form method="post" action="kategori.php" onsubmit="return confirm('Hapus kategori ini?')">
                            <?= input_csrf() ?>
                            <input type="hidden" name="id" value="<?= (int) $kategori['id'] ?>">
                            <input type="hidden" name="aksi" value="hapus">
                            <button type="submit" class="tombol tombol-kecil tombol-bahaya">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
