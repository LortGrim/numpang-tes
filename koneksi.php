<?php
$host = "localhost";
$username = "xirpl2-17";
$password = "0087088926";
$database = "db_xirpl2-17_1";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>