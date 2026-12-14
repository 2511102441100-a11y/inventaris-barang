<?php
require_once __DIR__ . '/../includes/fungsi.php';
wajib_login();

// Ambil parameter pencarian dan filter dari URL
$kata        = input_teks($_GET, 'cari');
$kategori_id = (int) input_teks($_GET, 'kategori');
$status      = input_teks($_GET, 'status');

// Susun query secara bertahap; nilai dari pengguna tetap lewat placeholder (?)
$syarat = [];
$tipe   = '';
$nilai  = [];

if ($kata !== '') {
    $syarat[] = '(b.nama_barang LIKE ? OR b.kode_barang LIKE ?)';
    $pola = '%' . addcslashes($kata, '%_\\') . '%';
    $tipe .= 'ss';
    array_push($nilai, $pola, $pola);
}
if ($kategori_id > 0) {
    $syarat[] = 'b.kategori_id = ?';
    $tipe .= 'i';
    $nilai[] = $kategori_id;
}
$filter_status = [
    'tersedia' => 'b.stok > b.stok_minimum',
    'menipis'  => 'b.stok > 0 AND b.stok <= b.stok_minimum',
    'habis'    => 'b.stok = 0',
];
if (isset($filter_status[$status])) {
    $syarat[] = $filter_status[$status];
}

$sql = 'SELECT b.*, k.nama_kategori FROM barang b JOIN kategori k ON k.id = b.kategori_id';
if ($syarat) {
    $sql .= ' WHERE ' . implode(' AND ', $syarat);
}
$sql .= ' ORDER BY b.nama_barang';

$daftar_barang   = ambil_semua($sql, $tipe, $nilai);
$daftar_kategori = ambil_semua('SELECT id, nama_kategori FROM kategori ORDER BY nama_kategori');
$ringkasan = ambil_satu(
    'SELECT COUNT(*) AS total,
            SUM(stok > 0 AND stok <= stok_minimum) AS menipis,
            SUM(stok = 0) AS habis
     FROM barang'
);

$judul = 'Dashboard';
$base  = '../';
$aktif = 'dashboard';
require __DIR__ . '/../includes/header.php';
?>
<h1>Dashboard</h1>

<section class="grid-statistik" aria-label="Ringkasan">
    <div class="kartu"><span>Jenis barang</span><strong><?= (int) $ringkasan['total'] ?></strong></div>
    <div class="kartu"><span>Kategori</span><strong><?= count($daftar_kategori) ?></strong></div>
    <div class="kartu"><span>Stok menipis</span><strong class="teks-menipis"><?= (int) $ringkasan['menipis'] ?></strong></div>
    <div class="kartu"><span>Stok habis</span><strong class="teks-habis"><?= (int) $ringkasan['habis'] ?></strong></div>
</section>

<section>
    <h2>Daftar barang</h2>

    <form method="get" class="kartu saringan">
        <input type="search" name="cari" placeholder="Cari nama atau kode barang" aria-label="Cari barang" value="<?= e($kata) ?>">
        <select name="kategori" aria-label="Filter kategori">
            <option value="">Semua kategori</option>
            <?php foreach ($daftar_kategori as $kategori): ?>
                <option value="<?= (int) $kategori['id'] ?>" <?= $kategori_id === (int) $kategori['id'] ? 'selected' : '' ?>>
                    <?= e($kategori['nama_kategori']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <select name="status" aria-label="Filter status">
            <option value="">Semua status</option>
            <?php foreach (['tersedia' => 'Tersedia', 'menipis' => 'Menipis', 'habis' => 'Habis'] as $kunci => $label): ?>
                <option value="<?= $kunci ?>" <?= $status === $kunci ? 'selected' : '' ?>><?= $label ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="tombol">Cari</button>
        <a class="tombol tombol-garis" href="dashboard.php">Reset</a>
    </form>

    <?php if (!$daftar_barang): ?>
        <p class="kartu">Tidak ada barang yang cocok.</p>
    <?php else: ?>
        <table class="tabel">
            <thead>
                <tr><th>Foto</th><th>Kode</th><th>Nama</th><th>Kategori</th><th>Stok</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            <?php foreach ($daftar_barang as $barang): ?>
                <?php [$label_status, $kelas_status] = status_barang((int) $barang['stok'], (int) $barang['stok_minimum']); ?>
                <tr>
                    <td data-label="Foto">
                        <?php if ($barang['foto']): ?>
                            <img class="foto" src="../assets/uploads/<?= e($barang['foto']) ?>" alt="Foto <?= e($barang['nama_barang']) ?>">
                        <?php else: ?>
                            <span class="foto foto-kosong" title="Belum ada foto">&ndash;</span>
                        <?php endif; ?>
                    </td>
                    <td data-label="Kode"><?= e($barang['kode_barang']) ?></td>
                    <td data-label="Nama"><?= e($barang['nama_barang']) ?></td>
                    <td data-label="Kategori"><?= e($barang['nama_kategori']) ?></td>
                    <td data-label="Stok"><?= (int) $barang['stok'] ?> <?= e($barang['satuan']) ?></td>
                    <td data-label="Status"><span class="lencana <?= $kelas_status ?>"><?= $label_status ?></span></td>
                    <td data-label="Aksi">
                        <div class="aksi">
                            <a class="tombol tombol-kecil" href="edit.php?id=<?= (int) $barang['id'] ?>">Edit</a>
                            <a class="tombol tombol-kecil tombol-garis" href="stok.php?barang_id=<?= (int) $barang['id'] ?>">Stok</a>
                            <form method="post" action="hapus.php" onsubmit="return confirm('Hapus barang ini beserta riwayat stoknya?')">
                                <?= input_csrf() ?>
                                <input type="hidden" name="id" value="<?= (int) $barang['id'] ?>">
                                <button type="submit" class="tombol tombol-kecil tombol-bahaya">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
