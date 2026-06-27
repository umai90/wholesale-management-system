<?php
include('database.php');

$orders   = [];
$searched = false;
$email    = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email    = $_POST['email'];
    $searched = true;

    $stmt = $conn->prepare(
        "SELECT * FROM orders WHERE email = ? ORDER BY order_date DESC"
    );
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track My Order — WHOLESALER</title>
    <link rel="stylesheet" href="src/output.css">
    <link rel="stylesheet" href="src/input.css">
    <style>
        body { background: #f8fafc; padding-top: 0; }
        .wrap { max-width: 860px; margin: 48px auto; padding: 0 24px; }
        .page-title { font-size: 26px; font-weight: 900; color: #1e293b; margin-bottom: 6px; }
        .page-sub   { font-size: 14px; color: #64748b; margin-bottom: 28px; }
        .search-card { background: #fff; border-radius: 12px; padding: 28px 30px; box-shadow: 0 2px 10px rgba(0,0,0,.07); margin-bottom: 32px; }
        .search-row { display: flex; gap: 10px; }
        input[type=email] { flex: 1; padding: 12px 14px; border: 1.5px solid #e2e8f0; border-radius: 8px; font-size: 14px; color: #1e293b; outline: none; transition: border-color .2s; font-family: inherit; }
        input[type=email]:focus { border-color: #3b82f6; }
        .btn-search { padding: 12px 24px; background: #1d4ed8; color: #fff; border: none; border-radius: 8px; font-size: 14px; font-weight: 700; cursor: pointer; white-space: nowrap; transition: background .2s; }
        .btn-search:hover { background: #1e40af; }
        .results-label { font-size: 13px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: .5px; margin-bottom: 14px; }
        .order-card { background: #fff; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,.07); margin-bottom: 16px; overflow: hidden; }
        .order-card-head { background: #1e293b; color: #fff; padding: 14px 20px; display: flex; justify-content: space-between; align-items: center; }
        .order-card-head .order-id { font-size: 13px; font-weight: 700; }
        .order-card-head .order-date { font-size: 12px; color: #94a3b8; }
        .order-card-body { padding: 18px 20px; }
        .detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        @media(max-width:500px){ .detail-grid { grid-template-columns: 1fr; } }
        .detail-item .label { font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: .5px; }
        .detail-item .value { font-size: 14px; font-weight: 600; color: #1e293b; margin-top: 2px; }
        .total-row { margin-top: 14px; padding-top: 14px; border-top: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; }
        .total-label { font-size: 13px; color: #64748b; font-weight: 600; }
        .total-amount { font-size: 20px; font-weight: 900; color: #1d4ed8; }
        .no-results { background: #fff; border-radius: 12px; padding: 48px 20px; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,.07); }
        .no-results h3 { font-size: 18px; font-weight: 800; color: #1e293b; margin-bottom: 8px; }
        .no-results p  { font-size: 14px; color: #64748b; }
    </style>
</head>
<body>

    <!-- Nav -->
    <header class="shadow-md bg-white" style="position:sticky;top:0;z-index:100">
        <section class="py-2 bg-[#007bff] text-white text-right px-10">
            <p class="text-sm">
                <strong class="mx-3">Address:</strong>SWF New York 185669
                <strong class="mx-3">Contact No:</strong>****
            </p>
        </section>
        <div class="flex items-center justify-between px-10 py-4 bg-white min-h-[70px]">
            <a href="home.html" class="logo" style="text-decoration:none">WHOLESALER</a>
            <ul class="flex gap-x-5">
                <li><a href="home.html"         class="hover:text-[#007bff] text-[#333] font-bold text-[15px]">Home</a></li>
                <li><a href="products.php"      class="hover:text-[#007bff] text-[#333] font-bold text-[15px]">Products</a></li>
                <li><a href="contact.html"      class="hover:text-[#007bff] text-[#333] font-bold text-[15px]">Contact</a></li>
                <li><a href="view_order.php"    class="hover:text-[#007bff] text-[#007bff] font-bold text-[15px]">Track Order</a></li>
                <li><a href="admin_login.html"  class="hover:text-[#007bff] text-[#333] font-bold text-[15px]">Admin</a></li>
            </ul>
        </div>
    </header>

    <div class="wrap">
        <h1 class="page-title">Track My Order</h1>
        <p class="page-sub">Enter the email address you used when placing your order.</p>

        <!-- Search form -->
        <div class="search-card">
            <form method="POST" class="search-row">
                <input type="email" name="email" placeholder="Enter your email address"
                       value="<?php echo htmlspecialchars($email); ?>" required>
                <button type="submit" class="btn-search">Search Orders</button>
            </form>
        </div>

        <!-- Results -->
        <?php if ($searched): ?>
            <?php if (empty($orders)): ?>
                <div class="no-results">
                    <h3>No Orders Found</h3>
                    <p>No orders were found for <strong><?php echo htmlspecialchars($email); ?></strong>.<br>
                    Please check the email address and try again.</p>
                </div>
            <?php else: ?>
                <div class="results-label"><?php echo count($orders); ?> order(s) found for <?php echo htmlspecialchars($email); ?></div>
                <?php foreach ($orders as $o): ?>
                <div class="order-card">
                    <div class="order-card-head">
                        <span class="order-id">Order #<?php echo $o['id']; ?></span>
                        <span class="order-date"><?php echo htmlspecialchars($o['order_date']); ?></span>
                    </div>
                    <div class="order-card-body">
                        <div class="detail-grid">
                            <div class="detail-item">
                                <div class="label">Customer Name</div>
                                <div class="value"><?php echo htmlspecialchars($o['customer_name']); ?></div>
                            </div>
                            <div class="detail-item">
                                <div class="label">Phone</div>
                                <div class="value"><?php echo htmlspecialchars($o['phone']); ?></div>
                            </div>
                            <div class="detail-item">
                                <div class="label">Product</div>
                                <div class="value"><?php echo htmlspecialchars($o['product_name']); ?></div>
                            </div>
                            <div class="detail-item">
                                <div class="label">Quantity</div>
                                <div class="value"><?php echo htmlspecialchars($o['quantity']); ?> unit(s)</div>
                            </div>
                            <div class="detail-item" style="grid-column:1/-1">
                                <div class="label">Delivery Address</div>
                                <div class="value"><?php echo htmlspecialchars($o['address']); ?></div>
                            </div>
                        </div>
                        <div class="total-row">
                            <span class="total-label">Order Total</span>
                            <span class="total-amount">Rs. <?php echo number_format($o['total_price'], 2); ?></span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <footer style="background:#1e293b;color:#94a3b8;text-align:center;padding:24px 20px;font-size:13px;margin-top:40px">
        &copy; 2024 WHOLESALER. All rights reserved.
        &nbsp;|&nbsp;
        <a href="contact.html" style="color:#60a5fa;text-decoration:none">Contact Us</a>
    </footer>

</body>
</html>
