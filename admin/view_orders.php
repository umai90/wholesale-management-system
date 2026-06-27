<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../admin_login.html");
    exit();
}

$conn = new mysqli("localhost", "root", "", "project");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql    = "SELECT id, order_date, total_price, quantity, customer_name, email, phone, address, product_name
           FROM orders ORDER BY order_date DESC";
$result = $conn->query($sql);
$rows   = [];
while ($row = $result->fetch_assoc()) {
    $rows[] = $row;
}
$conn->close();

// Stats
$total_orders    = count($rows);
$total_revenue   = array_sum(array_column($rows, 'total_price'));
$unique_customers = count(array_unique(array_column($rows, 'email')));
$total_qty       = array_sum(array_column($rows, 'quantity'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders — Admin</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Segoe UI',Arial,sans-serif;background:#f1f5f9;min-height:100vh}
        nav{background:#1e293b;padding:14px 28px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:50}
        .brand{color:#fff;font-weight:900;font-size:17px;letter-spacing:1px;text-decoration:none}
        .brand span{color:#60a5fa;font-weight:400;font-size:13px;margin-left:4px}
        nav a{color:#94a3b8;font-size:13px;text-decoration:none;margin-left:18px;transition:color .2s}
        nav a:hover{color:#fff}
        .logout{background:#ef4444;color:#fff!important;padding:7px 16px;border-radius:7px;font-size:12px;font-weight:700}
        .logout:hover{background:#dc2626!important}
        .wrap{max-width:1300px;margin:32px auto;padding:0 24px}

        /* Stats */
        .stats{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px}
        @media(max-width:900px){.stats{grid-template-columns:repeat(2,1fr)}}
        @media(max-width:480px){.stats{grid-template-columns:1fr}}
        .stat-card{background:#fff;border-radius:10px;padding:18px 22px;box-shadow:0 1px 6px rgba(0,0,0,.07);display:flex;align-items:center;gap:14px}
        .stat-icon{width:44px;height:44px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0}
        .stat-icon.blue{background:#dbeafe}
        .stat-icon.green{background:#dcfce7}
        .stat-icon.purple{background:#ede9fe}
        .stat-icon.orange{background:#ffedd5}
        .stat-label{font-size:11px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px}
        .stat-value{font-size:22px;font-weight:900;color:#1e293b;margin-top:2px}

        /* Toolbar */
        .toolbar{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:16px;flex-wrap:wrap}
        .toolbar h1{font-size:22px;font-weight:800;color:#1e293b}
        .search-wrap{display:flex;align-items:center;gap:10px;flex:1;max-width:380px}
        .search-wrap input{width:100%;padding:9px 14px;border:1.5px solid #e2e8f0;border-radius:8px;font-size:13px;color:#1e293b;outline:none;transition:border-color .2s;font-family:inherit}
        .search-wrap input:focus{border-color:#3b82f6}
        .result-count{font-size:12px;color:#64748b;white-space:nowrap}

        /* Table */
        .card{background:#fff;border-radius:10px;box-shadow:0 1px 6px rgba(0,0,0,.08);overflow:auto}
        table{width:100%;border-collapse:collapse;min-width:960px}
        thead{background:#1e40af}
        thead th{padding:13px 16px;text-align:left;font-size:12px;font-weight:700;color:#fff;text-transform:uppercase;letter-spacing:.5px;white-space:nowrap}
        tbody tr{border-bottom:1px solid #f1f5f9;transition:background .15s}
        tbody tr:hover{background:#f8fafc}
        tbody tr.hidden-row{display:none}
        td{padding:12px 16px;font-size:13px;color:#374151;vertical-align:middle}
        .badge-id{background:#dbeafe;color:#1d4ed8;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:700}
        .price{font-weight:700;color:#059669}
        .email-link{color:#3b82f6;text-decoration:none;font-weight:600}
        .email-link:hover{text-decoration:underline}
        .empty{text-align:center;padding:48px;color:#94a3b8;font-size:15px}
        .no-match{text-align:center;padding:36px;color:#94a3b8;font-size:14px;display:none}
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

    <!-- Stats -->
    <div class="stats">
        <div class="stat-card">
            <div class="stat-icon blue">📦</div>
            <div>
                <div class="stat-label">Total Orders</div>
                <div class="stat-value"><?php echo $total_orders; ?></div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green">💰</div>
            <div>
                <div class="stat-label">Total Revenue</div>
                <div class="stat-value">Rs. <?php echo number_format($total_revenue, 2); ?></div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon purple">👥</div>
            <div>
                <div class="stat-label">Unique Customers</div>
                <div class="stat-value"><?php echo $unique_customers; ?></div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon orange">🛒</div>
            <div>
                <div class="stat-label">Units Sold</div>
                <div class="stat-value"><?php echo $total_qty; ?></div>
            </div>
        </div>
    </div>

    <!-- Toolbar -->
    <div class="toolbar">
        <h1>Orders</h1>
        <div class="search-wrap">
            <input type="text" id="searchInput" placeholder="Search by name, email, product…" oninput="filterTable()">
            <span class="result-count" id="resultCount"><?php echo $total_orders; ?> order(s)</span>
        </div>
    </div>

    <!-- Table -->
    <div class="card">
        <table id="ordersTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Order Date</th>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Total Price</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                <?php if (empty($rows)): ?>
                    <tr><td colspan="9" class="empty">No orders found.</td></tr>
                <?php else: ?>
                    <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><span class="badge-id">#<?php echo htmlspecialchars($row['id']); ?></span></td>
                        <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                        <td><a class="email-link" href="mailto:<?php echo htmlspecialchars($row['email']); ?>"><?php echo htmlspecialchars($row['email']); ?></a></td>
                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                        <td><?php echo htmlspecialchars($row['address']); ?></td>
                        <td><?php echo htmlspecialchars($row['order_date']); ?></td>
                        <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['quantity']); ?></td>
                        <td class="price">Rs. <?php echo number_format($row['total_price'], 2); ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
        <div class="no-match" id="noMatch">No orders match your search.</div>
    </div>
</div>

<script>
    function filterTable() {
        var q = document.getElementById('searchInput').value.toLowerCase();
        var rows = document.querySelectorAll('#tableBody tr');
        var visible = 0;
        rows.forEach(function(row) {
            var text = row.textContent.toLowerCase();
            if (text.includes(q)) {
                row.classList.remove('hidden-row');
                visible++;
            } else {
                row.classList.add('hidden-row');
            }
        });
        document.getElementById('resultCount').textContent = visible + ' order(s)';
        document.getElementById('noMatch').style.display = visible === 0 ? 'block' : 'none';
    }
</script>

</body>
</html>
