<?php
include('database.php');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = null;

if ($id > 0) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}
$conn->close();

$expired = $product ? strtotime($product['expiry_date']) < time() : false;
$imgFile = $product ? "images/p" . $product['id'] . ".jpeg" : "";
$imgSrc  = ($product && file_exists($imgFile)) ? $imgFile : "images/p1.jpeg";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product ? htmlspecialchars($product['name']) . ' — WHOLESALER' : 'Product Not Found'; ?></title>
    <link rel="stylesheet" href="src/output.css">
    <link rel="stylesheet" href="src/input.css">
    <style>
        body { background: #f8fafc; padding-top: 0; }
        .wrap { max-width: 900px; margin: 48px auto; padding: 0 24px; }
        .back-link { display: inline-flex; align-items: center; gap: 6px; color: #64748b; font-size: 13px; font-weight: 600; text-decoration: none; margin-bottom: 24px; transition: color .2s; }
        .back-link:hover { color: #1d4ed8; }
        .product-layout { display: grid; grid-template-columns: 1fr 1fr; gap: 36px; align-items: start; }
        @media(max-width:640px){ .product-layout { grid-template-columns: 1fr; } }
        .product-img { border-radius: 14px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,.1); }
        .product-img img { width: 100%; height: 340px; object-fit: cover; display: block; }
        .product-info { background: #fff; border-radius: 14px; padding: 32px; box-shadow: 0 2px 10px rgba(0,0,0,.07); }
        .product-id { font-size: 12px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; }
        .product-name { font-size: 26px; font-weight: 900; color: #1e293b; margin-bottom: 16px; line-height: 1.2; }
        .product-price { font-size: 36px; font-weight: 900; color: #1d4ed8; margin-bottom: 20px; }
        .product-price sup { font-size: 18px; }
        .meta-row { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #f1f5f9; font-size: 14px; }
        .meta-row:last-of-type { border-bottom: none; }
        .meta-label { color: #64748b; font-weight: 600; }
        .meta-value { color: #1e293b; font-weight: 700; }
        .badge-ok  { background: #dcfce7; color: #166534; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 700; }
        .badge-exp { background: #fee2e2; color: #991b1b; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 700; }
        .action-row { display: flex; gap: 12px; margin-top: 24px; }
        .btn-order { flex: 1; padding: 14px; text-align: center; background: #1d4ed8; color: #fff; border-radius: 10px; text-decoration: none; font-size: 15px; font-weight: 700; transition: background .2s; }
        .btn-order:hover { background: #1e40af; }
        .btn-back  { padding: 14px 20px; text-align: center; background: #f1f5f9; color: #1e293b; border-radius: 10px; text-decoration: none; font-size: 15px; font-weight: 700; transition: background .2s; }
        .btn-back:hover { background: #e2e8f0; }
        .not-found { text-align: center; padding: 80px 20px; }
        .not-found h2 { font-size: 22px; font-weight: 800; color: #1e293b; margin-bottom: 10px; }
        .not-found p  { color: #64748b; font-size: 14px; margin-bottom: 24px; }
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
                <li><a href="home.html" class="hover:text-[#007bff] text-[#333] font-bold text-[15px]">Home</a></li>
                <li><a href="products.php" class="hover:text-[#007bff] text-[#333] font-bold text-[15px]">Products</a></li>
                <li><a href="contact.html" class="hover:text-[#007bff] text-[#333] font-bold text-[15px]">Contact</a></li>
                <li><a href="view_order.php" class="hover:text-[#007bff] text-[#333] font-bold text-[15px]">Track Order</a></li>
                <li><a href="admin_login.html" class="hover:text-[#007bff] text-[#333] font-bold text-[15px]">Admin</a></li>
            </ul>
        </div>
    </header>

    <div class="wrap">
        <?php if (!$product): ?>
            <div class="not-found">
                <h2>Product Not Found</h2>
                <p>The product you're looking for doesn't exist or has been removed.</p>
                <a href="products.php" class="btn-order" style="display:inline-block;padding:12px 28px">Browse Products</a>
            </div>
        <?php else: ?>
            <a href="products.php" class="back-link">← Back to Products</a>

            <div class="product-layout">
                <div class="product-img">
                    <img src="<?php echo htmlspecialchars($imgSrc); ?>"
                         alt="<?php echo htmlspecialchars($product['name']); ?>">
                </div>

                <div class="product-info">
                    <div class="product-id">Product ID: <?php echo $product['id']; ?></div>
                    <div class="product-name"><?php echo htmlspecialchars($product['name']); ?></div>
                    <div class="product-price"><sup>Rs. </sup><?php echo number_format($product['price'], 2); ?></div>

                    <div class="meta-row">
                        <span class="meta-label">Expiry Date</span>
                        <span class="meta-value"><?php echo htmlspecialchars($product['expiry_date']); ?></span>
                    </div>
                    <div class="meta-row">
                        <span class="meta-label">Availability</span>
                        <span class="meta-value">
                            <?php if ($expired): ?>
                                <span class="badge-exp">Out of Stock / Expired</span>
                            <?php else: ?>
                                <span class="badge-ok">In Stock</span>
                            <?php endif; ?>
                        </span>
                    </div>
                    <div class="meta-row">
                        <span class="meta-label">Min. Order</span>
                        <span class="meta-value">1 unit</span>
                    </div>

                    <div class="action-row">
                        <?php if (!$expired): ?>
                            <a href="admin/order.php" class="btn-order">Order Now</a>
                        <?php else: ?>
                            <span class="btn-order" style="background:#94a3b8;cursor:not-allowed">Not Available</span>
                        <?php endif; ?>
                        <a href="products.php" class="btn-back">All Products</a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <footer style="background:#1e293b;color:#94a3b8;text-align:center;padding:24px 20px;font-size:13px;margin-top:48px">
        &copy; 2024 WHOLESALER. All rights reserved.
        &nbsp;|&nbsp;
        <a href="contact.html" style="color:#60a5fa;text-decoration:none">Contact Us</a>
    </footer>

</body>
</html>
