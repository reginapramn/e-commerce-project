<?php
session_start();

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

$error = "";

// Proses login
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($koneksi, $query);

    if ($result && mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {
            if ($user['user_category'] === 'vendor' && !$user['user_isverified']) {
                $error = "Akun vendor Anda belum disetujui admin.";
            } else {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['user_category'] = $user['user_category'];

                if ($user['user_category'] == 'admin_system') {
                    header("Location: admin_dashboard.php");
                } elseif ($user['user_category'] == 'vendor') {
                    header("Location: vendor_dashboard.php");
                } else {
                    header("Location: dashboard.php");
                }
                exit();
            }
        } else {
            $error = "Password salah.";
        }
    } else {
        $error = "Username tidak ditemukan.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login OSS - Toko Alat Kesehatan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #FFFBDE;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-container {
            background-color: #91C8E4;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            text-align: center;
            width: 100%;
            max-width: 400px;
        }

        .logo {
         margin-bottom: 20px;
        }

        .logo img {
        max-width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 50%;
        border: 2px solid #4682A9; /* tambahkan border */
        }


        h2 {
            margin-bottom: 20px;
            color: #fff;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: none;
            border-radius: 5px;
            background-color: #749BC2;
            color: #fff;
        }

        input::placeholder {
            color: #e5e5e5;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #4682A9;
            color: white;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            margin-top: 10px;
            cursor: pointer;
        }

        button:hover {
            background-color: #3b6f8c;
        }

        .register-link {
            margin-top: 18px;
        }

        .register-link a {
            text-decoration: none;
            color: #fff;
            font-weight: bold;
            background-color: #749BC2;
            padding: 6px 12px;
            border-radius: 4px;
        }

        .register-link a:hover {
            background-color: #5d81a3;
        }

        .error {
            color: #ff0000;
            margin-top: 15px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo">
            <img src="picture/logo.jpeg" alt="Logo OSS" />
        </div>

        <h2>Login OSS</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">LOGIN</button>
        </form>

        <div class="register-link">
            <p>Belum punya akun? <a href="register.php">REGISTER</a></p>
        </div>

        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
    </div>
</body>
</html>
