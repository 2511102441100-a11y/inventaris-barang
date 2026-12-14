<?php
// Variabel dari halaman pemanggil: $judul, $base ('' atau '../'), $aktif
$aktif = $aktif ?? '';
$pesan = $_SESSION['pesan'] ?? null;
unset($_SESSION['pesan']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul) ?> - Inventaris Barang</title>
    <link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
</head>
<body>
<header class="kepala">
    <div class="wadah kepala-isi">
        <a class="merek" href="<?= $base ?>index.php">Inventaris<span>Barang</span></a>
        <nav class="menu" aria-label="Menu utama">
            <?php if (!empty($_SESSION['user_id'])): ?>
                <a href="<?= $base ?>pages/dashboard.php" class="<?= $aktif === 'dashboard' ? 'aktif' : '' ?>">Dashboard</a>
                <a href="<?= $base ?>pages/tambah.php" class="<?= $aktif === 'tambah' ? 'aktif' : '' ?>">Tambah Barang</a>
                <a href="<?= $base ?>pages/kategori.php" class="<?= $aktif === 'kategori' ? 'aktif' : '' ?>">Kategori</a>
                <a href="<?= $base ?>pages/stok.php" class="<?= $aktif === 'stok' ? 'aktif' : '' ?>">Stok Masuk/Keluar</a>
                <form method="post" action="<?= $base ?>auth/logout.php">
                    <?= input_csrf() ?>
                    <button type="submit" class="tombol-keluar">Logout (<?= e($_SESSION['nama']) ?>)</button>
                </form>
            <?php else: ?>
                <a href="<?= $base ?>auth/login.php" class="<?= $aktif === 'login' ? 'aktif' : '' ?>">Login</a>
                <a href="<?= $base ?>auth/register.php" class="<?= $aktif === 'register' ? 'aktif' : '' ?>">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="wadah">
    <?php if ($pesan): ?>
        <p class="pesan pesan-<?= e($pesan['jenis']) ?>" role="status"><?= e($pesan['isi']) ?></p>
    <?php endif; ?>
    <?php if (!empty($galat)): ?>
        <ul class="pesan pesan-gagal" role="alert">
            <?php foreach ($galat as $isi_galat): ?>
                <li><?= e($isi_galat) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
