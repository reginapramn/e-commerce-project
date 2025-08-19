<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

$target_dir = "uploads/";
$max_file_size = 2 * 1024 * 1024; // 2MB

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['image'])) {
    $file = $_FILES['image'];
    $file_name = basename($file['name']);
    $target_file = $target_dir . time() . '_' . $file_name;
    $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    if (!in_array($file_type, ['jpg', 'jpeg', 'png'])) {
        echo "<p class='error'>❌ File harus JPG, JPEG, atau PNG.</p>";
        exit();
    }

    if ($file['size'] > $max_file_size) {
        echo "<p class='error'>❌ File terlalu besar. Maksimal 2MB.</p>";
        exit();
    }

    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        echo "<p class='success'>✅ Upload berhasil. File tersimpan di: <a href='$target_file' target='_blank'>$target_file</a></p>";
    } else {
        echo "<p class='error'>❌ Upload gagal.</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload Gambar Produk</title>
    <style>
        body {
            background-color: #FFFBDE;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .upload-box {
            background-color: #fff;
            border-radius: 40px;
            padding: 30px 40px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            width: 600px;
        }

        h2 {
            color: #4682A9;
            font-weight: bold;
            margin-bottom: 10px;
        }

        label {
            font-weight: bold;
            color: #333;
            font-size: 14px;
        }

        .file-box {
            border: 1px solid #4682A9;
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            background-color: #91C8E4;
            color: #fff;
        }

        .file-box input[type="file"] {
            margin-top: 10px;
            color: #fff;
        }

        .actions {
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 20px;
        }

        .row-flex {
            display: flex;
            gap: 30px;
        }

        .btn {
            padding: 10px 25px;
            border-radius: 12px;
            font-weight: bold;
            border: 1px solid #4682A9;
            background-color: #749BC2;
            color: #fff;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            cursor: pointer;
        }

        .btn:hover {
            background-color: #4682A9;
        }

        .error {
            color: red;
            margin-top: 15px;
            font-weight: bold;
        }

        .success {
            color: green;
            margin-top: 15px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="upload-box">
        <h2>🖼️ Upload Gambar Produk</h2>
        <p style="font-size: 12px; color: #333;">Pilih Gambar (JPG/JPEG/PNG, Max 2MB):</p>

        <form method="POST" enctype="multipart/form-data">
            <div class="row-flex">
                <div class="file-box" style="flex:1">
                    <label>Choose File</label><br>
                    <input type="file" name="image" required>
                </div>

                <div class="actions" style="flex:1">
                    <button type="submit" class="btn btn-success">📤 Upload</button>
                    <a href="../vendor_dashboard.php" class="btn btn-secondary">⬅️ Kembali</a>
                </div>
            </div>
        </form>
    </div>
</body>
</html>
