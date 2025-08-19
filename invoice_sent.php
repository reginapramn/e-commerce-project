<?php
session_start();
$success_msg = isset($_SESSION['success']) ? $_SESSION['success'] : 'Invoice berhasil dikirim ke email Anda.';
$error_msg = isset($_SESSION['error']) ? $_SESSION['error'] : '';
$invoice_file = isset($_SESSION['invoice_file']) ? $_SESSION['invoice_file'] : '';

unset($_SESSION['success'], $_SESSION['error'], $_SESSION['invoice_file']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Invoice Terkirim</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #FFFBDE;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: white;
            border-radius: 30px;
            padding: 30px;
            width: 90%;
            max-width: 400px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            text-align: center;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .header-title {
            font-weight: bold;
            font-size: 18px;
            color: #4682A9;
        }
        .btn-nav {
            background-color: #91C8E4;
            border: none;
            border-radius: 10px;
            padding: 5px 10px;
            cursor: pointer;
            font-weight: bold;
            color: #fff;
        }
        .message {
            background-color: #e0f7df;
            border: 2px solid #4caf50;
            border-radius: 10px;
            padding: 10px;
            margin-bottom: 20px;
            color: #2e7d32;
        }
        .link-box {
            background-color: #f0f0f0;
            border: 2px solid #749BC2;
            border-radius: 15px;
            padding: 20px;
            display: inline-block;
        }
        .link-box a {
            text-decoration: none;
            color: #4682A9;
            font-weight: bold;
        }
        .header img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 50%;
        }

         /* Tombol Kembali ke Dashboard */
        .btn-back {
            display: block;
            background: #FFFBDE;
            color: #222;
            border: 2.5px solid #749BC2;
            border-radius: 14px;
            font-weight: bold;
            padding: 13px 0;
            width: 220px;
            margin: 0 auto 32px auto;
            font-size: 15px;
            box-shadow: 0 2px 6px rgba(116,155,194,0.06);
            transition: background 0.2s, color 0.2s, border-color 0.2s;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
        }
        .btn-back:hover {
            background: #91C8E4;
            color: #fff;
            border-color: #4682A9;
        }
         @media (max-width: 480px) {
            .container {
                border-radius: 20px;
                padding: 0;
            }
            .header-outer {
                border-radius: 20px 20px 16px 16px;
            }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <!-- <button class="btn-nav" onclick="window.history.back()">K</button>
            <div class="header-title">INVOICE</div>
            <div class="btn-nav">LOGO</div> -->
            <img src="picture/keranjang_logo.jpeg" alt="Logo">
            <h3>INVOICE</h3>
            <img src="picture/logo.jpeg" alt="Logo">
        </div>

        <?php if ($success_msg): ?>
            <div class="message">✅ <?php echo $success_msg; ?></div>
        <?php endif; ?>
        <?php if ($error_msg): ?>
            <div class="message" style="background-color:#fdecea; border-color:#f44336; color:#c62828;">❌ <?php echo $error_msg; ?></div>
        <?php endif; ?>

        <?php if ($invoice_file): ?>
            <div class="link-box">
                <a href="invoice_view.php?file=<?php echo urlencode($invoice_file); ?>" target="_blank">
                    🧾 Klik di sini untuk melihat / mendownload Invoice Anda
                </a>
            </div>
        <?php else: ?>
            <p>Invoice tidak tersedia.</p>
        <?php endif; ?>

         <!-- Tombol Kembali ke Dashboard -->
        <a href="dashboard.php" class="btn-back">Kembali ke Dashboard</a>
    </div>
</body>
</html>