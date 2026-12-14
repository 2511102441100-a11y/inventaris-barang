<?php
require_once __DIR__ . '/../includes/fungsi.php';
wajib_login();

// Penghapusan hanya boleh lewat POST, bukan dengan membuka link
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    alihkan('dashboard.php');
}
cek_csrf();

$id = (int) input_teks($_POST, 'id');
$barang = ambil_satu('SELECT foto FROM barang WHERE id = ?', 'i', [$id]);

if ($barang) {
    jalankan('DELETE FROM barang WHERE id = ?', 'i', [$id]); // riwayat stok ikut terhapus (CASCADE)
    hapus_foto($barang['foto']);
    set_pesan('sukses', 'Barang berhasil dihapus.');
} else {
    set_pesan('gagal', 'Barang tidak ditemukan.');
}
alihkan('dashboard.php');
