<?php
require_once 'koneksi.php';

// buat table kelas
$createKelas = "CREATE TABLE IF NOT EXISTS kelas (
    id INT(12) PRIMARY KEY AUTO_INCREMENT,
    user_id INT(12) NOT NULL,
    kelas VARCHAR(100) NOT NULL,
    jadwal enum('pagi', 'siang', 'malam') NOT NULL,
    nilai VARCHAR(50) NOT NULL
)";

if ($koneksi->query($createKelas)) {
    echo "Tabel kelas berhasil dibuat.<br>";
} else {
    echo "Gagal membuat tabel kelas: " . $koneksi->error . "<br>";
}
?>