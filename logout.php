<?php
require_once __DIR__ . '/../includes/fungsi.php';

// Logout hanya lewat tombol (POST) agar tidak bisa dipicu dari link luar
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    alihkan('../index.php');
}
cek_csrf();

$_SESSION = [];
$cookie = session_get_cookie_params();
setcookie(session_name(), '', time() - 3600, $cookie['path'], $cookie['domain'], $cookie['secure'], $cookie['httponly']);
session_destroy();

alihkan('login.php');
