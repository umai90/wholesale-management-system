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

$success = false;
$error   = '';

if (isset($_GET['id'])) {
    $id   = (int)$_GET['id'];
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $success = true;
    } else {
        $error = $conn->error;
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
    <title>Delete Product — Admin</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Segoe UI',Arial,sans-serif;background:#f1f5f9;min-height:100vh;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:40px 20px}
        .card{background:#fff;border-radius:12px;box-shadow:0 4px 20px rgba(0,0,0,.08);padding:40px 36px;max-width:440px;width:100%;text-align:center}
        .icon{font-size:52px;margin-bottom:16px}
        h1{font-size:20px;font-weight:800;color:#1e293b;margin-bottom:8px}
        .sub{font-size:14px;color:#64748b;margin-bottom:28px}
        .err{background:#fee2e2;color:#991b1b;padding:10px 14px;border-radius:8px;font-size:13px;font-weight:600;margin-bottom:20px}
        .actions{display:flex;gap:12px;justify-content:center;flex-wrap:wrap}
        .btn{display:inline-block;padding:10px 22px;border-radius:8px;font-size:13px;font-weight:700;text-decoration:none;transition:opacity .2s}
        .btn-primary{background:#1d4ed8;color:#fff}
        .btn-secondary{background:#e2e8f0;color:#1e293b}
        .btn:hover{opacity:.8}
    </style>
</head>
<body>
    <div class="card">
        <div class="icon"><?php echo $success ? '🗑️' : '❌'; ?></div>
        <h1><?php echo $success ? 'Product Deleted' : 'Deletion Failed'; ?></h1>
        <p class="sub"><?php echo $success ? 'The product has been removed from the database.' : 'An error occurred.'; ?></p>

        <?php if ($error): ?>
            <div class="err"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="actions">
            <a href="view_products.php" class="btn btn-primary">Back to Products</a>
            <a href="../admin.php" class="btn btn-secondary">Dashboard</a>
        </div>
    </div>
</body>
</html>
