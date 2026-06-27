<?php
include('database.php');

$sql    = "SELECT * FROM products ORDER BY id ASC";
$result = $conn->query($sql);
$products = [];
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products — WHOLESALER</title>
    <link rel="stylesheet" href="src/output.css">
    <link rel="stylesheet" href="src/input.css">
    <style>
        body { background: #f8fafc; }
        .page-hero {
            background: linear-gradient(135deg, #1e293b 0%, #1e40af 100%);
            padding: 48px 40px;
            text-align: center;
        }
        .page-hero h1 { color: #fff; font-size: 2.2rem; font-weight: 900; letter-spacing: 1px; }
        .page-hero p  { color: #93c5fd; font-size: 15px; margin-top: 8px; }
        .wrap { max-width: 1200px; margin: 0 auto; padding: 40px 24px; }
        .grid-products {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 24px;
        }
        .p-card {
            background: #fff;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,.07);
            transition: transform .2s, box-shadow .2s;
            display: flex;
            flex-direction: column;
        }
        .p-card:hover { transform: translateY(-5px); box-shadow: 0 10px 28px rgba(0,0,0,.13); }
        .p-card img { width: 100%; height: 200px; object-fit: cover; display: block; }
        .p-card-body { padding: 16px; flex: 1; display: flex; flex-direction: column; gap: 6px; }
        .p-card-body h3 { font-size: 15px; font-weight: 700; color: #1e293b; }
        .p-card-body .price { font-size: 18px; font-weight: 800; color: #1d4ed8; }
        .p-card-body .expiry { font-size: 12px; color: #94a3b8; }
        .p-card-body .expiry span { color: #ef4444; font-weight: 600; }
        .p-card-actions { display: flex; gap: 8px; margin-top: auto; padding-top: 12px; border-top: 1px solid #f1f5f9; }
        .btn-detail { flex: 1; padding: 9px; text-align: center; background: #f1f5f9; color: #1e293b; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 700; transition: background .2s; }
        .btn-detail:hover { background: #e2e8f0; }
        .btn-order { flex: 1; padding: 9px; text-align: center; background: #1d4ed8; color: #fff; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 700; transition: background .2s; }
        .btn-order:hover { background: #1e40af; }
        .no-products { text-align: center; padding: 80px 20px; color: #94a3b8; font-size: 16px; }
        .count-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        .count-bar span { font-size: 14px; color: #64748b; }
    </style>
</head>
<body>

    <!-- Nav -->
    <header class="shadow-md z-50 sticky top-0 bg-white" style="position:sticky;top:0;z-index:100">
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
                <li><a href="products.php" class="hover:text-[#007bff] text-[#007bff] font-bold text-[15px]">Products</a></li>
                <li><a href="contact.html" class="hover:text-[#007bff] text-[#333] font-bold text-[15px]">Contact</a></li>
                <li><a href="view_order.php" class="hover:text-[#007bff] text-[#333] font-bold text-[15px]">Track Order</a></li>
                <li><a href="admin_login.html" class="hover:text-[#007bff] text-[#333] font-bold text-[15px]">Admin</a></li>
            </ul>
        </div>
    </header>

    <!-- Hero -->
    <div class="page-hero">
        <h1>Our Products</h1>
        <p>Browse our full wholesale catalogue — bulk pricing, fresh stock.</p>
    </div>

    <!-- Product Grid -->
    <div class="wrap">
        <?php if (empty($products)): ?>
            <div class="no-products">No products available at the moment. Check back soon.</div>
        <?php else: ?>
            <div class="count-bar">
                <span><?php echo count($products); ?> product(s) available</span>
                <a href="admin/order.php" class="btn-order" style="flex:none;padding:9px 20px">Place Bulk Order</a>
            </div>
            <div class="grid-products">
                <?php foreach ($products as $p):
                    $imgFile = "images/p" . $p['id'] . ".jpeg";
                    $imgSrc  = file_exists($imgFile) ? $imgFile : "images/p1.jpeg";
                    $expired = strtotime($p['expiry_date']) < time();
                ?>
                <div class="p-card">
                    <img src="<?php echo htmlspecialchars($imgSrc); ?>"
                         alt="<?php echo htmlspecialchars($p['name']); ?>">
                    <div class="p-card-body">
                        <h3><?php echo htmlspecialchars($p['name']); ?></h3>
                        <div class="price">Rs. <?php echo number_format($p['price'], 2); ?></div>
                        <div class="expiry">
                            Expires: <span><?php echo htmlspecialchars($p['expiry_date']); ?></span>
                            <?php if ($expired): ?>&nbsp;— <span style="color:#dc2626">Expired</span><?php endif; ?>
                        </div>
                        <div class="p-card-actions">
                            <a href="viewpro.php?id=<?php echo $p['id']; ?>" class="btn-detail">Details</a>
                            <?php if (!$expired): ?>
                                <a href="admin/order.php" class="btn-order">Order</a>
                            <?php else: ?>
                                <span class="btn-detail" style="background:#fee2e2;color:#dc2626;cursor:default">Expired</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer style="background:#1e293b;color:#94a3b8;text-align:center;padding:24px 20px;font-size:13px;margin-top:40px">
        &copy; 2024 WHOLESALER. All rights reserved.
        &nbsp;|&nbsp;
        <a href="contact.html" style="color:#60a5fa;text-decoration:none">Contact Us</a>
    </footer>

</body>
</html>
