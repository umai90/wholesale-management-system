<?php
include('../database.php');
$products_result = $conn->query("SELECT id, name, price, expiry_date FROM products ORDER BY name");
$all_products = [];
while ($row = $products_result->fetch_assoc()) {
    $all_products[] = $row;
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Place Order — Admin</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Segoe UI',Arial,sans-serif;background:#f1f5f9;min-height:100vh}
        nav{background:#1e293b;padding:14px 28px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:50}
        .brand{color:#fff;font-weight:900;font-size:17px;letter-spacing:1px;text-decoration:none}
        .brand span{color:#60a5fa;font-weight:400;font-size:13px;margin-left:4px}
        nav a{color:#94a3b8;font-size:13px;text-decoration:none;margin-left:18px;transition:color .2s}
        nav a:hover{color:#fff}
        .logout{background:#ef4444;color:#fff!important;padding:7px 16px;border-radius:7px;font-size:12px;font-weight:700}
        .wrap{max-width:720px;margin:36px auto;padding:0 24px}
        h1{font-size:22px;font-weight:800;color:#1e293b;margin-bottom:24px}
        h3{font-size:15px;font-weight:700;color:#1e293b;margin:28px 0 14px;border-bottom:1px solid #e2e8f0;padding-bottom:8px}
        .card{background:#fff;border-radius:10px;box-shadow:0 1px 6px rgba(0,0,0,.08);padding:30px 32px}
        .product-row{display:flex;align-items:center;justify-content:space-between;padding:12px 0;border-bottom:1px solid #f1f5f9;gap:12px}
        .product-row:last-child{border-bottom:none}
        .product-info{flex:1}
        .product-name{font-size:14px;font-weight:700;color:#1e293b}
        .product-meta{font-size:12px;color:#64748b;margin-top:2px}
        .product-check{display:flex;align-items:center;gap:10px}
        .product-check input[type=checkbox]{width:16px;height:16px;accent-color:#3b82f6;cursor:pointer}
        .qty-input{width:70px;padding:7px 10px;border:1.5px solid #e2e8f0;border-radius:7px;font-size:13px;outline:none;transition:border-color .2s}
        .qty-input:focus{border-color:#3b82f6}
        label.field-label{display:block;font-size:12px;font-weight:700;color:#374151;text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px}
        .form-field{margin-bottom:18px}
        input[type=text],input[type=email],textarea{width:100%;padding:11px 14px;border:1.5px solid #e2e8f0;border-radius:8px;font-size:14px;color:#1e293b;outline:none;transition:border-color .2s;font-family:inherit}
        input:focus,textarea:focus{border-color:#3b82f6}
        textarea{resize:vertical;min-height:80px}
        .submit-btn{width:100%;padding:13px;background:#1d4ed8;color:#fff;border:none;border-radius:8px;font-size:15px;font-weight:700;cursor:pointer;transition:background .2s;margin-top:8px}
        .submit-btn:hover{background:#1e40af}
    </style>
</head>
<body>

<nav>
    <a href="../admin.php" class="brand">WHOLESALER <span>Admin</span></a>
    <div>
        <a href="view_products.php">Products</a>
        <a href="view_orders.php">Orders</a>
        <a href="chat_fetch.php">Sales Chart</a>
        <a href="order.php">Place Order</a>
        <a href="../logout.php" class="logout">Logout</a>
    </div>
</nav>

<div class="wrap">
    <h1>Place Order</h1>
    <div class="card">
        <form action="order_submit.php" method="POST">

            <h3>Select Products</h3>
            <?php foreach ($all_products as $row):
                $product_id    = $row['id'];
                $product_name  = $row['name'];
                $product_price = $row['price'];
                $expiry_date   = $row['expiry_date'];
            ?>
            <div class="product-row">
                <div class="product-info">
                    <div class="product-name"><?php echo htmlspecialchars($product_name); ?></div>
                    <div class="product-meta">Rs. <?php echo htmlspecialchars($product_price); ?> &nbsp;·&nbsp; Expires: <?php echo htmlspecialchars($expiry_date); ?></div>
                </div>
                <div class="product-check">
                    <input type="checkbox" name="products[]" value="<?php echo $product_id; ?>" id="product<?php echo $product_id; ?>">
                    <input type="number" class="qty-input" id="qty<?php echo $product_id; ?>" name="qty[<?php echo $product_id; ?>]" min="1" value="1">
                </div>
            </div>
            <?php endforeach; ?>

            <h3>Customer Details</h3>

            <div class="form-field">
                <label class="field-label" for="name">Full Name</label>
                <input type="text" name="name" id="name" placeholder="Customer name" required>
            </div>
            <div class="form-field">
                <label class="field-label" for="email">Email Address</label>
                <input type="email" name="email" id="email" placeholder="customer@email.com" required>
            </div>
            <div class="form-field">
                <label class="field-label" for="phone">Phone Number</label>
                <input type="text" name="phone" id="phone" placeholder="+1 000 000 0000" required>
            </div>
            <div class="form-field">
                <label class="field-label" for="address">Delivery Address</label>
                <textarea name="address" id="address" placeholder="Street, City, Country" required></textarea>
            </div>

            <button type="submit" class="submit-btn">Place Order</button>
        </form>
    </div>
</div>

</body>
</html>
