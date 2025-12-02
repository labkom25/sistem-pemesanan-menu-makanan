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

$upload_success = isset($_GET['status']) && $_GET['status'] === 'success';

// Fungsi untuk menyimpan data pesanan
function simpanPesanan($conn, $nama_makanan_minuman, $harga, $jumlah, $total_harga, $no_meja, $nama, $metode_pembayaran) {
    $sql = "INSERT INTO pesanan (Nama_makanan_Minuman, Harga, Porsi, Total_harga, NO_MEJA, NAMA, Metode_pembayaran) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("siissss", $nama_makanan_minuman, $harga, $jumlah, $total_harga, $no_meja, $nama, $metode_pembayaran);
    $stmt->execute();
}

// Fungsi untuk menyimpan data laporan penjualan
function simpanLaporanPenjualan($conn, $tanggal, $nama_makanan_minuman, $jumlah, $harga, $total_harga, $metode_pembayaran) {
    $sql = "INSERT INTO laporan_penjualan (tanggal, Nama_menu, Jumlah, Harga_satuan, Total_harga, Metode_pembayaran) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssiiis", $tanggal, $nama_makanan_minuman, $jumlah, $harga, $total_harga, $metode_pembayaran);
    $stmt->execute();
}

// Tangani aksi hapus
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['no'])) {
    $no = $_GET['no'];

    $deleteSql = "DELETE FROM pesanan WHERE no = ?";
    $stmt = $conn->prepare($deleteSql);
    $stmt->bind_param("i", $no);

    if ($stmt->execute()) {
        echo "<script>alert('Pesanan berhasil dihapus'); window.location.href = 'proses_pesan.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus pesanan'); window.location.href = 'proses_pesan.php';</script>";
    }
    $stmt->close();
}

// Tangani form submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['no_meja'], $_POST['nama'], $_POST['metode_pembayaran'], $_POST['porsi'])) {
        $no_meja = $_POST['no_meja'];
        $nama = $_POST['nama'];
        $metode_pembayaran = $_POST['metode_pembayaran'];
        $porsi = $_POST['porsi'];
        $tanggal = date("Y-m-d");

        foreach ($porsi as $menu_id => $jumlah) {
            if ($jumlah > 0) {
                $sql_menu = "SELECT * FROM menu WHERE id = ?";
                $stmt_menu = $conn->prepare($sql_menu);
                $stmt_menu->bind_param("i", $menu_id);
                $stmt_menu->execute();
                $result_menu = $stmt_menu->get_result();

                if ($result_menu->num_rows > 0) {
                    $menu = $result_menu->fetch_assoc();
                    $nama_makanan_minuman = $menu['nama'];
                    $harga = $menu['harga'];
                    $total_harga = $harga * $jumlah;

                    // Simpan ke tabel pesanan dan laporan_penjualan
                    simpanPesanan($conn, $nama_makanan_minuman, $harga, $jumlah, $total_harga, $no_meja, $nama, $metode_pembayaran);
                    simpanLaporanPenjualan($conn, $tanggal, $nama_makanan_minuman, $jumlah, $harga, $total_harga, $metode_pembayaran);

                    if (empty($metode_pembayaran)) {
                        die("Metode pembayaran tidak boleh kosong!");
                    }
                }
            }
        }

        echo "<script>alert('Pesanan berhasil disimpan!'); window.location.href='proses_pesan.php';</script>";
        exit;
    } else {
        echo "<script>alert('Data pesanan tidak lengkap!'); window.location.href='proses_pesan.php';</script>";
    }
}

// Ambil semua data pesanan dari database
$sql = "SELECT * FROM pesanan ORDER BY NAMA, NO_MEJA";
$result = $conn->query($sql);

// Simpan data dalam array untuk diproses
$all_data = [];
while ($row = $result->fetch_assoc()) {
    $all_data[] = $row;
}

