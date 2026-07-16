<?php

// Salin file ini menjadi koneksi.php lalu sesuaikan dengan server Anda.
// Lokal (XAMPP): username "root", password kosong.
$server = "localhost";
$username = "root";
$password = "";
$database = "lspd8938_silsp";

// Create connection
$conn = new mysqli($server, $username, $password, $database);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
