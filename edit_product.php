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

$vendor_id = $_SESSION['user_id'];
$id = $_GET['id'];

$query = mysqli_query($koneksi, "SELECT * FROM products WHERE id = '$id' AND vendor_id = '$vendor_id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "Produk tidak ditemukan atau Anda tidak memiliki akses.";
    exit();
}

// Jika tombol update ditekan
if (isset($_POST['update'])) {
    $name = mysqli_real_escape_string($koneksi, $_POST['name']);
    $code = mysqli_real_escape_string($koneksi, $_POST['code']);
    $price = mysqli_real_escape_string($koneksi, $_POST['price']);
    $category = mysqli_real_escape_string($koneksi, $_POST['category']);
    $stock = mysqli_real_escape_string($koneksi, $_POST['stock']);

    // Cek jika ada file gambar baru
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "uploads/";
        $file = $_FILES['image'];
        $file_name = basename($file['name']);
        $target_file = $target_dir . time() . '_' . $file_name;
        $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        if (in_array($file_type, ['jpg', 'jpeg', 'png'])) {
            if (move_uploaded_file($file['tmp_name'], $target_file)) {
                $image_url = $target_file;
            } else {
                echo "❌ Upload gambar gagal.";
                exit();
            }
        } else {
            echo "❌ Format file tidak didukung.";
            exit();
        }
    } else {
        $image_url = $data['image_url'];
    }

    $update = mysqli_query($koneksi, "
        UPDATE products SET 
            name='$name',
            code='$code',
            price='$price',
            category='$category',
            stock='$stock',
            image_url='$image_url'
        WHERE id='$id' AND vendor_id='$vendor_id'
    ");

    if ($update) {
        echo "<script>alert('Produk berhasil diupdate'); window.location='vendor_dashboard.php';</script>";
    } else {
        echo "Gagal update: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">
    <h2>✏️ Edit Produk</h2>
    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Nama Produk:</label>
            <input type="text" name="name" value="<?= htmlspecialchars($data['name']); ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Kode Produk:</label>
            <input type="text" name="code" value="<?= htmlspecialchars($data['code']); ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Harga:</label>
            <input type="number" name="price" value="<?= $data['price']; ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Kategori:</label>
            <select name="category" class="form-control" required>
                <option value="">-- Pilih Kategori --</option>
                <?php
                $result = mysqli_query($koneksi, "SELECT * FROM categories");
                while ($row = mysqli_fetch_assoc($result)) {
                    $selected = ($row['id'] == $data['category']) ? 'selected' : '';
                    echo "<option value='{$row['id']}' $selected>{$row['name']}</option>";
                }
                ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Stok:</label>
            <input type="number" name="stock" value="<?= $data['stock']; ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Gambar Saat Ini:</label><br>
            <img src="<?= htmlspecialchars($data['image_url']); ?>" width="100"><br><br>
            <label>Upload Gambar Baru (Opsional):</label>
            <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png">
        </div>
        <button type="submit" name="update" class="btn btn-primary">💾 Update</button>
        <a href="vendor_dashboard.php" class="btn btn-secondary">⬅️ Kembali</a>
    </form>
</body>
</html>
