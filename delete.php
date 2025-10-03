<?php
require_once 'koneksi.php';

// GET = buat ambil data
$id = $_GET['id'];

mysqli_query($koneksi, "DELETE FROM user WHERE id = '$id'");

header("location:read.php");
?>