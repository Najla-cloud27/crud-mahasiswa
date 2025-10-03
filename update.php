<?php
require_once 'koneksi.php';

$id = $_POST['id'];
$nama = $_POST['nama'];
$email = $_POST['email'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$jurusan = $_POST['jurusan'];

$data = mysqli_query($koneksi, "UPDATE user SET nama='$nama', email='$email', jenis_kelamin='$jenis_kelamin', jurusan='$jurusan' WHERE id='$id'");
header("location: read.php");
?>