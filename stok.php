<?php
require_once __DIR__ . '/../includes/fungsi.php';
wajib_login();

$galat = [];
$barang_id  = (int) input_teks($_GET, 'barang_id');
$jenis      = 'masuk';
$jumlah     = '';
$keterangan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();

    $barang_id  = (int) input_teks($_POST, 'barang_id');
    $jenis      = input_teks($_POST, 'jenis');
    $jumlah     = input_teks($_POST, 'jumlah');
    $keterangan = input_teks($_POST, 'keterangan');
    $angka      = bilangan($jumlah);

    if (!ambil_satu('SELECT id FROM barang WHERE id = ?', 'i', [$barang_id])) {
        $galat[] = 'Pilih barang.';
    }
    if (!in_array($jenis, ['masuk', 'keluar'], true)) {
        $galat[] = 'Jenis transaksi tidak valid.';
    }
    if ($angka === null || $angka < 1) {
        $galat[] = 'Jumlah harus angka 1 sampai 1.000.000.';
    }
    if (mb_strlen($keterangan) > 255) {
        $galat[] = 'Keterangan maksimal 255 karakter.';
    }

    if (!$galat) {
        $koneksi->begin_transaction();
        if ($jenis === 'masuk') {
            $ubah = jalankan('UPDATE barang SET stok = stok + ? WHERE id = ?', 'ii', [$angka, $barang_id]);
        } else {
            // Syarat stok >= jumlah membuat stok tidak pernah minus
            $ubah = jalankan('UPDATE barang SET stok = stok - ? WHERE id = ? AND stok >= ?', 'iii', [$angka, $barang_id, $angka]);
        }

        if ($ubah->affected_rows === 1) {
            jalankan(
                'INSERT INTO transaksi_stok (barang_id, user_id, jenis, jumlah, keterangan) VALUES (?, ?, ?, ?, ?)',
                'iisis',
                [$barang_id, $_SESSION['user_id'], $jenis, $angka, $keterangan]
            );
            $koneksi->commit();
            set_pesan('sukses', 'Transaksi stok tersimpan.');
            alihkan('stok.php');
        }
        $koneksi->rollback();
        $galat[] = 'Stok tidak mencukupi untuk dikeluarkan.';
    }
}

$daftar_barang = ambil_semua('SELECT id, kode_barang, nama_barang, stok, satuan FROM barang ORDER BY nama_barang');
$riwayat = ambil_semua(
    'SELECT t.tanggal, t.jenis, t.jumlah, t.keterangan, b.nama_barang, b.satuan, u.nama AS petugas
     FROM transaksi_stok t
     JOIN barang b ON b.id = t.barang_id
     JOIN users u ON u.id = t.user_id
     ORDER BY t.tanggal DESC, t.id DESC
     LIMIT 50'
);

$judul = 'Stok Masuk/Keluar';
$base  = '../';
$aktif = 'stok';
require __DIR__ . '/../includes/header.php';
?>
<h1>Stok masuk/keluar</h1>

<section>
    <h2>Catat transaksi</h2>
    <form method="post" action="stok.php" class="kartu form-grid">
        <?= input_csrf() ?>
        <label>Barang
            <select name="barang_id" required>
                <option value="">-- Pilih barang --</option>
                <?php foreach ($daftar_barang as $barang): ?>
                    <option value="<?= (int) $barang['id'] ?>" <?= $barang_id === (int) $barang['id'] ? 'selected' : '' ?>>
                        <?= e($barang['kode_barang'] . ' - ' . $barang['nama_barang']) ?>
                        (stok: <?= (int) $barang['stok'] ?> <?= e($barang['satuan']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Jenis
            <select name="jenis">
                <option value="masuk" <?= $jenis === 'masuk' ? 'selected' : '' ?>>Stok masuk</option>
                <option value="keluar" <?= $jenis === 'keluar' ? 'selected' : '' ?>>Stok keluar</option>
            </select>
        </label>
        <label>Jumlah
            <input type="number" name="jumlah" min="1" max="1000000" required value="<?= e($jumlah) ?>">
        </label>
        <label>Keterangan
            <input type="text" name="keterangan" maxlength="255" value="<?= e($keterangan) ?>">
        </label>
        <div class="penuh aksi">
            <button type="submit" class="tombol">Simpan transaksi</button>
        </div>
    </form>
</section>

<section>
    <h2>Riwayat (50 terakhir)</h2>
    <?php if (!$riwayat): ?>
        <p class="kartu">Belum ada transaksi.</p>
    <?php else: ?>
        <table class="tabel">
            <thead><tr><th>Tanggal</th><th>Barang</th><th>Jenis</th><th>Jumlah</th><th>Keterangan</th><th>Petugas</th></tr></thead>
            <tbody>
            <?php foreach ($riwayat as $baris): ?>
                <tr>
                    <td data-label="Tanggal"><?= e(date('d/m/Y H:i', strtotime($baris['tanggal']))) ?></td>
                    <td data-label="Barang"><?= e($baris['nama_barang']) ?></td>
                    <td data-label="Jenis"><span class="lencana <?= $baris['jenis'] === 'masuk' ? 'tersedia' : 'menipis' ?>"><?= e(ucfirst($baris['jenis'])) ?></span></td>
                    <td data-label="Jumlah"><?= (int) $baris['jumlah'] ?> <?= e($baris['satuan']) ?></td>
                    <td data-label="Keterangan"><?= e($baris['keterangan']) ?></td>
                    <td data-label="Petugas"><?= e($baris['petugas']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
