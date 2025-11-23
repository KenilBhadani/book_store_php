<?php
session_start();

// ✅ Security check - only admin can access
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
$adminName = $_SESSION['user']['username'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard - Bookstore</title>
  <style>
    body {
      margin: 0; font-family: Arial, sans-serif;
      display: flex; min-height: 100vh;
    }
    .sidebar {
      width: 230px; background: #2C3E50;
      color: white; padding: 20px 0;
      position: fixed; top: 0; bottom: 0; left: 0;
      animation: slideIn 0.5s ease;
    }
    .sidebar h2 {
      text-align: center; margin-bottom: 30px;
      font-size: 20px; color: #ECF0F1;
    }
    .sidebar a {
      display: block; padding: 12px 20px;
      color: white; text-decoration: none;
      transition: background 0.3s;
    }
    .sidebar a:hover {
      background: #1ABC9C;
    }
    .content {
      margin-left: 230px; flex: 1; padding: 30px;
      background: #ECF0F1; animation: fadeIn 0.6s ease;
    }
    .card {
      background: white; padding: 20px;
      margin-bottom: 20px; border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      transition: transform 0.3s;
    }
    .card:hover { transform: translateY(-3px); }
    h1 { margin-top: 0; }
    @keyframes slideIn { from{transform:translateX(-100%);} to{transform:translateX(0);} }
    @keyframes fadeIn { from{opacity:0;} to{opacity:1;} }
  </style>
</head>
<body>
  <div class="sidebar">
    <h2>📚 Admin Panel</h2>
    <a href="admin_dashboard.php">🏠 Dashboard</a>
    <a href="manage_books.php">📖 Manage Books</a>
    <a href="manage_users.php">👤 Manage Users</a>
    <a href="admin_orders.php">📦 Manage Orders</a> <!-- ✅ Fixed link -->
    <a href="logout.php">🚪 Logout</a>
  </div>

  <div class="content">
    <h1>Welcome, <?php echo htmlspecialchars($adminName); ?> 👋</h1>
    <p>You are logged in as <b>Admin</b>. Use the menu to manage the bookstore.</p>

    <div class="card">
      <h2>📖 Manage Books</h2>
      <p><a href="manage_books.php">Go to Books →</a></p>
    </div>

    <div class="card">
      <h2>👤 Manage Users</h2>
      <p><a href="manage_users.php">Go to Users →</a></p>
    </div>

    <div class="card">
      <h2>📦 Orders</h2>
      <p><a href="admin_orders.php">Go to Orders →</a></p>
    </div>
  </div>
</body>
</html>
