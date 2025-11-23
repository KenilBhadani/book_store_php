<?php

session_start();
require 'db.php';

// Check if admin is logged in
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Handle delete request
if (isset($_GET['delete'])) {
    $delete_id = (int) $_GET['delete'];

    // Prevent admin from deleting themselves
    if ($delete_id !== $_SESSION['user']['id']) {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$delete_id]);
    }

    header("Location: manage_users.php");
    exit;
}

// Fetch all users
$stmt = $pdo->query("SELECT id, username, email, role FROM users ORDER BY id DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Count total users
$count_stmt = $pdo->query("SELECT COUNT(*) as total_users FROM users WHERE role='user'");
$total_users = $count_stmt->fetch(PDO::FETCH_ASSOC)['total_users'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users</title>
    <style>
        body { font-family: Arial, sans-serif; margin:0; background:#f4f4f4; }
        .container { width: 95%; max-width: 1100px; margin: 30px auto; }
        h2 { color: #333; margin-bottom: 20px; text-align:center; }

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

        .count-box { margin: 10px 0; font-size: 18px; font-weight: bold; text-align:center; }
        table { width: 100%; border-collapse: collapse; background:white; box-shadow:0 4px 12px rgba(0,0,0,0.1); }
        th, td { border: 1px solid #ddd; padding: 12px; text-align:center; }
        th { background: #2c3e50; color:white; }
        tr:hover { background:#f1f5f9; }
        .btn-delete {
            color: white;
            background: red;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 5px;
            transition: all 0.2s ease;
        }
        .btn-delete:hover { background: darkred; }
    </style>
</head>
<body>
    <div class="container">
        <!-- Back Button -->
        <a href="admin_dashboard.php" class="back-btn">← Back to Dashboard</a>

        <h2>👤 Manage Users</h2>

        <div class="count-box">
            📊 Total Registered Users: <?php echo $total_users; ?>
        </div>

        <table>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Action</th>
            </tr>
            <?php foreach ($users as $user): ?>
            <tr>
                <td><?php echo htmlspecialchars($user['id']); ?></td>
                <td><?php echo htmlspecialchars($user['username']); ?></td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
                <td><?php echo htmlspecialchars($user['role']); ?></td>
                <td>
                    <?php if ($user['id'] != $_SESSION['user']['id']): ?>
                        <a class="btn-delete" href="manage_users.php?delete=<?php echo $user['id']; ?>" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
                    <?php else: ?>
                        (You)
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>
