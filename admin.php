<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel — WHOLESALER</title>
    <style>
        body { padding-top: 0; background: #0f172a; }
        .topbar {
            background: #1e40af;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 36px;
        }
        .topbar .brand { color: #fff; font-size: 1.4rem; font-weight: 900; letter-spacing: 2px; }
        .topbar .user { color: #bfdbfe; font-size: 13px; }
        .logout-btn {
            background: #ef4444;
            color: #fff;
            padding: 8px 20px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: background .2s;
        }
        .logout-btn:hover { background: #dc2626; }
        .dashboard {
            max-width: 680px;
            margin: 60px auto;
            padding: 0 20px;
        }
        .dashboard h2 {
            color: #94a3b8;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 20px;
        }
        .menu-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        .menu-grid a:last-child:nth-child(odd) {
            grid-column: 1 / -1;
        }
        .menu-card {
            background: #1e293b;
            border-radius: 12px;
            padding: 28px 24px;
            text-decoration: none;
            border: 1.5px solid #334155;
            transition: background .2s, border-color .2s, transform .2s;
            display: block;
        }
        .menu-card:hover {
            background: #1e40af;
            border-color: #3b82f6;
            transform: translateY(-3px);
        }
        .menu-card .icon { font-size: 26px; margin-bottom: 12px; }
        .menu-card .title { color: #e2e8f0; font-size: 15px; font-weight: 700; }
        .menu-card .desc { color: #64748b; font-size: 12px; margin-top: 4px; }
        .menu-card:hover .desc { color: #93c5fd; }
    </style>
</head>
<body>

    <div class="topbar">
        <div class="brand">WHOLESALER</div>
        <div class="user">Logged in as <strong style="color:#fff"><?php echo htmlspecialchars($_SESSION['username']); ?></strong></div>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="dashboard">
        <h2>Admin Dashboard</h2>
        <div class="menu-grid">
            <a href="home.html" class="menu-card">
                <div class="icon">🏠</div>
                <div class="title">View Store</div>
                <div class="desc">Go to the customer-facing storefront</div>
            </a>
            <a href="admin/view_products.php" class="menu-card">
                <div class="icon">📦</div>
                <div class="title">Products</div>
                <div class="desc">View, add, update, or delete products</div>
            </a>
            <a href="admin/view_orders.php" class="menu-card">
                <div class="icon">📋</div>
                <div class="title">Orders</div>
                <div class="desc">Browse all placed orders</div>
            </a>
            <a href="admin/chat_fetch.php" class="menu-card">
                <div class="icon">📊</div>
                <div class="title">Sales Chart</div>
                <div class="desc">Total sales by product (bar chart)</div>
            </a>
            <a href="admin/view_customer_orders.php" class="menu-card">
                <div class="icon">👥</div>
                <div class="title">Customers</div>
                <div class="desc">View all customer orders via SQL view</div>
            </a>
        </div>
    </div>

</body>
</html>
