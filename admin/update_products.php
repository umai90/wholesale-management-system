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

$message = '';
$product = [];

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Fetch current product using prepared statement
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $name  = $_POST['name'];
        $price = $_POST['price'];
        $exp   = $_POST['expiry_date'];

        $stmt = $conn->prepare("UPDATE products SET name = ?, price = ?, expiry_date = ? WHERE id = ?");
        $stmt->bind_param("sdsi", $name, $price, $exp, $id);
        if ($stmt->execute()) {
            $message = 'success';
            // Refresh displayed values after update
            $stmt2 = $conn->prepare("SELECT * FROM products WHERE id = ?");
            $stmt2->bind_param("i", $id);
            $stmt2->execute();
            $product = $stmt2->get_result()->fetch_assoc();
            $stmt2->close();
        } else {
            $message = 'error: ' . $conn->error;
        }
        $stmt->close();
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Product — Admin</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Segoe UI',Arial,sans-serif;background:#f1f5f9;min-height:100vh}
        nav{background:#1e293b;padding:14px 28px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:50}
        .brand{color:#fff;font-weight:900;font-size:17px;letter-spacing:1px;text-decoration:none}
        .brand span{color:#60a5fa;font-weight:400;font-size:13px;margin-left:4px}
        nav a{color:#94a3b8;font-size:13px;text-decoration:none;margin-left:18px;transition:color .2s}
        nav a:hover{color:#fff}
        .logout{background:#ef4444;color:#fff!important;padding:7px 16px;border-radius:7px;font-size:12px;font-weight:700}
        .wrap{max-width:520px;margin:40px auto;padding:0 24px}
        h1{font-size:22px;font-weight:800;color:#1e293b;margin-bottom:22px}
        .card{background:#fff;border-radius:10px;box-shadow:0 1px 6px rgba(0,0,0,.08);padding:30px 32px}
        .alert{padding:12px 16px;border-radius:8px;font-size:13px;font-weight:600;margin-bottom:20px}
        .alert.success{background:#dcfce7;color:#166534}
        .alert.error{background:#fee2e2;color:#991b1b}
        .form-field{margin-bottom:18px}
        label{display:block;font-size:12px;font-weight:700;color:#374151;text-transform:uppercase;letter-spacing:.5px;margin-bottom:7px}
        input{width:100%;padding:11px 14px;border:1.5px solid #e2e8f0;border-radius:8px;font-size:14px;color:#1e293b;outline:none;transition:border-color .2s}
        input:focus{border-color:#3b82f6}
        .btn-row{display:flex;gap:10px;margin-top:8px}
        button[type=submit]{flex:1;padding:12px;background:#1d4ed8;color:#fff;border:none;border-radius:8px;font-size:14px;font-weight:700;cursor:pointer;transition:background .2s}
        button[type=submit]:hover{background:#1e40af}
        .btn-back{display:inline-block;padding:12px 20px;background:#e2e8f0;color:#1e293b;border-radius:8px;font-size:14px;font-weight:700;text-decoration:none;transition:background .2s}
        .btn-back:hover{background:#cbd5e1}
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
    <h1>Update Product</h1>
    <div class="card">
        <?php if ($message === 'success'): ?>
            <div class="alert success">Product updated successfully.</div>
        <?php elseif ($message): ?>
            <div class="alert error"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-field">
                <label for="name">Name</label>
                <input type="text" name="name" id="name"
                       value="<?php echo htmlspecialchars($product['name'] ?? ''); ?>" required>
            </div>
            <div class="form-field">
                <label for="price">Price (Rs. )</label>
                <input type="number" name="price" id="price" step="0.01" min="0"
                       value="<?php echo htmlspecialchars($product['price'] ?? ''); ?>" required>
            </div>
            <div class="form-field">
                <label for="expiry_date">Expiry Date</label>
                <input type="date" name="expiry_date" id="expiry_date"
                       value="<?php echo htmlspecialchars($product['expiry_date'] ?? ''); ?>" required>
            </div>
            <div class="btn-row">
                <button type="submit">Update Product</button>
                <a href="view_products.php" class="btn-back">Cancel</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
