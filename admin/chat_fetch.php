<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../admin_login.html");
    exit();
}

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "project";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$query        = "SELECT product_name, SUM(total_price) AS total_sales FROM orders GROUP BY product_name";
$result       = $conn->query($query);
$product_names = [];
$total_sales  = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $product_names[] = $row['product_name'];
        $total_sales[]   = $row['total_sales'];
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Chart — Admin</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Segoe UI',Arial,sans-serif;background:#f1f5f9;min-height:100vh}
        nav{background:#1e293b;padding:14px 28px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:50}
        .brand{color:#fff;font-weight:900;font-size:17px;letter-spacing:1px;text-decoration:none}
        .brand span{color:#60a5fa;font-weight:400;font-size:13px;margin-left:4px}
        nav a{color:#94a3b8;font-size:13px;text-decoration:none;margin-left:18px;transition:color .2s}
        nav a:hover{color:#fff}
        .logout{background:#ef4444;color:#fff!important;padding:7px 16px;border-radius:7px;font-size:12px;font-weight:700}
        .wrap{max-width:900px;margin:36px auto;padding:0 24px}
        .page-head{margin-bottom:22px}
        .page-head h1{font-size:22px;font-weight:800;color:#1e293b}
        .page-head p{font-size:13px;color:#64748b;margin-top:4px}
        .card{background:#fff;border-radius:10px;box-shadow:0 1px 6px rgba(0,0,0,.08);padding:30px 28px}
        .no-data{text-align:center;padding:48px;color:#94a3b8;font-size:15px}
        canvas{max-height:420px}
    </style>
</head>
<body>

<nav>
    <a href="../admin.php" class="brand">WHOLESALER <span>Admin</span></a>
    <div>
        <a href="view_products.php">Products</a>
        <a href="view_orders.php">Orders</a>
        <a href="view_customer_orders.php">Customers</a>
        <a href="chat_fetch.php">Sales Chart</a>
        <a href="order.php">Place Order</a>
        <a href="../logout.php" class="logout">Logout</a>
    </div>
</nav>

<div class="wrap">
    <div class="page-head">
        <h1>Sales Chart</h1>
        <p>Total revenue grouped by product</p>
    </div>
    <div class="card">
        <?php if (empty($product_names)): ?>
            <div class="no-data">No sales data available yet.</div>
        <?php else: ?>
            <canvas id="salesBarChart"></canvas>
        <?php endif; ?>
    </div>
</div>

<script>
    var productNames = <?php echo json_encode($product_names, JSON_UNESCAPED_UNICODE); ?>;
    var totalSales   = <?php echo json_encode($total_sales); ?>;

    if (productNames.length > 0) {
        var ctx = document.getElementById('salesBarChart').getContext('2d');
        var salesBarChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: productNames,
                datasets: [{
                    label: 'Total Sales (Rs. )',
                    data: totalSales,
                    backgroundColor: [
                        '#3b82f6','#10b981','#f59e0b','#ef4444','#8b5cf6',
                        '#06b6d4','#ec4899','#14b8a6','#f97316','#6366f1',
                        '#84cc16','#a78bfa'
                    ],
                    borderColor: '#fff',
                    borderWidth: 2,
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(item) {
                                return ' Rs. ' + parseFloat(item.raw).toFixed(2);
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(val) { return 'Rs. ' + val; }
                        },
                        grid: { color: '#f1f5f9' }
                    },
                    x: { grid: { display: false } }
                }
            }
        });
    }
</script>

</body>
</html>
