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

$sql    = "SELECT * FROM products";
$result = $conn->query($sql);
$rows   = [];
while ($row = $result->fetch_assoc()) {
    $rows[] = $row;
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products — Admin</title>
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
        .wrap{max-width:1100px;margin:32px auto;padding:0 24px}
        .page-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:22px}
        .page-head h1{font-size:22px;font-weight:800;color:#1e293b}
        .card{background:#fff;border-radius:10px;box-shadow:0 1px 6px rgba(0,0,0,.08);overflow:hidden}
        table{width:100%;border-collapse:collapse}
        thead{background:#1e40af}
        thead th{padding:13px 18px;text-align:left;font-size:12px;font-weight:700;color:#fff;text-transform:uppercase;letter-spacing:.5px}
        tbody tr{border-bottom:1px solid #f1f5f9;transition:background .15s}
        tbody tr:hover{background:#f8fafc}
        td{padding:13px 18px;font-size:14px;color:#374151}
        .badge-id{background:#dbeafe;color:#1d4ed8;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:700}
        .btn{display:inline-block;padding:6px 14px;border-radius:6px;font-size:12px;font-weight:700;text-decoration:none;transition:opacity .2s}
        .btn-edit{background:#dbeafe;color:#1d4ed8}
        .btn-del{background:#fee2e2;color:#dc2626;margin-left:6px}
        .btn:hover{opacity:.75}
        .empty{text-align:center;padding:48px;color:#94a3b8;font-size:15px}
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
        <h1>Products</h1>
        <a href="add_products.php" style="background:#1d4ed8;color:#fff;padding:10px 20px;border-radius:8px;font-size:13px;font-weight:700;text-decoration:none;transition:background .2s"
           onmouseover="this.style.background='#1e40af'" onmouseout="this.style.background='#1d4ed8'">+ Add Product</a>
    </div>
    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Expiry Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($rows)): ?>
                    <tr><td colspan="5" class="empty">No products found.</td></tr>
                <?php else: ?>
                    <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><span class="badge-id"><?php echo htmlspecialchars($row['id']); ?></span></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td>Rs. <?php echo htmlspecialchars($row['price']); ?></td>
                        <td><?php echo htmlspecialchars($row['expiry_date']); ?></td>
                        <td>
                            <a href="update_products.php?id=<?php echo $row['id']; ?>" class="btn btn-edit">Update</a>
                            <a href="delete_products.php?id=<?php echo $row['id']; ?>" class="btn btn-del"
                               onclick="return confirm('Delete this product?')">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
