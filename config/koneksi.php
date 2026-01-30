<?php
$host = "localhost";
$user = "root";
$pass = ""; // Default XAMPP
$db   = "db_jepang";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>