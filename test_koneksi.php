<?php
$host = "sqlXXX.profreehost.com"; // Ganti dengan yang benar dari cPanel
$user = "ezyro_38333363";
$pass = "zk38rstx";
$db = "ezyro_38333363_pawon";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
} else {
    echo "Koneksi berhasil!";
}
?>
