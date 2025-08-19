<?php
session_start();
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


mysqli_set_charset($koneksi, "utf8");

// Ambil semua produk
$produk = mysqli_query($koneksi, "SELECT * FROM products");
if (!$produk) {
    die("Query error: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Produk - Toko Alat Kesehatan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #FFFBDE;
            font-family: 'Segoe UI', sans-serif;
            padding: 20px;
        }
        header {
            text-align: center;
            margin-bottom: 20px;
        }
        header img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 50%;
        }
        header h2 {
            color: #4682A9;
            margin-top: 10px;
        }
        .container-flex {
            display: flex;
            gap: 20px;
        }
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            flex: 3;
        }
        .product-card {
            background-color: #ffffff;
            border-radius: 12px;
            padding: 10px;
            text-align: center;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        .product-card img {
            width: 100%;
            height: 100px;
            object-fit: contain;
            margin-bottom: 5px;
        }
        .product-card h5 {
            color: #4682A9;
            font-size: 16px;
            margin: 5px 0;
        }
        .btn-view {
            background-color: #91C8E4;
            color: white;
            border: none;
            padding: 5px 10px;
            font-size: 14px;
            border-radius: 5px;
        }
        .btn-buy {
            background-color: #749BC2;
            color: white;
            border: none;
            padding: 5px 10px;
            font-size: 14px;
            border-radius: 5px;
            margin-left: 5px;
        }
        .btn-view:hover, .btn-buy:hover {
            opacity: 0.85;
        }
        .sidebar {
            background-color: #ffffff;
            border-radius: 12px;
            padding: 15px;
            flex: 1;
            height: fit-content;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        .sidebar h4 {
            color: #4682A9;
            text-align: center;
            margin-bottom: 15px;
        }
        .sidebar ul {
            list-style: none;
            padding: 0;
        }
        .sidebar ul li {
            background-color: #91C8E4;
            color: white;
            padding: 6px 10px;
            border-radius: 5px;
            margin-bottom: 5px;
            text-align: center;
        }
    </style>
</head>
<body>
    <header>
        <img src="picture/logo.jpeg" alt="Logo">
        <h2>Product Page</h2>
    </header>
    <div class="container-flex">
        <div class="product-grid">
            <?php while ($row = mysqli_fetch_assoc($produk)): ?>
            <div class="product-card">
                <?php if (!empty($row['image_url'])): ?>
                    <img src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                <?php else: ?>
                    <div style="height: 100px; background-color: #eee;"></div>
                <?php endif; ?>
                <h5><?php echo htmlspecialchars($row['name']); ?></h5>
                <p>Rp. <?php echo number_format($row['price'], 0, ',', '.'); ?></p>
                <div>
                    <a href="view_product.php?id=<?php echo $row['id']; ?>" class="btn btn-view">View</a>
                    <form method="POST" action="keranjang.php" style="display:inline;">
                        <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" name="buy" class="btn btn-buy">Buy</button>
                    </form>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <div class="sidebar">
            <h4>Product Category</h4>
            <ul>
                <?php
                $kategori_query = mysqli_query($koneksi, "SELECT DISTINCT category FROM products");
                while ($kategori = mysqli_fetch_assoc($kategori_query)):
                ?>
                    <li><?php echo htmlspecialchars($kategori['category']); ?></li>
                <?php endwhile; ?>
            </ul>
        </div>
    </div>
</body>
</html>