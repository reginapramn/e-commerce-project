<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Koneksi database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "oss_alat_kesehatan";
$port = 8111;

$koneksi = mysqli_connect($host, $user, $pass, $db, $port);
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}


// Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
// $vendor_id = $_SESSION['user_id']; // ✅ Vendor ID pasti terisi dari session

// Jika tombol simpan ditekan
if (isset($_POST['simpan'])) {
    $name = mysqli_real_escape_string($koneksi, $_POST['name']);
    $code = mysqli_real_escape_string($koneksi, $_POST['code']);
    $price = mysqli_real_escape_string($koneksi, $_POST['price']);
    $category = mysqli_real_escape_string($koneksi, $_POST['category']);
    $stock = mysqli_real_escape_string($koneksi, $_POST['stock']);
    $vendor_id = $_SESSION['user_id'];

    // Upload file gambar
    $target_dir = "uploads/";
    $file = $_FILES['image'];
    $file_name = basename($file['name']);
    $target_file = $target_dir . time() . '_' . $file_name;
    $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    if (in_array($file_type, ['jpg', 'jpeg', 'png'])) {
        if (move_uploaded_file($file['tmp_name'], $target_file)) {
            $image_url = $target_file;

            $query = mysqli_query($koneksi, "
                INSERT INTO products (name, code, price, category, stock, image_url, vendor_id)
                VALUES ('$name', '$code', '$price', '$category', '$stock', '$image_url', '$vendor_id')
            ");

            if ($query) {
                echo "<script>alert('Produk berhasil ditambahkan'); window.location='vendor_dashboard.php';</script>";
            } else {
                echo "Gagal menambahkan data: " . mysqli_error($koneksi);
            }
        } else {
            echo "❌ Upload gambar gagal.";
        }
    } else {
        echo "❌ Format file tidak didukung (Hanya JPG, JPEG, PNG).";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #FFFBDE;
            font-family: 'Segoe UI', sans-serif;
        }
        .form-container {
            background-color: #ffffff;
            border-radius: 30px;
            padding: 30px;
            max-width: 500px;
            margin: 30px auto;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .form-container h3 {
            color: #4682A9;
            text-align: center;
            margin-bottom: 25px;
        }
        label {
            color: #4682A9;
            font-weight: 500;
        }
        .btn-custom {
            background-color: #749BC2;
            color: white;
            border: none;
        }
        .btn-custom:hover {
            background-color: #4682A9;
        }
        .btn-back {
            background-color: #91C8E4;
            color: white;
            border: none;
        }
        .btn-back:hover {
            background-color: #749BC2;
        }
    </style>
</head>
<body class="container mt-4">
    <h2>➕ Tambah Produk</h2>
    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Nama Produk:</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Kode Produk:</label>
            <input type="text" name="code" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Harga:</label>
            <input type="number" name="price" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Kategori:</label>
            <select name="category" class="form-control" required>
            <option value="">-- Pilih Kategori --</option>
            <?php
            $result = mysqli_query($koneksi, "SELECT * FROM categories");
            while ($row = mysqli_fetch_assoc($result)) {
            echo "<option value='{$row['id']}'>{$row['name']}</option>";
         }
         ?>
         </select>
        </div>
        <div class="mb-3">
            <label>Stok:</label>
            <input type="number" name="stock" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Upload Gambar (JPG/PNG):</label>
            <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png" required>
        </div>
        <button type="submit" name="simpan" class="btn btn-success">💾 Simpan</button>
        <a href="vendor_dashboard.php" class="btn btn-secondary">⬅️ Kembali</a>
    </form>
</body>
</html>
