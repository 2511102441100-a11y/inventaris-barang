-- Database Sistem Inventaris Barang
CREATE DATABASE IF NOT EXISTS db_inventaris CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_inventaris;

CREATE TABLE users (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama        VARCHAR(100) NOT NULL,
    username    VARCHAR(30)  NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE kategori (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(50)  NOT NULL UNIQUE,
    deskripsi     VARCHAR(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB;

CREATE TABLE barang (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kategori_id  INT UNSIGNED NOT NULL,
    kode_barang  VARCHAR(20)  NOT NULL UNIQUE,
    nama_barang  VARCHAR(100) NOT NULL,
    satuan       VARCHAR(20)  NOT NULL,
    stok         INT UNSIGNED NOT NULL DEFAULT 0,
    stok_minimum INT UNSIGNED NOT NULL DEFAULT 0,
    foto         VARCHAR(100) NULL,
    dibuat_pada  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    -- kategori yang masih dipakai tidak boleh dihapus
    FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE transaksi_stok (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    barang_id  INT UNSIGNED NOT NULL,
    user_id    INT UNSIGNED NOT NULL,
    jenis      ENUM('masuk', 'keluar') NOT NULL,
    jumlah     INT UNSIGNED NOT NULL,
    keterangan VARCHAR(255) NOT NULL DEFAULT '',
    tanggal    DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (barang_id) REFERENCES barang(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id)   REFERENCES users(id)  ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Data contoh. Akun demo: admin / admin123
INSERT INTO users (id, nama, username, password) VALUES
(1, 'Administrator', 'admin', '$2y$10$eUYENtbkW0aG7sTep0034eT9iW9zdzxha05WvZzurfAX4BdK6dgaG');

INSERT INTO kategori (id, nama_kategori, deskripsi) VALUES
(1, 'Elektronik', 'Perangkat dan aksesori elektronik'),
(2, 'Alat Tulis', 'Perlengkapan tulis kantor'),
(3, 'Perabot', 'Meja, kursi, dan lemari');

INSERT INTO barang (id, kategori_id, kode_barang, nama_barang, satuan, stok, stok_minimum) VALUES
(1, 1, 'ELK-001', 'Mouse Wireless', 'unit', 25, 5),
(2, 1, 'ELK-002', 'Proyektor', 'unit', 2, 3),
(3, 2, 'ATK-001', 'Spidol Papan Tulis', 'pcs', 0, 10),
(4, 2, 'ATK-002', 'Kertas A4 80 gsm', 'rim', 40, 10),
(5, 3, 'PRB-001', 'Kursi Lipat', 'unit', 18, 5);

INSERT INTO transaksi_stok (barang_id, user_id, jenis, jumlah, keterangan) VALUES
(1, 1, 'masuk', 25, 'Stok awal'),
(2, 1, 'masuk', 2, 'Stok awal'),
(4, 1, 'masuk', 40, 'Stok awal'),
(5, 1, 'masuk', 18, 'Stok awal');
