<?php
session_start();

// Hanya admin yang bisa mengakses
if (!isset($_SESSION['user_category']) || $_SESSION['user_category'] !== 'admin_system') {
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

// Approve / Reject Vendor
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    if ($_GET['action'] == 'approve') {
        mysqli_query($koneksi, "UPDATE users SET user_isverified = 1 WHERE id = $id AND user_category = 'vendor'");
    } elseif ($_GET['action'] == 'reject') {
        mysqli_query($koneksi, "DELETE FROM users WHERE id = $id AND user_category = 'vendor'");
    }
    header("Location: admin_dashboard.php");
    exit();
}

// Tambah kategori
if (isset($_POST['add_category'])) {
    $name = mysqli_real_escape_string($koneksi, $_POST['category_name']);
    mysqli_query($koneksi, "INSERT INTO categories (name) VALUES ('$name')");
}

// Update kategori
if (isset($_POST['update_category'])) {
    $id = intval($_POST['category_id']);
    $name = mysqli_real_escape_string($koneksi, $_POST['category_name']);
    mysqli_query($koneksi, "UPDATE categories SET name = '$name' WHERE id = $id");
}

// Hapus kategori
if (isset($_GET['delete_category'])) {
    $id = intval($_GET['delete_category']);
    mysqli_query($koneksi, "DELETE FROM categories WHERE id = $id");
}

// Ambil daftar vendor belum diverifikasi
$pending_vendors = mysqli_query($koneksi, "SELECT * FROM users WHERE user_category='vendor' AND user_isverified = 0");
if (!$pending_vendors) {
    die("Query error pada pending_vendors: " . mysqli_error($koneksi));
}

// Ambil daftar kategori
$categories = mysqli_query($koneksi, "SELECT * FROM categories");
if (!$categories) {
    die("Query error pada categories: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #FFFBDE;
            padding: 20px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            background: white;
        }
        th, td {
            padding: 10px;
            border: 1px solid #91C8E4;
            text-align: center;
        }
        th {
            background-color: #749BC2;
            color: white;
        }
        h2, h3 {
            text-align: center;
            color: #4682A9;
        }
        input[type="text"] {
            padding: 5px;
            width: 80%;
            border: 1px solid #91C8E4;
            border-radius: 4px;
        }
        button, a.button {
            background-color: #4682A9;
            color: white;
            padding: 6px 12px;
            margin: 5px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }
        button:hover, a.button:hover {
            background-color: #749BC2;
        }
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logout-btn {
            background-color: #4682A9;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }
        .logout-btn:hover {
            background-color: #749BC2;
        }
    </style>
</head>
<body>
    <div class="top-bar">
        <h2>Dashboard Admin - OSS Alat Kesehatan</h2>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <!-- Approve / Reject Vendor -->
    <h3>Vendor Belum Diverifikasi</h3>
    <?php if (mysqli_num_rows($pending_vendors) > 0) { ?>
        <table>
            <tr>
                <th>ID</th><th>Username</th><th>Email</th><th>Aksi</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($pending_vendors)) { ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['username']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td>
                        <a class="button" href="?action=approve&id=<?= $row['id'] ?>">Approve</a>
                        <a class="button" href="?action=reject&id=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin tolak vendor ini?')">Reject</a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    <?php } else { ?>
        <p style="text-align:center;">Tidak ada vendor yang perlu diverifikasi saat ini.</p>
    <?php } ?>

    <hr>

    <!-- CRUD Kategori -->
    <h3>Kelola Kategori Produk</h3>
    <form method="POST" style="text-align:center;">
        <input type="text" name="category_name" placeholder="Nama Kategori Baru" required>
        <button type="submit" name="add_category">Tambah Kategori</button>
    </form>

    <br>

    <?php if (mysqli_num_rows($categories) > 0) { ?>
        <table>
            <tr>
                <th>ID</th><th>Nama Kategori</th><th>Aksi</th>
            </tr>
            <?php while ($cat = mysqli_fetch_assoc($categories)) { ?>
                <tr>
                    <form method="POST">
                        <td>
                            <?= htmlspecialchars($cat['id']) ?>
                            <input type="hidden" name="category_id" value="<?= $cat['id'] ?>">
                        </td>
                        <td>
                            <input type="text" name="category_name" value="<?= htmlspecialchars($cat['name']) ?>" required>
                        </td>
                        <td>
                            <button type="submit" name="update_category">Update</button>
                            <a class="button" href="?delete_category=<?= $cat['id'] ?>" onclick="return confirm('Hapus kategori ini?')">Hapus</a>
                        </td>
                    </form>
                </tr>
            <?php } ?>
        </table>
    <?php } else { ?>
        <p style="text-align:center;">Belum ada kategori yang terdaftar.</p>
    <?php } ?>
</body>
</html>
