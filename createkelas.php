<?php
require_once 'koneksi.php';

$id = $_POST['id'];
$user_id = $_POST['user_id'];
$kelas = $_POST['kelas'];
$jadwal = $_POST['jadwal'];
$nilai = $_POST['nilai'];

mysqli_query($koneksi, "INSERT INTO kelas VALUES('$id', '$user_id', '$kelas', '$jadwal', '$nilai')");
header("location: datakelas.php");
?>