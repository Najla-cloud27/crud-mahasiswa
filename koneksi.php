<?php
$severname = "localhost";
$username = "root";
$password = "";
$database = "kampus";


$koneksi = mysqli_connect($severname, $username, $password, $database);

if (!$koneksi) {
    die("koneksi gagal: " . mysqli_connect_error());
}
?>