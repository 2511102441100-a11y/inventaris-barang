<?php
// Konfigurasi koneksi database. Sesuaikan jika MySQL Anda memakai password.
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_nama = 'db_inventaris';

// Kesalahan query dilempar sebagai exception agar bisa ditangkap dengan try-catch
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $koneksi = new mysqli($db_host, $db_user, $db_pass, $db_nama);
    $koneksi->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    exit('Koneksi database gagal. Pastikan MySQL aktif dan database.sql sudah diimpor.');
}
