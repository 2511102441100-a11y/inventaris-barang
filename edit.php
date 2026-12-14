<?php
require_once __DIR__ . '/../includes/fungsi.php';
wajib_login();

$id = (int) input_teks($_GET, 'id');
$data = ambil_satu('SELECT * FROM barang WHERE id = ?', 'i', [$id]);
if (!$data) {
    set_pesan('gagal', 'Barang tidak ditemukan.');
    alihkan('dashboard.php');
}
$galat = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();

    $foto_lama = $data['foto'];
    [$input, $galat] = baca_form_barang();
    $data = array_merge($data, $input);

    if (!$galat) {
        $foto_baru = null;
        try {
            $foto_baru = unggah_foto($_FILES['foto'] ?? null);

            // Stok tidak diubah di sini, hanya lewat halaman Stok Masuk/Keluar
            jalankan(
                'UPDATE barang SET kategori_id = ?, kode_barang = ?, nama_barang = ?, satuan = ?, stok_minimum = ?, foto = ?
                 WHERE id = ?',
                'isssisi',
                [$data['kategori_id'], $data['kode_barang'], $data['nama_barang'], $data['satuan'],
                 (int) $data['stok_minimum'], $foto_baru ?? $foto_lama, $id]
            );
            if ($foto_baru) {
                hapus_foto($foto_lama);
            }

            set_pesan('sukses', 'Barang berhasil diperbarui.');
            alihkan('dashboard.php');
        } catch (mysqli_sql_exception $e) {
            hapus_foto($foto_baru);
            if ($e->getCode() !== 1062) {
                throw $e;
            }
            $galat[] = 'Kode barang sudah dipakai.';
        } catch (RuntimeException $e) {
            $galat[] = $e->getMessage();
        }
    }
}

$judul = 'Edit Barang';
$base  = '../';
$aktif = 'dashboard';
$mode  = 'edit';
require __DIR__ . '/../includes/header.php';
?>
<h1>Edit barang</h1>
<?php require __DIR__ . '/../includes/form_barang.php'; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
