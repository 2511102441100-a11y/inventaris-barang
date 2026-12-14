<?php
require_once __DIR__ . '/../includes/fungsi.php';
wajib_login();

$data = ['kategori_id' => 0, 'kode_barang' => '', 'nama_barang' => '', 'satuan' => '', 'stok_awal' => 0, 'stok_minimum' => 5, 'foto' => null];
$galat = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();

    [$input, $galat] = baca_form_barang();
    $data = array_merge($data, $input, ['stok_awal' => input_teks($_POST, 'stok_awal')]);

    $stok_awal = bilangan($data['stok_awal']);
    if ($stok_awal === null) {
        $galat[] = 'Stok awal harus angka 0 sampai 1.000.000.';
    }

    if (!$galat) {
        $foto = null;
        try {
            $foto = unggah_foto($_FILES['foto'] ?? null);

            // Transaksi database: barang dan riwayat stok tersimpan bersamaan atau tidak sama sekali
            $koneksi->begin_transaction();
            jalankan(
                'INSERT INTO barang (kategori_id, kode_barang, nama_barang, satuan, stok, stok_minimum, foto)
                 VALUES (?, ?, ?, ?, ?, ?, ?)',
                'isssiis',
                [$data['kategori_id'], $data['kode_barang'], $data['nama_barang'], $data['satuan'],
                 $stok_awal, (int) $data['stok_minimum'], $foto]
            );
            if ($stok_awal > 0) {
                jalankan(
                    "INSERT INTO transaksi_stok (barang_id, user_id, jenis, jumlah, keterangan) VALUES (?, ?, 'masuk', ?, 'Stok awal')",
                    'iii',
                    [$koneksi->insert_id, $_SESSION['user_id'], $stok_awal]
                );
            }
            $koneksi->commit();

            set_pesan('sukses', 'Barang berhasil ditambahkan.');
            alihkan('dashboard.php');
        } catch (mysqli_sql_exception $e) {
            $koneksi->rollback();
            hapus_foto($foto);
            if ($e->getCode() !== 1062) {
                throw $e;
            }
            $galat[] = 'Kode barang sudah dipakai.';
        } catch (RuntimeException $e) {
            $galat[] = $e->getMessage(); // kesalahan upload foto
        }
    }
}

$judul = 'Tambah Barang';
$base  = '../';
$aktif = 'tambah';
$mode  = 'tambah';
require __DIR__ . '/../includes/header.php';
?>
<h1>Tambah barang</h1>
<?php require __DIR__ . '/../includes/form_barang.php'; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
