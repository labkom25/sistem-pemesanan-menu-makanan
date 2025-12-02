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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_pelanggan = $_POST['nama_pelanggan'];
    $no_meja = $_POST['no_meja'];
    $total_harga = $_POST['total_harga'];

    if (isset($_FILES['bukti_pembayaran']) && $_FILES['bukti_pembayaran']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $file_name = basename($_FILES['bukti_pembayaran']['name']);
        $target_file = $upload_dir . time() . '_' . $file_name;

        if (move_uploaded_file($_FILES['bukti_pembayaran']['tmp_name'], $target_file)) {
            // Simpan data bukti pembayaran ke database
            $sql = "INSERT INTO bukti_pembayaran (nama_pelanggan, no_meja, total_harga, bukti_path) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssss", $nama_pelanggan, $no_meja, $total_harga, $target_file);

            if ($stmt->execute()) {
                echo "<script>alert('Bukti pembayaran berhasil diunggah!'); window.location.href='proses_pesan.php?status=success';</script>";
            } else {
                echo "<script>alert('Gagal menyimpan bukti pembayaran!'); window.location.href='proses_pesan.php';</script>";
            }
            
        } else {
            echo "<script>alert('Gagal mengunggah file!'); window.location.href='proses_pesan.php';</script>";
        }
    } else {
        echo "<script>alert('Klik OK untuk Upload Bukti Pembayaran!'); window.location.href='upload_bukti_pembayaran.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Bukti Pembayaran</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background: #ffffff;
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 400px;
            text-align: center;
        }
        h2 {
            color: #007bff;
        }
        form {
            margin-top: 20px;
        }
        label {
            display: block;
            margin-bottom: 10px;
            font-size: 16px;
            color: #333333;
        }
        input[type="file"] {
            margin-bottom: 20px;
        }
        button {
            background-color: #007bff;
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #0056b3;
        }
        .message {
            margin-top: 20px;
            padding: 10px;
            border-radius: 5px;
            font-size: 14px;
        }
        .message.success {
            background-color: #d4edda;
            color: #155724;
        }
        .message.error {
            background-color: #f8d7da;
            color: #721c24;
        }
        .file-link {
            margin-top: 10px;
        }
        .file-link a {
            color: #007bff;
            text-decoration: none;
        }
        .file-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Upload Bukti Pembayaran</h2>
        <?php if (!empty($success)): ?>
            <div class="message success"><?= $success; ?></div>
            <div class="file-link">
                <a href="<?= $fileLink; ?>" target="_blank">Lihat Bukti Pembayaran</a>
            </div>
        <?php elseif (!empty($error)): ?>
            <div class="message error"><?= $error; ?></div>
        <?php endif; ?>
        <form action="upload_bukti_pembayaran.php" method="POST" enctype="multipart/form-data">
            <label for="bukti_pembayaran">Pilih File Bukti Pembayaran (JPG, JPEG, PNG, PDF):</label>
            <input type="file" name="bukti_pembayaran" id="bukti_pembayaran" required>
            <button type="submit">Upload</button>
        </form>
    </div>
</body>
</html> 