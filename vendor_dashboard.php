<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$vendor_id = $_SESSION['user_id'];
$products = mysqli_query($koneksi, "SELECT * FROM products WHERE vendor_id = '$vendor_id'");
$orders = mysqli_query($koneksi, "
    SELECT o.*, u.username
    FROM orders o
    JOIN users u ON o.user_id = u.id
    WHERE o.id IN (
        SELECT DISTINCT oi.order_id
        FROM order_items oi
        JOIN products p ON oi.product_id = p.id
        WHERE p.vendor_id = '$vendor_id'
    )
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Vendor Dashboard - OSS Toko</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #FFFBDE;
            font-family: 'Segoe UI', sans-serif;
        }
        .header {
            background-color: #91C8E4;
            border-radius: 20px 20px 0 0;
            padding: 20px;
            color: #333;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .card-section {
            background-color: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        h4 {
            color: #4682A9;
        }
        .btn-custom {
            background-color: #749BC2;
            color: white;
            border: none;
        }
        .btn-custom:hover {
            background-color: #4682A9;
        }
        .logout-btn {
            background-color: #4682A9;
            color: white;
            border: none;
        }
        .logout-btn:hover {
            background-color: #749BC2;
        }
    </style>
</head>
<body class="container py-4">
    <div class="header">
        <div>
            <h4>📋 Dashboard Vendor</h4>
            <p>Selamat datang, <?php echo $_SESSION['username']; ?></p>
        </div>
        <div>
            <a href="logout.php" class="btn logout-btn">Logout</a>
        </div>
    </div>

    <div class="card-section">
        <h4>📦 Produk Anda</h4>
        <a href="add_product.php" class="btn btn-custom mb-3">+ Tambah Produk Baru</a>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Nama Produk</th>
                        <th>Kode</th>
                        <th>Harga</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Gambar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($p = mysqli_fetch_assoc($products)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($p['name']); ?></td>
                            <td><?php echo htmlspecialchars($p['code']); ?></td>
                            <td>Rp<?php echo number_format($p['price']); ?></td>
                            <td><?php echo htmlspecialchars($p['category']); ?></td>
                            <td><?php echo $p['stock']; ?></td>
                            <td><img src="<?php echo $p['image_url']; ?>" width="50"></td>
                            <td>
                                <a href="edit_product.php?id=<?php echo $p['id']; ?>" class="btn btn-primary btn-sm">✏️ Edit</a>
                                <a href="delete_product.php?id=<?php echo $p['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus produk ini?')">🗑️ Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card-section">
        <h4>🧾 Pesanan Masuk</h4>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Nama Pemesan</th>
                        <th>Total</th>
                        <th>Alamat Pengiriman</th>
                        <th>Metode Pembayaran</th>
                        <th>Tanggal Pesanan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($o = mysqli_fetch_assoc($orders)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($o['username']); ?></td>
                            <td>Rp<?php echo number_format($o['total_amount']); ?></td>
                            <td><?php echo htmlspecialchars($o['shipping_address']); ?></td>
                            <td><?php echo htmlspecialchars($o['payment_method']); ?></td>
                            <td><?php echo $o['order_date']; ?></td>
                            <td>
                                <a href="cetak_invoice.php?order_id=<?php echo $o['id']; ?>" class="btn btn-secondary btn-sm" target="_blank">🖨️ Cetak Invoice</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card-section">
        <h4>📊 Rekap Transaksi</h4>
        <div class="text-end">
            <a href="laporan_vendor.php" class="btn btn-custom">📥 Download Rekap Transaksi PDF</a>
        </div>
    </div>
</body>
</html>
