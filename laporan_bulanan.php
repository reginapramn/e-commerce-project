<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Ambil filter dari form
$start_month = isset($_GET['start_month']) ? $_GET['start_month'] : '';
$end_month = isset($_GET['end_month']) ? $_GET['end_month'] : '';

$filter_sql = "";
if ($start_month && $end_month) {
    $filter_sql = "AND invoice_date BETWEEN '$start_month-01' AND LAST_DAY('$end_month-01')";
} elseif ($start_month) {
    $filter_sql = "AND DATE_FORMAT(invoice_date, '%Y-%m') = '$start_month'";
}

// Query rekap milik user login dengan filter
$query = mysqli_query($koneksi, "
    SELECT 
        YEAR(invoice_date) AS tahun,
        MONTH(invoice_date) AS bulan,
        COUNT(*) AS jumlah_invoice,
        SUM(total_amount) AS total_transaksi
    FROM 
        invoices
    WHERE
        user_id = '$user_id'
        $filter_sql
    GROUP BY 
        YEAR(invoice_date),
        MONTH(invoice_date)
    ORDER BY 
        tahun DESC, bulan DESC
");

// Siapkan data Chart.js
$labels = [];
$jumlah_invoice = [];
$total_transaksi = [];

while ($row = mysqli_fetch_assoc($query)) {
    $labels[] = $row['tahun'] . '-' . str_pad($row['bulan'], 2, '0', STR_PAD_LEFT);
    $jumlah_invoice[] = $row['jumlah_invoice'];
    $total_transaksi[] = $row['total_transaksi'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Bulanan Transaksi Anda</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">
    <h2>Laporan Bulanan Transaksi Anda</h2>

    <!-- Form Filter Bulan -->
    <form method="GET" class="row g-3 align-items-center mb-4">
        <div class="col-auto">
            <label for="start_month" class="form-label">Bulan Awal:</label>
            <input type="month" id="start_month" name="start_month" class="form-control"
                value="<?php echo htmlspecialchars($start_month); ?>">
        </div>
        <div class="col-auto">
            <label for="end_month" class="form-label">Bulan Akhir:</label>
            <input type="month" id="end_month" name="end_month" class="form-control"
                value="<?php echo htmlspecialchars($end_month); ?>">
        </div>
        <div class="col-auto mt-4">
            <button type="submit" class="btn btn-primary">🔍 Tampilkan Laporan</button>
        </div>
    </form>

    <canvas id="laporanChart" height="100"></canvas>
    <script>
        const ctx = document.getElementById('laporanChart').getContext('2d');
        const laporanChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($labels); ?>,
                datasets: [
                    {
                        label: 'Jumlah Invoice',
                        data: <?php echo json_encode($jumlah_invoice); ?>,
                        backgroundColor: 'rgba(54, 162, 235, 0.5)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Total Transaksi (Rp)',
                        data: <?php echo json_encode($total_transaksi); ?>,
                        backgroundColor: 'rgba(255, 99, 132, 0.5)',
                        borderColor: 'rgba(255, 99, 132, 1)',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
    <br>
    <a href="cetak_laporan_pdf.php<?php echo ($start_month ? '?start_month='.$start_month.'&end_month='.$end_month : ''); ?>" class="btn btn-primary">📥 Download Laporan PDF</a>
</body>
</html>
