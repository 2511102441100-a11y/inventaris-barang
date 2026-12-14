<?php
require_once __DIR__ . '/../includes/fungsi.php';

if (!empty($_SESSION['user_id'])) {
    alihkan('../pages/dashboard.php');
}

$galat = [];
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();

    $username = input_teks($_POST, 'username');
    $password = (string) ($_POST['password'] ?? '');

    $user = ambil_satu('SELECT id, nama, password FROM users WHERE username = ?', 's', [$username]);

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true); // mencegah session fixation
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['nama']    = $user['nama'];
        alihkan('../pages/dashboard.php');
    }
    $galat[] = 'Username atau password salah.';
}

$judul = 'Login';
$base  = '../';
$aktif = 'login';
require __DIR__ . '/../includes/header.php';
?>
<section class="form-sempit">
    <h1>Login</h1>
    <form method="post" class="kartu form-kolom">
        <?= input_csrf() ?>
        <label>Username
            <input type="text" name="username" required autocomplete="username" value="<?= e($username) ?>">
        </label>
        <label>Password
            <input type="password" name="password" required autocomplete="current-password">
        </label>
        <button type="submit" class="tombol">Masuk</button>
        <p>Belum punya akun? <a href="register.php">Register</a></p>
    </form>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
