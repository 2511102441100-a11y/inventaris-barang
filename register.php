<?php
require_once __DIR__ . '/../includes/fungsi.php';

if (!empty($_SESSION['user_id'])) {
    alihkan('../pages/dashboard.php');
}

$galat = [];
$nama = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();

    $nama       = input_teks($_POST, 'nama');
    $username   = input_teks($_POST, 'username');
    $password   = (string) ($_POST['password'] ?? '');
    $konfirmasi = (string) ($_POST['konfirmasi'] ?? '');

    if ($nama === '' || mb_strlen($nama) > 100) {
        $galat[] = 'Nama wajib diisi (maksimal 100 karakter).';
    }
    if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $username)) {
        $galat[] = 'Username 3-30 karakter: huruf, angka, atau garis bawah.';
    }
    if (strlen($password) < 8) {
        $galat[] = 'Password minimal 8 karakter.';
    }
    if ($password !== $konfirmasi) {
        $galat[] = 'Konfirmasi password tidak sama.';
    }

    if (!$galat) {
        try {
            // Password disimpan dalam bentuk hash, bukan teks asli
            $hash = password_hash($password, PASSWORD_DEFAULT);
            jalankan('INSERT INTO users (nama, username, password) VALUES (?, ?, ?)', 'sss', [$nama, $username, $hash]);
            set_pesan('sukses', 'Akun berhasil dibuat. Silakan login.');
            alihkan('login.php');
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() !== 1062) { // 1062 = data duplikat
                throw $e;
            }
            $galat[] = 'Username sudah dipakai.';
        }
    }
}

$judul = 'Register';
$base  = '../';
$aktif = 'register';
require __DIR__ . '/../includes/header.php';
?>
<section class="form-sempit">
    <h1>Buat akun</h1>
    <form method="post" class="kartu form-kolom">
        <?= input_csrf() ?>
        <label>Nama lengkap
            <input type="text" name="nama" maxlength="100" required value="<?= e($nama) ?>">
        </label>
        <label>Username
            <input type="text" name="username" maxlength="30" required autocomplete="username" value="<?= e($username) ?>">
        </label>
        <label>Password (minimal 8 karakter)
            <input type="password" name="password" minlength="8" required autocomplete="new-password">
        </label>
        <label>Ulangi password
            <input type="password" name="konfirmasi" minlength="8" required autocomplete="new-password">
        </label>
        <button type="submit" class="tombol">Daftar</button>
        <p>Sudah punya akun? <a href="login.php">Login</a></p>
    </form>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
