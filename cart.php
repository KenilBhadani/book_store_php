<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'user') {
    header("Location: login.php");
    exit;
}

$user_id = (int) $_SESSION['user']['id'];
$errors = [];
$success = '';

// Remove item from cart
if (isset($_GET['remove'])) {
    $book_id = (int) $_GET['remove'];
    $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ? AND book_id = ?");
    $stmt->execute([$user_id, $book_id]);
    $success = "Item removed from cart!";
}

// Fetch cart items
$stmt = $pdo->prepare("SELECT c.book_id, c.quantity, b.title, b.price 
                       FROM cart c 
                       JOIN books b ON c.book_id = b.id 
                       WHERE c.user_id = ?");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html>
<head>
    <title>My Cart</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; }
        .container { width: 80%; margin: 20px auto; background: #fff; padding: 20px; border-radius: 8px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background: #3498db; color: #fff; }
        .btn { padding: 8px 15px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-danger { background: #e74c3c; color: #fff; }
        .btn-success { background: #2ecc71; color: #fff; }
        .btn-back { background: #95a5a6; color: #fff; }
        .actions { margin-top: 15px; display: flex; gap: 10px; }
    </style>
</head>
<body>
<div class="container">
    <h2>🛒 Your Cart</h2>
    <?php if ($success) echo "<p style='color:green;'>$success</p>"; ?>
    
    <?php if (count($cart_items) > 0): ?>
    <form action="checkout.php" method="post">
        <table>
            <tr>
                <th>Book</th>
                <th>Price (Rs.)</th>
                <th>Quantity</th>
                <th>Total</th>
                <th>Action</th>
            </tr>
            <?php 
            $grand_total = 0;
            foreach ($cart_items as $item): 
                $total = $item['price'] * $item['quantity'];
                $grand_total += $total;
            ?>
            <tr>
                <td><?= htmlspecialchars($item['title']) ?></td>
                <td><?= number_format($item['price'], 2) ?></td>
                <td><?= $item['quantity'] ?></td>
                <td><?= number_format($total, 2) ?></td>
                <td><a href="cart.php?remove=<?= $item['book_id'] ?>" class="btn btn-danger">Remove</a></td>
            </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="3"><b>Grand Total</b></td>
                <td colspan="2"><b>Rs. <?= number_format($grand_total, 2) ?></b></td>
            </tr>
        </table>
        <div class="actions">
            <button type="submit" class="btn btn-success">Proceed to Checkout</button>
            <a href="user_dashboard.php" class="btn btn-back">⬅ Back to Dashboard</a>
        </div>
    </form>
    <?php else: ?>
        <p>Your cart is empty.</p>
        <a href="user_dashboard.php" class="btn btn-back">⬅ Back to Dashboard</a>
    <?php endif; ?>
</div>
</body>
</html>
