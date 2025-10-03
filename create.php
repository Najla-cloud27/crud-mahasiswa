<?php
require_once 'koneksi.php';

$id = $_POST['id'];
$nama = $_POST['nama'];
$email = $_POST['email'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$jurusan = $_POST['jurusan'];

mysqli_query($koneksi, "INSERT INTO user VALUES('$id', '$nama', '$email', '$jenis_kelamin', '$jurusan')");
header("location: read.php");
?>