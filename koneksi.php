<?php
$host = "localhost";
$username = "your_class";
$password = "nisn";
$database = "database_name";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
