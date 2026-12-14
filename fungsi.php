<?php
// Fungsi bantu yang dipakai di semua halaman
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

require_once __DIR__ . '/../config/koneksi.php';

const FOLDER_UPLOAD = __DIR__ . '/../assets/uploads/';
const UKURAN_MAKS   = 2 * 1024 * 1024; // 2 MB

/* ---------- Keamanan output dan input ---------- */

// Mencegah XSS: selalu pakai e() saat menampilkan data ke HTML
function e(?string $teks): string
{
    return htmlspecialchars($teks ?? '', ENT_QUOTES, 'UTF-8');
}

function input_teks(array $sumber, string $kunci): string
{
    $nilai = $sumber[$kunci] ?? '';
    return is_string($nilai) ? trim($nilai) : '';
}

// Mengembalikan bilangan bulat 0 sampai 1.000.000, atau null jika tidak valid
function bilangan(string $teks): ?int
{
    $hasil = filter_var($teks, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 1000000]]);
    return $hasil === false ? null : $hasil;
}

/* ---------- Database (prepared statement mencegah SQL Injection) ---------- */

// $tipe: i = integer, s = string. Contoh: jalankan('... WHERE id = ?', 'i', [$id])
function jalankan(string $sql, string $tipe = '', array $data = []): mysqli_stmt
{
    global $koneksi;
    $stmt = $koneksi->prepare($sql);
    if ($tipe !== '') {
        $stmt->bind_param($tipe, ...$data);
    }
    $stmt->execute();
    return $stmt;
}

function ambil_semua(string $sql, string $tipe = '', array $data = []): array
{
    return jalankan($sql, $tipe, $data)->get_result()->fetch_all(MYSQLI_ASSOC);
}

function ambil_satu(string $sql, string $tipe = '', array $data = []): ?array
{
    return jalankan($sql, $tipe, $data)->get_result()->fetch_assoc();
}

/* ---------- Navigasi, sesi, dan pesan ---------- */

function alihkan(string $url): never
{
    header('Location: ' . $url);
    exit;
}

// Dipanggil di awal setiap halaman yang diproteksi (folder pages/)
function wajib_login(): void
{
    if (empty($_SESSION['user_id'])) {
        alihkan('../auth/login.php');
    }
}

// Pesan sekali tampil setelah redirect
function set_pesan(string $jenis, string $isi): void
{
    $_SESSION['pesan'] = ['jenis' => $jenis, 'isi' => $isi];
}

/* ---------- Token CSRF: memastikan form dikirim dari aplikasi ini ---------- */

function token_csrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function input_csrf(): string
{
    return '<input type="hidden" name="csrf" value="' . token_csrf() . '">';
}

function cek_csrf(): void
{
    if (!hash_equals(token_csrf(), input_teks($_POST, 'csrf'))) {
        http_response_code(403);
        exit('Formulir tidak valid atau file terlalu besar. Muat ulang halaman lalu coba lagi.');
    }
}

/* ---------- Barang ---------- */

// Status ketersediaan dihitung dari stok, tidak disimpan di database
function status_barang(int $stok, int $minimum): array
{
    if ($stok === 0) {
        return ['Habis', 'habis'];
    }
    if ($stok <= $minimum) {
        return ['Menipis', 'menipis'];
    }
    return ['Tersedia', 'tersedia'];
}

// Membaca dan memvalidasi form tambah/edit barang
function baca_form_barang(): array
{
    $data = [
        'kategori_id'  => (int) input_teks($_POST, 'kategori_id'),
        'kode_barang'  => strtoupper(input_teks($_POST, 'kode_barang')),
        'nama_barang'  => input_teks($_POST, 'nama_barang'),
        'satuan'       => input_teks($_POST, 'satuan'),
        'stok_minimum' => input_teks($_POST, 'stok_minimum'),
    ];
    $galat = [];

    if (!ambil_satu('SELECT id FROM kategori WHERE id = ?', 'i', [$data['kategori_id']])) {
        $galat[] = 'Pilih kategori.';
    }
    if ($data['kode_barang'] === '' || mb_strlen($data['kode_barang']) > 20) {
        $galat[] = 'Kode barang wajib diisi (maksimal 20 karakter).';
    }
    if ($data['nama_barang'] === '' || mb_strlen($data['nama_barang']) > 100) {
        $galat[] = 'Nama barang wajib diisi (maksimal 100 karakter).';
    }
    if ($data['satuan'] === '' || mb_strlen($data['satuan']) > 20) {
        $galat[] = 'Satuan wajib diisi (maksimal 20 karakter).';
    }
    if (bilangan($data['stok_minimum']) === null) {
        $galat[] = 'Stok minimum harus angka 0 sampai 1.000.000.';
    }

    return [$data, $galat];
}

/* ---------- Upload foto ---------- */

// Mengembalikan nama file baru, atau null jika tidak ada file yang dipilih.
// Melempar RuntimeException jika file tidak valid.
function unggah_foto(?array $file): ?string
{
    if ($file === null || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
        throw new RuntimeException('Ukuran foto maksimal 2 MB.');
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Foto gagal diunggah.');
    }
    if ($file['size'] > UKURAN_MAKS) {
        throw new RuntimeException('Ukuran foto maksimal 2 MB.');
    }

    $jenis_valid = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'];
    $ekstensi = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!isset($jenis_valid[$ekstensi])) {
        throw new RuntimeException('Foto harus berformat JPG, PNG, atau WEBP.');
    }

    // Periksa isi file, bukan hanya namanya
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if ($mime !== $jenis_valid[$ekstensi]) {
        throw new RuntimeException('Isi file tidak sesuai dengan ekstensinya.');
    }

    $nama_baru = bin2hex(random_bytes(16)) . '.' . $ekstensi;
    if (!move_uploaded_file($file['tmp_name'], FOLDER_UPLOAD . $nama_baru)) {
        throw new RuntimeException('Foto gagal disimpan.');
    }
    return $nama_baru;
}

function hapus_foto(?string $nama): void
{
    if ($nama && is_file(FOLDER_UPLOAD . basename($nama))) {
        unlink(FOLDER_UPLOAD . basename($nama));
    }
}
