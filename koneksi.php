<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "universita"; // ganti sesuai nama Anda

$koneksi = mysqli_connect($host, $user, $pass, $db);

// cek koneksi
if (!$koneksi){
    die("koneksi gagal : " . mysql_connect_error());

}
?>