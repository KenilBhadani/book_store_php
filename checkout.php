<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'user') {
    header("Location: login.php");
    exit;
}

$user_id = (int) $_SESSION['user']['id'];

// Fetch cart items
$stmt = $pdo->prepare("SELECT c.book_id, c.quantity, b.title, b.price 
                       FROM cart c 
                       JOIN books b ON c.book_id = b.id 
                       WHERE c.user_id = ?");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($cart_items)) {
    die("<div style='
        font-family: Arial, sans-serif; 
        color: #e74c3c; 
        text-align: center; 
        margin-top: 50px;
        font-size: 22px;'>
        ⚠️ Your cart is empty!
    </div>");
}

// Calculate grand total
$grand_total = 0;
foreach ($cart_items as $item) {
    $grand_total += $item['price'] * $item['quantity'];
}

// ✅ Insert order (only what exists in your old DB)
$stmt = $pdo->prepare("INSERT INTO orders (user_id, total, created_at) 
                       VALUES (?, ?, NOW())");
$stmt->execute([$user_id, $grand_total]);
$order_id = $pdo->lastInsertId();

// Insert order items
$item_stmt = $pdo->prepare("INSERT INTO order_items (order_id, book_id, quantity, price) 
                            VALUES (?, ?, ?, ?)");
foreach ($cart_items as $item) {
    $item_stmt->execute([$order_id, $item['book_id'], $item['quantity'], $item['price']]);
}

// Clear cart
$pdo->prepare("DELETE FROM cart WHERE user_id = ?")->execute([$user_id]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Confirmation</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f7fb;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 60px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
        }
        h2 {
            color: #2ecc71;
            font-size: 26px;
            margin-bottom: 20px;
        }
        p {
            font-size: 18px;
            margin: 10px 0;
            color: #333;
        }
        b {
            color: #2c3e50;
        }
        .btn {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 20px;
            font-size: 16px;
            text-decoration: none;
            color: white;
            background: #3498db;
            border-radius: 8px;
            transition: 0.3s;
        }
        .btn:hover {
            background: #2980b9;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>✅ Thank you for your order!</h2>
        <p>Your Order ID: <b>#<?php echo $order_id; ?></b></p>
        <p>Grand Total: <b>₹<?php echo number_format($grand_total, 2); ?></b></p>
        <p>Expected Delivery: <b><?php echo date("d M Y", strtotime("+5 days")); ?></b></p>
        <a href="user_dashboard.php" class="btn">⬅ Back to Dashboard</a>
    </div>
</body>
</html>
