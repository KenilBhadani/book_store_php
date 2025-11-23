<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'user') {
    header('Location: login.php');
    exit;
}
$user_id = (int)$_SESSION['user']['id'];

$orders = $pdo->prepare("
    SELECT id, total, status, created_at
    FROM orders
    WHERE user_id = ?
    ORDER BY created_at DESC, id DESC
");
$orders->execute([$user_id]);
$orders = $orders->fetchAll();

$order_items = [];
$itemStmt = $pdo->prepare("
    SELECT oi.book_id, oi.quantity, oi.price, b.title
    FROM order_items oi
    JOIN books b ON b.id = oi.book_id
    WHERE oi.order_id = ?
");
foreach ($orders as $o) {
    $itemStmt->execute([$o['id']]);
    $order_items[$o['id']] = $itemStmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Orders</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; }
    .wrap { max-width: 900px; margin: 30px auto; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 8px 24px rgba(0,0,0,0.08); }
    h1 { margin-top: 0; }
    .order { border: 1px solid #e5e7eb; border-radius: 10px; padding: 12px; margin-bottom: 16px; }
    .order-head { display: flex; justify-content: space-between; background:#0f172a; color:#fff; padding:10px; border-radius:8px; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { border-bottom: 1px solid #eee; padding: 8px; text-align: left; }
    th { background: #f1f5f9; }
  </style>
</head>
<body>
  <div class="wrap">
    <h1>📦 My Orders</h1>
    <?php if (!$orders): ?>
      <p>No orders yet.</p>
    <?php else: ?>
      <?php foreach ($orders as $o): ?>
        <div class="order">
          <div class="order-head">
            <div>Order #<?= (int)$o['id'] ?> • Status: <?= htmlspecialchars($o['status']) ?></div>
            <div><?= htmlspecialchars($o['created_at']) ?></div>
          </div>
          <table>
            <thead>
              <tr><th>Title</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr>
            </thead>
            <tbody>
              <?php $sum = 0; foreach ($order_items[$o['id']] as $it): 
                $sub = (float)$it['price'] * (int)$it['quantity']; $sum += $sub; ?>
                <tr>
                  <td><?= htmlspecialchars($it['title']) ?></td>
                  <td><?= (int)$it['quantity'] ?></td>
                  <td>₹<?= number_format((float)$it['price'], 2) ?></td>
                  <td>₹<?= number_format($sub, 2) ?></td>
                </tr>
              <?php endforeach; ?>
              <tr>
                <th colspan="3" style="text-align:right">Total</th>
                <th>₹<?= number_format($sum, 2) ?></th>
              </tr>
            </tbody>
          </table>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</body>
</html>
