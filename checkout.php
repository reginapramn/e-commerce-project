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

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
if (empty($cart)) {
    echo "Keranjang kosong. <a href='products.php'>Kembali belanja</a>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $shipping_address = mysqli_real_escape_string($koneksi, $_POST['shipping_address']);
    $payment_method = mysqli_real_escape_string($koneksi, $_POST['payment_method']);
    $user_id = $_SESSION['user_id'];
    $total_amount = 0;

    $ids = implode(",", array_keys($cart));
    $result = mysqli_query($koneksi, "SELECT * FROM products WHERE id IN ($ids)");
    while ($row = mysqli_fetch_assoc($result)) {
        $total_amount += $row['price'] * $cart[$row['id']];
    }

    $query = "INSERT INTO orders (user_id, total_amount, shipping_address, payment_method) VALUES ('$user_id', '$total_amount', '$shipping_address', '$payment_method')";
    mysqli_query($koneksi, $query);
    $order_id = mysqli_insert_id($koneksi);

    mysqli_data_seek($result, 0);
    while ($row = mysqli_fetch_assoc($result)) {
        $pid = $row['id'];
        $qty = $cart[$pid];
        $price = $row['price'];
        mysqli_query($koneksi, "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES ('$order_id', '$pid', '$qty', '$price')");
    }

    unset($_SESSION['cart']);
    header("Location: invoice.php?order_id=$order_id");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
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
            margin-bottom: 20px;
        }
        .header img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 50%;
        }
        h3 {
            color: #4682A9;
            font-weight: bold;
            text-align: center;
        }
        label {
            font-weight: 600;
            color: #4682A9;
            margin-top: 10px;
        }
        textarea, select {
            width: 100%;
            border-radius: 10px;
            border: 1px solid #ccc;
            padding: 10px;
            margin-top: 5px;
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
        .checkout-btn {
            background-color: #749BC2;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            margin-top: 20px;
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
            <h3>Checkout</h3>
            <img src="picture/logo.jpeg" alt="Logo">
        </div>
        <div class="d-flex justify-content-between mb-3">
            <a href="products.php" class="btn btn-custom">Kembali</a>
            <a href="dashboard.php" class="btn btn-custom">Dashboard</a>
            <a href="logout.php" class="btn btn-custom">Logout</a>
        </div>
        <form method="POST">
            <label>Alamat Pengiriman:</label>
            <textarea name="shipping_address" rows="4" required></textarea>

            <label>Metode Pembayaran:</label>
            <select name="payment_method" required>
                <option value="COD">Cash on Delivery</option>
                <option value="Transfer">Transfer Bank</option>
                <option value="Paypal">Paypal</option>
            </select>

            <div class="text-center">
                <button type="submit" class="checkout-btn">Proses Checkout</button>
            </div>
        </form>
    </div>
</body>
</html>
