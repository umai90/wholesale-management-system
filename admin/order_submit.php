<?php
$messages = [];
$success  = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = new mysqli("localhost", "root", "", "project");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $customer_name = $_POST['name'];
    $email         = $_POST['email'];
    $phone         = $_POST['phone'];
    $address       = $_POST['address'];

    if (isset($_POST['products']) && isset($_POST['qty'])) {
        $products    = $_POST['products'];
        $quantities  = $_POST['qty'];
        $anyInserted = false;

        foreach ($products as $product_id) {
            $sql  = "SELECT name, price, expiry_date FROM products WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $product_id);
            $stmt->execute();
            $result  = $stmt->get_result();
            $product = $result->fetch_assoc();
            $stmt->close();

            if (!$product) {
                $messages[] = ['type' => 'error', 'text' => "Product ID $product_id not found — skipped."];
                continue;
            }

            $product_name = $product['name'];
            $price        = $product['price'];
            $expiry_date  = $product['expiry_date'];
            $quantity     = isset($quantities[$product_id]) ? (int)$quantities[$product_id] : 1;
            $total_price  = $price * $quantity;

            if (strtotime($expiry_date) < time()) {
                $messages[] = ['type' => 'error', 'text' => "\"$product_name\" has expired and was skipped."];
                continue;
            }

            $insert_sql = "INSERT INTO orders (product_id, product_name, quantity, total_price, customer_name, email, phone, address)
                           VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($insert_sql);
            $stmt->bind_param("isidssss", $product_id, $product_name, $quantity, $total_price, $customer_name, $email, $phone, $address);
            $stmt->execute();
            $stmt->close();
            $anyInserted = true;
            $messages[] = ['type' => 'success', 'text' => "\"$product_name\" — $quantity unit(s) — Rs. $total_price added."];
        }

        $success = $anyInserted;
        if ($anyInserted) {
            header("Location: ../thankyou.php");
            exit();
        }
    } else {
        $messages[] = ['type' => 'error', 'text' => 'No products were selected.'];
    }

    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Status — Admin</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Segoe UI',Arial,sans-serif;background:#f1f5f9;min-height:100vh;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:40px 20px}
        .card{background:#fff;border-radius:12px;box-shadow:0 4px 20px rgba(0,0,0,.08);padding:40px 36px;max-width:520px;width:100%;text-align:center}
        .icon{font-size:52px;margin-bottom:16px}
        h1{font-size:22px;font-weight:800;color:#1e293b;margin-bottom:8px}
        .sub{font-size:14px;color:#64748b;margin-bottom:26px}
        .msg{text-align:left;padding:10px 14px;border-radius:8px;font-size:13px;margin-bottom:10px;font-weight:600}
        .msg.success{background:#dcfce7;color:#166534}
        .msg.error{background:#fee2e2;color:#991b1b}
        .actions{display:flex;gap:12px;justify-content:center;margin-top:26px;flex-wrap:wrap}
        .btn{display:inline-block;padding:10px 22px;border-radius:8px;font-size:13px;font-weight:700;text-decoration:none;transition:opacity .2s}
        .btn-primary{background:#1d4ed8;color:#fff}
        .btn-secondary{background:#e2e8f0;color:#1e293b}
        .btn:hover{opacity:.8}
    </style>
</head>
<body>
    <div class="card">
        <div class="icon">❌</div>
        <h1>Order Could Not Be Placed</h1>
        <p class="sub">See the details below and try again.</p>

        <?php foreach ($messages as $msg): ?>
            <div class="msg <?php echo $msg['type']; ?>"><?php echo htmlspecialchars($msg['text']); ?></div>
        <?php endforeach; ?>

        <div class="actions">
            <a href="order.php" class="btn btn-primary">Place Another Order</a>
            <a href="view_orders.php" class="btn btn-secondary">View All Orders</a>
        </div>
    </div>
</body>
</html>
