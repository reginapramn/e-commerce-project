<?php
session_start();
if (isset($_SESSION['success'])) {
    echo "<p style='color: green;'>" . $_SESSION['success'] . "</p>";
    unset($_SESSION['success']);
}

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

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


$user_id = $_SESSION['user_id'];
$query = mysqli_query($koneksi, "SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Toko Alat Kesehatan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #FFFBDE;
            font-family: 'Segoe UI', sans-serif;
        }
        .dashboard-container {
            background-color: #ffffff;
            border-radius: 30px;
            padding: 30px;
            max-width: 450px;
            margin: 40px auto;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        .dashboard-container img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 20px;
        }
        .info-box {
            background-color: #ffffff;
            border: 1px solid #749BC2;
            border-radius: 8px;
            padding: 10px;
            margin-bottom: 10px;
            color: #4682A9;
            font-weight: 500;
        }
        h4 {
            color: #4682A9;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .btn-custom {
            background-color: #749BC2;
            color: white;
            border: none;
            width: 48%;
        }
        .btn-custom:hover {
            background-color: #4682A9;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <img src="picture/logo.jpeg" alt="Logo User">
        <h4>Selamat Datang, <?php echo htmlspecialchars($user['username']); ?>!</h4>
        <div class="info-box">Email: <?php echo htmlspecialchars($user['email']); ?></div>
        <div class="info-box">Alamat: <?php echo htmlspecialchars($user['address']); ?></div>
        <div class="info-box">Kota: <?php echo htmlspecialchars($user['city']); ?></div>
        <div class="info-box">Contact: <?php echo htmlspecialchars($user['contact_no']); ?></div>

        <divWeb Development Projects – Junior Web Programmer Certification class="d-flex justify-content-between mt-3">
            <a href="products.php" class="btn btn-custom">Lihat Produk</a>
            <a href="logout.php" class="btn btn-custom">Logout</a>
        </div>
    </div>
</body>
</html>
