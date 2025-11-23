<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$orders = $pdo->query("
    SELECT o.id, o.total, o.status, o.created_at, u.username, u.email
    FROM orders o
    JOIN users u ON u.id = o.user_id
    ORDER BY o.created_at DESC, o.id DESC
")->fetchAll();

$order_items = [];
$stmt = $pdo->prepare("
    SELECT b.title, b.photo, oi.quantity, oi.price 
    FROM order_items oi
    JOIN books b ON b.id = oi.book_id
    WHERE oi.order_id = ?
");
foreach ($orders as $o) {
    $stmt->execute([$o['id']]);
    $order_items[$o['id']] = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin • Orders</title>
  <style>
    body { font-family: Arial; background: #f4f4f4; margin: 0; }
    .container { width: 95%; max-width: 1100px; margin: 24px auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 6px 16px rgba(0,0,0,.08); }
    h1 { margin-top: 0; }

    /* Back Button */
    .back-btn {
        display:inline-block;
        margin-bottom:20px;
        padding:10px 18px;
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: white;
        border-radius: 8px;
        text-decoration: none;
        font-weight: bold;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        transition: all 0.3s ease;
    }
    .back-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.3);
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
    }

    .order { border: 1px solid #e5e7eb; border-radius: 10px; padding: 12px; margin-bottom: 16px; background:#fafafa; }
    .head { display:flex; justify-content:space-between; align-items:center; background:#0f172a; color:#fff; padding:10px; border-radius:8px; }
    .items { margin-top: 10px; width:100%; border-collapse: collapse; }
    .items th, .items td { border-bottom:1px solid #eee; padding:8px; text-align:left; vertical-align: middle; }
    .items th { background:#f1f5f9; }
    .items img { width:50px; height:60px; object-fit:cover; margin-right:6px; vertical-align:middle; border-radius:4px; }
    form.inline { display: inline-block; }
    select { padding:6px; }
    button { padding:6px 10px; border:none; border-radius:6px; cursor:pointer; background:#2563eb; color:#fff; }
    button:hover { background:#1d4ed8; }
  </style>
</head>
<body>
  <div class="container">
    <!-- Back Button -->
    <a href="admin_dashboard.php" class="back-btn">← Back to Dashboard</a>

    <h1>📦 All Orders</h1>
    <?php if (!$orders): ?>
      <p>No orders placed yet.</p>
    <?php else: ?>
      <?php foreach ($orders as $o): ?>
        <div class="order">
          <div class="head">
            <div>#<?= (int)$o['id'] ?> • <?= htmlspecialchars($o['username']) ?> (<?= htmlspecialchars($o['email']) ?>)</div>
            <div>
              <form class="inline" method="post" action="update_status.php">
                <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
                <select name="status">
                  <?php
                    $statuses = ['pending','processing','shipped','completed','cancelled'];
                    foreach ($statuses as $st) {
                      $sel = $o['status'] === $st ? 'selected' : '';
                      echo "<option value=\"$st\" $sel>" . ucfirst($st) . "</option>";
                    }
                  ?>
                </select>
                <button type="submit">Update</button>
              </form>
            </div>
          </div>
          <table class="items">
            <thead><tr><th>Photo</th><th>Title</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr></thead>
            <tbody>
              <?php $sum = 0; foreach ($order_items[$o['id']] as $it): $sub = (float)$it['price'] * (int)$it['quantity']; $sum += $sub; ?>
                <tr>
                  <?php 
                    $photo = (!empty($it['photo']) && file_exists('uploads/'.$it['photo'])) ? 'uploads/'.$it['photo'] : 'uploads/default.png';
                  ?>
                  <td><img src="<?= htmlspecialchars($photo) ?>" alt="Book Photo"></td>
                  <td><?= htmlspecialchars($it['title']) ?></td>
                  <td><?= (int)$it['quantity'] ?></td>
                  <td>₹<?= number_format((float)$it['price'], 2) ?></td>
                  <td>₹<?= number_format($sub, 2) ?></td>
                </tr>
              <?php endforeach; ?>
              <tr>
                <th colspan="4" style="text-align:right">Total</th>
                <th>₹<?= number_format($sum, 2) ?></th>
              </tr>
            </tbody>
          </table>
          <div style="font-size:12px;color:#555;margin-top:6px;">Placed at: <?= htmlspecialchars($o['created_at']) ?></div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</body>
</html>
