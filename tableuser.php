<?php
require_once 'koneksi.php';

// buat table user
$createUser = "CREATE TABLE IF NOT EXISTS user (
 id INT(12)PRIMARY KEY AUTO_INCREMENT,
 nama VARCHAR(300) NOT NULL,
 email VARCHAR(200)NOT NULL,
 jenis_kelamin ENUM('L', 'P') NOT NULL,
 jurusan ENUM('TRPL', 'TRMG', 'TRKJ') NOT NULL  
 )";

if ($koneksi->query($createUser)) {
    echo "Tabel user berhasil dibuat.<br>";
} else {
    echo "Gagal membuat tabel user: " . $koneksi->error . "<br>";
}
?>