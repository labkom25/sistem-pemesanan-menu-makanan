<?php
// Koneksi ke database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pawon";

$conn = new mysqli($servername, $username, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Proses hapus menu berdasarkan ID
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM menu WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>alert('Menu berhasil dihapus!'); window.location.href = 'menu.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }
} else {
    echo "ID menu tidak ditemukan.";
}
?>
