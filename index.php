<?php
require_once __DIR__ . '/includes/fungsi.php';

$judul = 'Beranda';
$base  = '';
require __DIR__ . '/includes/header.php';
?>
<section class="sambutan">
    <h1>Catat stok barang dengan rapi</h1>
    <p>Kelola barang dan kategori, catat stok masuk dan keluar, serta pantau barang yang hampir habis.</p>
    <div class="aksi">
        <?php if (!empty($_SESSION['user_id'])): ?>
            <a class="tombol" href="pages/dashboard.php">Buka Dashboard</a>
        <?php else: ?>
            <a class="tombol" href="auth/login.php">Login</a>
            <a class="tombol tombol-garis" href="auth/register.php">Buat akun</a>
        <?php endif; ?>
    </div>
</section>

<section class="grid-fitur">
    <article class="kartu">
        <h2>Data barang</h2>
        <p>Tambah, ubah, dan hapus barang lengkap dengan foto dan kategori.</p>
    </article>
    <article class="kartu">
        <h2>Stok masuk/keluar</h2>
        <p>Setiap perubahan stok tercatat beserta petugas dan waktunya.</p>
    </article>
    <article class="kartu">
        <h2>Status ketersediaan</h2>
        <p>Barang otomatis ditandai Tersedia, Menipis, atau Habis.</p>
    </article>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
