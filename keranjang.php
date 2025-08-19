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

if (isset($_POST['buy'])) {
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
    header("Location: keranjang.php");
    exit();
}

if (isset($_GET['remove'])) {
    $remove_id = intval($_GET['remove']);
    unset($_SESSION['cart'][$remove_id]);
    header("Location: keranjang.php");
    exit();
}

$cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$products = [];
if (!empty($cart_items)) {
    $ids = implode(",", array_keys($cart_items));
    $result = mysqli_query($koneksi, "SELECT * FROM products WHERE id IN ($ids)");
    while ($row = mysqli_fetch_assoc($result)) {
        $products[] = $row;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Keranjang Belanja</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #FFFBDE;
            font-family: 'Segoe UI', sans-serif;
            padding: 20px;
        }
        .container-box {
            max-width: 600px;
            background-color: #fff;
            border-radius: 30px;
            padding: 20px;
            margin: auto;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 15px;
        }
        .header img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 50%;
        }
        h3 {
            color: #4682A9;
            font-weight: bold;
            text-align: center;
            margin-bottom: 15px;
        }
        .btn-custom {
            background-color: #749BC2;
            color: white;
            border: none;
            border-radius: 10px;
            width: 32%;
        }
        .btn-custom:hover {
            background-color: #4682A9;
        }
        table {
            width: 100%;
            background-color: #ffffff;
            border-radius: 15px;
            overflow: hidden;
        }
        th, td {
            padding: 10px;
            text-align: center;
            vertical-align: middle;
        }
        th {
            background-color: #91C8E4;
            color: white;
        }
        tr:not(:last-child) {
            border-bottom: 1px solid #ddd;
        }
        .btn-remove {
            background-color: #FF6B6B;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 5px 10px;
        }
        .btn-remove:hover {
            opacity: 0.85;
        }
        .checkout-btn {
            background-color: #749BC2;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            margin-top: 10px;
        }
        .checkout-btn:hover {
            background-color: #4682A9;
        }
    </style>
</head>
<body>
    <div class="container-box">
        <div class="header">
            <img src="picture/keranjang_logo.jpeg" alt="Logo">
            <h3>Keranjang Belanja</h3>
            <img src="picture/logo.jpeg" alt="Logo">
        </div>
        <div class="d-flex justify-content-between mb-3">
            <a href="products.php" class="btn btn-custom">Kembali ke Produk</a>
            <a href="dashboard.php" class="btn btn-custom">Dashboard</a>
            <a href="logout.php" class="btn btn-custom">Logout</a>
        </div>

        <?php if (empty($products)) { ?>
            <p class="text-center">Keranjang masih kosong.</p>
        <?php } else { ?>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $total = 0;
                foreach ($products as $product) {
                    $id = $product['id'];
                    $name = $product['name'];
                    $price = $product['price'];
                    $qty = $cart_items[$id];
                    $subtotal = $price * $qty;
                    $total += $subtotal;
                ?>
                    <tr>
                        <td><?php echo htmlspecialchars($name); ?></td>
                        <td>Rp. <?php echo number_format($price, 0, ',', '.'); ?></td>
                        <td><?php echo $qty; ?></td>
                        <td>Rp. <?php echo number_format($subtotal, 0, ',', '.'); ?></td>
                        <td><a href="keranjang.php?remove=<?php echo $id; ?>" class="btn btn-remove">Hapus</a></td>
                    </tr>
                <?php } ?>
                    <tr>
                        <td colspan="3" class="text-end"><strong>Total</strong></td>
                        <td colspan="2"><strong>Rp. <?php echo number_format($total, 0, ',', '.'); ?></strong></td>
                    </tr>
                </tbody>
            </table>
            <div class="text-end">
                <a href="checkout.php" class="checkout-btn">Checkout</a>
            </div>
        <?php } ?>
    </div>
</body>
</html>
