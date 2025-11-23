<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    die("⛔ Access denied!");
}

if (isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $status   = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE orders SET status=?, updated_at=NOW() WHERE id=?");
    $stmt->execute([$status, $order_id]);
}

// Fetch all orders with user info
$sql = "
    SELECT o.*, u.username, u.email 
    FROM orders o
    JOIN users u ON o.user_id = u.id
    ORDER BY o.created_at DESC
";
$stmt = $pdo->query($sql);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Orders - Admin</title>
    <style>
        body { font-family: Arial, sans-serif; margin:20px; background:#f4f4f9; }
        .container { width: 95%; max-width: 1200px; margin:auto; }
        h1 { text-align:center; margin-bottom:20px; }
        table { width:100%; border-collapse:collapse; background:white; box-shadow:0 4px 12px rgba(0,0,0,0.1); }
        th, td { border:1px solid #ccc; padding:10px; text-align:left; vertical-align:middle; }
        th { background:#2c3e50; color:white; }
        tr:hover { background:#f1f5f9; }
        .status-pending { color:orange; font-weight:bold; }
        .status-shipped { color:blue; font-weight:bold; }
        .status-completed { color:green; font-weight:bold; }
        .status-cancelled { color:red; font-weight:bold; }
        .items { font-size:0.9em; color:#555; }
        .items img { width:50px; height:60px; object-fit:cover; margin-right:6px; vertical-align:middle; border-radius:4px; }
        select, button { padding:5px; }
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
    </style>
</head>
<body>
  <div class="container">
    <!-- Back Button -->
    <a href="admin_dashboard.php" class="back-btn">← Back to Dashboard</a>

    <h1>📦 Manage Orders</h1>
    <table>
        <tr>
            <th>Order ID</th>
            <th>User</th>
            <th>Total</th>
            <th>Status</th>
            <th>Created At</th>
            <th>Items</th>
            <th>Action</th>
        </tr>
        <?php foreach ($orders as $order): ?>
            <tr>
                <td>#<?= $order['id'] ?></td>
                <td><?= htmlspecialchars($order['username']) ?><br><small><?= htmlspecialchars($order['email']) ?></small></td>
                <td>₹<?= number_format($order['total'],2) ?></td>
                <td class="status-<?= strtolower($order['status']) ?>"><?= ucfirst($order['status']) ?></td>
                <td><?= $order['created_at'] ?></td>
                <td class="items">
                    <?php
                    $stmtItems = $pdo->prepare("
                        SELECT oi.*, b.title, b.photo 
                        FROM order_items oi 
                        JOIN books b ON oi.book_id = b.id
                        WHERE oi.order_id=?
                    ");
                    $stmtItems->execute([$order['id']]);
                    $items = $stmtItems->fetchAll(PDO::FETCH_ASSOC);
                    foreach ($items as $it) {
                        $photo = (!empty($it['photo']) && file_exists('uploads/'.$it['photo'])) ? 'uploads/'.$it['photo'] : 'uploads/default.png';
                        echo "<img src='".htmlspecialchars($photo)."' alt='Book Photo'>";
                        echo htmlspecialchars($it['title']) . " (x" . $it['quantity'] . ") - ₹" . number_format($it['price'],2) . "<br>";
                    }
                    ?>
                </td>
                <td>
                    <form method="post">
                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                        <select name="status">
                            <option value="pending" <?= $order['status']=='pending'?'selected':'' ?>>Pending</option>
                            <option value="processing" <?= $order['status']=='processing'?'selected':'' ?>>Processing</option>
                            <option value="shipped" <?= $order['status']=='shipped'?'selected':'' ?>>Shipped</option>
                            <option value="completed" <?= $order['status']=='completed'?'selected':'' ?>>Completed</option>
                            <option value="cancelled" <?= $order['status']=='cancelled'?'selected':'' ?>>Cancelled</option>
                        </select>
                        <button type="submit" name="update_status">Update</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
  </div>
</body>
</html>
