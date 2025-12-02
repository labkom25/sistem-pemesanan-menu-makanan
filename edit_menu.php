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

// Ambil data menu berdasarkan ID
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM menu WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $menu = $result->fetch_assoc();

    if (!$menu) {
        echo "Menu tidak ditemukan.";
        exit;
    }
} else {
    echo "ID menu tidak ditemukan.";
    exit;
}

// Proses update data menu
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $kategori = $_POST['kategori'];

    $sql = "UPDATE menu SET nama = ?, harga = ?, kategori = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sisi", $nama, $harga, $kategori, $id);

    if ($stmt->execute()) {
        echo "<script>alert('Menu berhasil diperbarui!'); window.location.href = 'update_menu.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body>
<div class="container">
    <h2 class="text-center mt-4">Edit Menu</h2>
    <form method="POST">
        <div class="form-group">
            <label for="nama">Nama Menu:</label>
            <input type="text" id="nama" name="nama" class="form-control" value="<?= htmlspecialchars($menu['nama']); ?>" required>
        </div>
        <div class="form-group">
            <label for="harga">Harga (Rp):</label>
            <input type="number" id="harga" name="harga" class="form-control" value="<?= htmlspecialchars($menu['harga']); ?>" required>
        </div>
        <div class="form-group">
            <label for="kategori">Kategori:</label>
            <select id="kategori" name="kategori" class="form-control" required>
                <option value="SATE-SATEAN" <?= $menu['kategori'] === 'SATE-SATEAN' ? 'selected' : ''; ?>>SATE-SATEAN</option>
                <option value="PAKETAN NASI" <?= $menu['kategori'] === 'PAKETAN NASI' ? 'selected' : ''; ?>>PAKETAN NASI</option>
                <option value="MENU KUAH" <?= $menu['kategori'] === 'MENU KUAH' ? 'selected' : ''; ?>>MENU KUAH</option>
                <option value="CEMAL CEMIL" <?= $menu['kategori'] === 'CEMAL CEMIL' ? 'selected' : ''; ?>>CEMAL CEMIL</option>
                <option value="TAMBAHAN" <?= $menu['kategori'] === 'TAMBAHAN' ? 'selected' : ''; ?>>TAMBAHAN</option>
                <option value="MINUMAN" <?= $menu['kategori'] === 'MINUMAN' ? 'selected' : ''; ?>>MINUMAN</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="menu.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>
