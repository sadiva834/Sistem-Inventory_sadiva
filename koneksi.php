<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "inventory_gudang_sadivaa";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>