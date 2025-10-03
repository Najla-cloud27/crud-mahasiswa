<?php

require_once 'koneksi.php';

$database = "kampus";
$sql = "CREATE DATABASE IF NOT EXISTS $database";

if ($koneksi->query($sql)) {
    echo "Database berhasil dibuat $database";
} else {
    echo "Error membuat database: " . $koneksi->error;
}

// koneksi sbnrnya sudah ditutup setelah script, biar lebih baik dibuat tertulis.
$koneksi->close();
?>