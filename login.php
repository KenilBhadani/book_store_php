<?php
session_start();
require 'C:\xampp\htdocs\book\db.php';  // database connection
 // database connection

$errors = [];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $pass  = trim($_POST['password']);

    // Backend validation
    if (empty($email) || empty($pass)) {
        $errors[] = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format!";
    } else {
        // Check user in DB
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $u = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($u && password_verify($pass, $u['password'])) {
            $_SESSION['user'] = [
                'id'    => $u['id'],
                'username'  => $u['username'],
                'email' => $u['email'],
                'role'  => $u['role']
            ];
            // Redirect based on role
            if ($u['role'] === 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: user_dashboard.php");
            }
            exit;
        } else {
            $errors[] = "Incorrect email or password!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - Bookstore</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #74ABE2, #5563DE);
      display: flex; justify-content: center; align-items: center;
      height: 100vh; margin: 0;
    }
    .login-box {
      background: #fff;
      padding: 30px;
      width: 350px;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
      animation: fadeIn 0.6s ease;
    }
    .login-box h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }
    input[type=email], input[type=password] {
      width: 100%; padding: 10px;
      margin: 8px 0; border: 1px solid #ccc;
      border-radius: 8px;
    }
    button {
      width: 100%; padding: 12px;
      background: #5563DE; color: white;
      border: none; border-radius: 8px;
      cursor: pointer; font-size: 16px;
      transition: 0.3s;
    }
    button:hover { background: #3341a1; }
    .error-box {
      background: #ffdddd; color: #a94442;
      border: 1px solid #f5c6cb;
      padding: 10px; margin-bottom: 15px;
      border-radius: 6px;
      animation: shake 0.3s;
    }
    @keyframes fadeIn { from {opacity:0;} to {opacity:1;} }
    @keyframes shake {
      0% { transform: translateX(0); }
      25% { transform: translateX(-5px); }
      50% { transform: translateX(5px); }
      75% { transform: translateX(-5px); }
      100% { transform: translateX(0); }
    }
  </style>
</head>
<body>
  <div class="login-box">
    <h2>Login</h2>

    <!-- Error Box -->
    <?php if (!empty($errors)): ?>
      <div class="error-box">
        <?php foreach ($errors as $e) echo "<p>$e</p>"; ?>
      </div>
    <?php endif; ?>

    <form method="post">
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>
    <p style="text-align:center;margin-top:10px;">
      No account? <a href="register.php">Register</a>
    </p>
  </div>
</body>
</html>
