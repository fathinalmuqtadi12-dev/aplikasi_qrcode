<?php
// Database connection - adjust user/password if needed
$host = "localhost";
$user = "root";
$pass = "";
$db   = "festival_absensi";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
