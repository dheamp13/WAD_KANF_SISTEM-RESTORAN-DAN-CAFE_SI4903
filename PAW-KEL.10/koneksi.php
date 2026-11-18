<?php
$host     = "localhost:3307"; 
$user     = "root";
$password = "";
$database = "paw_kel10";

$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>