// Kelompokkan data berdasarkan pelanggan
$grouped_data = [];
foreach ($all_data as $data) {
    $key = $data['NAMA'] . '|' . $data['NO_MEJA'];
    if (!isset($grouped_data[$key])) {
        $grouped_data[$key] = [
            'nama' => $data['NAMA'],
            'no_meja' => $data['NO_MEJA'],
            'metode_pembayaran' => $data['Metode_pembayaran'],
            'pesanan' => [],
            'total_harga' => 0,
        ];
    }
    $grouped_data[$key]['pesanan'][] = $data;
    $grouped_data[$key]['total_harga'] += $data['Total_harga'];
}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Per Pelanggan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        table {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            background: #fff;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }
        table th {
            background-color: #4CAF50;
            color: white;
            text-transform: uppercase;
        }
        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        table tr:hover {
            background-color: #f1f1f1;
        }
        table td a {
            text-decoration: none;
            color: #fff;
            padding: 5px 10px;
            background-color: #d9534f;
            border-radius: 5px;
        }
        table td a:hover {
            background-color: #c9302c;
        }
        .metode-pembayaran {
    text-align: center;
    margin-bottom: 20px; /* Jarak antar elemen */
}

.qris {
    display: inline-block;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    background-color: #f9f9f9;
}

.qris img {
    max-width: 100%;
    height: auto;
    margin-bottom: 10px; /* Jarak antara gambar dan tombol */
}


.btn-download {
    margin-bottom: 20px; /* Jarak antara tombol Unduh QRIS dan Upload Bukti Pembayaran */
}

.btn-upload {
    margin-top: 20px; /* Jarak untuk memastikan jarak antar tombol */
}
<style>
    .upload-success {
        color: green;
        font-size: 18px;
        font-weight: bold;
    }

    </style>
</head>
<body>
    <h2>Pesanan Per Pelanggan</h2>

    <?php foreach ($grouped_data as $group): ?>
        <table>
            <thead>
                <tr>
                    <th>Nama Makanan/Minuman</th>
                    <th>Harga</th>
                    <th>Porsi</th>
                    <th>Total Harga</th>
                    <th>Metode pembayaran</th>
                    
                </tr>
            </thead>
            <tbody>
    <?php $loopIndex = 0; ?>
   <?php foreach ($group['pesanan'] as $pesanan): ?>
    <tr>
        <td><?= $pesanan['Nama_makanan_Minuman']; ?></td>
        <td><?= number_format($pesanan['Harga'], 0, ',', '.'); ?></td>
        <td><?= $pesanan['Porsi']; ?></td>
        <td><?= number_format($pesanan['Total_harga'], 0, ',', '.'); ?></td>

        <!-- Gambar QRIS hanya pada kolom Metode Pembayaran di baris pertama -->
        <?php if ($loopIndex++ === 0): ?>
            
            <td rowspan="<?= count($group['pesanan']); ?>" style="text-align: center; vertical-align: middle; background-color: #fff; border: none;">
            <div style="display: inline-block; text-align: center; padding: 10px; border: 1px solid #ddd; border-radius: 8px; background-color: #f9f9f9;">
                <?php if (strtolower($group['metode_pembayaran']) === 'qris'): ?>
                    <span style="display: block; margin-bottom: 5px;">QRIS</span>
                    
                    <img src="q.jpeg" alt="QRIS" style="width: auto; height: auto; max-width: 150px; max-height: 150px; cursor: pointer;" onclick="showModal(this.src)">

                    <a href="q.jpeg" download="q.jpeg" class="btn-download" style="display: block; margin-top: 10px; text-decoration: none; color: white; font-size: 17px;">Unduh QRIS</a>
                    <?php if ($upload_success): ?>
    <!-- Tampilkan ikon centang hijau jika upload berhasil -->
    <div style="color: green; font-size: 20px; font-weight: bold;">
        ✔ Bukti Pembayaran Terupload
    </div>
<?php else: ?>
    <!-- Tampilkan tombol upload jika belum diupload -->
    <form action="upload_bukti_pembayaran.php" method="POST" enctype="multipart/form-data" style="margin-top: 15px;">
        <button type="submit" style="background-color: #28a745; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;">
            Upload Bukti Pembayaran
        </button>
    </form>
<?php endif; ?>

                    <?php else: ?>
                    <?= $group['metode_pembayaran']; ?>
                <?php endif; ?>
                
            </td>
        <?php endif; ?>
    </tr>
<?php endforeach; ?>

<div id="imageModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.8); justify-content: center; align-items: center; z-index: 9999;">
    <span onclick="closeModal()" style="position: absolute; top: 20px; right: 30px; color: white; font-size: 30px; cursor: pointer;">&times;</span>
    <img id="modalImage" style="max-width: 90%; max-height: 90%; margin: auto; display: block;">
</div>

<script>
    // Fungsi untuk menampilkan modal
    function showModal(src) {
        const modal = document.getElementById('imageModal');
        const modalImage = document.getElementById('modalImage');
        modalImage.src = src;
        modal.style.display = 'flex';
    }

    // Fungsi untuk menutup modal
    function closeModal() {
        const modal = document.getElementById('imageModal');
        modal.style.display = 'none';
    }
</script>

    <tr style="font-weight: bold; background-color: #e9ecef;">
        <td colspan="3" style="text-align:">Pesanan atas nama: <?= $group['nama']; ?></td>
        <td colspan="1" style="text-align:"><?= number_format($group['total_harga'], 0, ',', '.'); ?></td>
        
    </tr>
    <tr style="font-weight: bold; background-color: #e9ecef;">
        <td colspan="3" style="text-align:">No Meja: <?= $group['no_meja']; ?></td><td>
    </tr>
</tbody>

        </table>
    <?php endforeach; ?>
    <style>
        /* Gaya untuk tombol */
        button {
            background-color: #007BFF; /* Warna biru */
            color: white; /* Warna teks putih */
            border: none; /* Hilangkan border */
            padding: 10px 20px; /* Padding untuk tombol */
            font-size: 16px; /* Ukuran teks */
            border-radius: 5px; /* Sudut tombol melengkung */
            cursor: pointer; /* Ubah kursor menjadi pointer */
        }

        /* Gaya tombol saat hover */
        button:hover {
            background-color: #0056b3; /* Warna biru yang lebih gelap */
        }
    </style>
    <a href="index.php" >
    <button onclick="goBack()">Back</button>
    
</body>
</html>