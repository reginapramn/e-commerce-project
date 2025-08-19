<?php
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

$errors = [];
$success = "";

// Proses registrasi
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);
    $retype_password = mysqli_real_escape_string($koneksi, $_POST['retype_password']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $date_of_birth = mysqli_real_escape_string($koneksi, $_POST['date_of_birth']);
    $gender = mysqli_real_escape_string($koneksi, $_POST['gender']);
    $address = mysqli_real_escape_string($koneksi, $_POST['address']);
    $city = mysqli_real_escape_string($koneksi, $_POST['city']);
    $contact_no = mysqli_real_escape_string($koneksi, $_POST['contact_no']);
    $paypal_id = mysqli_real_escape_string($koneksi, $_POST['paypal_id']);
    $user_category = mysqli_real_escape_string($koneksi, $_POST['user_category']);

    if ($password !== $retype_password) {
        $errors[] = "Password dan Retype Password tidak sama.";
    }

    $cek_username = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($cek_username) > 0) {
        $errors[] = "Username sudah terdaftar.";
    }

    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $isverified = ($user_category == 'vendor') ? 0 : 1;

        $sql = "INSERT INTO users (
                    username, password, email, date_of_birth, gender,
                    address, city, contact_no, paypal_id, user_category, user_isverified
                ) VALUES (
                    '$username', '$hashed_password', '$email', '$date_of_birth', '$gender',
                    '$address', '$city', '$contact_no', '$paypal_id', '$user_category', $isverified
                )";

        if (mysqli_query($koneksi, $sql)) {
            $success = ($user_category == 'vendor') 
                ? "Registrasi berhasil! Akun Anda akan ditinjau admin."
                : "Registrasi berhasil! Silakan login.";
        } else {
            $errors[] = "Gagal registrasi: " . mysqli_error($koneksi);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - Toko Alat Kesehatan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #FFFBDE;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px;
        }

        .form-container {
            background-color: #91C8E4;
            border-radius: 10px;
            padding: 30px 40px;
            width: 100%;
            max-width: 900px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .logo {
        text-align: center;
        margin-bottom: 20px;
        }

        .logo img {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 50%;
        border: 2px solid #4682A9; /* opsional, biar lebih cantik */
        }


        h2 {
            text-align: center;
            color: #fff;
        }

        form {
        display: flex;
        flex-wrap: wrap;
        gap: 40px; /* Tambahkan jarak antar kolom */
        justify-content: space-between;
        }


        .left, .right {
            flex: 1;
            min-width: 300px;
            padding: 0 10px; /* Tambahkan padding kanan-kiri */
            box-sizing: border-box;
        }

        label {
            display: block;
            margin-top: 10px;
            color: #fff;
            font-weight: bold;
        }

        input[type="text"],
        input[type="password"],
        input[type="email"],
        input[type="date"],
        select,
        textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: none;
            border-radius: 5px;
            background-color: #749BC2;
            color: #fff;
        }

        textarea {
            resize: vertical;
            height: 60px;
        }

        .radio-group {
            display: flex;
            gap: 20px;
            margin-top: 5px;
        }

        .radio-group label {
            font-weight: normal;
        }

        .buttons {
            margin-top: 20px;
            text-align: center;
            width: 100%;
        }

        button {
            padding: 10px 20px;
            margin: 5px;
            background-color: #4682A9;
            border: none;
            color: #fff;
            font-weight: bold;
            border-radius: 5px;
            cursor: pointer;
        }

        .back-link {
            margin-top: 15px;
            text-align: center;
        }

        .back-link a {
            color: #fff;
            text-decoration: none;
            font-weight: bold;
        }

        ul, .success-message {
            text-align: center;
            margin-top: 15px;
        }

        ul {
            color: red;
            list-style-type: none;
            padding: 0;
        }

        .success-message {
            color: green;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <div class="logo">
            <img src="picture/logo.jpeg" alt="Logo OSS">
        </div>

        <h2>Form Registrasi</h2>

        <?php if (!empty($errors)): ?>
            <ul>
                <?php foreach ($errors as $e): ?>
                    <li><?= $e ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <?php if ($success): ?>
            <p class="success-message"><?= $success ?></p>
        <?php endif; ?>

        <form method="POST">
            <div class="left">
                <label>Username:</label>
                <input type="text" name="username" required>

                <label>Password:</label>
                <input type="password" name="password" required>

                <label>Retype Password:</label>
                <input type="password" name="retype_password" required>

                <label>Email:</label>
                <input type="email" name="email" required>

                <label>Date of Birth:</label>
                <input type="date" name="date_of_birth" required>

                <label>Gender:</label>
                <div class="radio-group">
                    <label><input type="radio" name="gender" value="Male" required> Male</label>
                    <label><input type="radio" name="gender" value="Female" required> Female</label>
                </div>
            </div>

            <div class="right">
                <label>Address:</label>
                <textarea name="address" required></textarea>

                <label>City:</label>
                <input type="text" name="city" required>

                <label>Contact No:</label>
                <input type="text" name="contact_no" required>

                <label>Paypal ID:</label>
                <input type="text" name="paypal_id" required>

                <label>Daftar Sebagai:</label>
                <select name="user_category" required>
                    <option value="customer">Customer</option>
                    <option value="vendor">Vendor</option>
                </select>
            </div>

            <div class="buttons">
                <button type="submit">Submit</button>
                <button type="reset">Clear</button>
            </div>
        </form>

        <div class="back-link">
            <a href="index.php">Kembali ke Login</a>
        </div>
    </div>
</body>
</html>
