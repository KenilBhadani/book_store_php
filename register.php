<?php
session_start();
require 'C:\xampp\htdocs\book\db.php';  // DB connection

$errors = [];
$success = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass  = trim($_POST['password']);
    $cpass = trim($_POST['confirm_password']);

    // Backend validation
    if (empty($name) || empty($email) || empty($pass) || empty($cpass)) {
        $errors[] = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format!";
    } elseif (strlen($pass) < 6) {
        $errors[] = "Password must be at least 6 characters!";
    } elseif ($pass !== $cpass) {
        $errors[] = "Passwords do not match!";
    } else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = "Email already registered!";
        } else {
            // Insert user
            $hashed = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'user')");
            if ($stmt->execute([$name, $email, $hashed])) {
                $success = "Registration successful! You can now <a href='login.php'>login</a>.";
            } else {
                $errors[] = "Something went wrong. Try again!";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register - Bookstore</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #74ABE2, #5563DE);
      display: flex; justify-content: center; align-items: center;
      height: 100vh; margin: 0;
    }
    .register-box {
      background: #fff;
      padding: 30px;
      width: 380px;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
      animation: fadeIn 0.6s ease;
    }
    .register-box h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }
    input {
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
    .error-box, .success-box {
      padding: 10px; margin-bottom: 15px;
      border-radius: 6px; animation: shake 0.3s;
    }
    .error-box {
      background: #ffdddd; color: #a94442;
      border: 1px solid #f5c6cb;
    }
    .success-box {
      background: #ddffdd; color: #155724;
      border: 1px solid #c3e6cb;
      animation: fadeIn 0.5s;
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
  <div class="register-box">
    <h2>Register</h2>

    <!-- Error Messages -->
    <?php if (!empty($errors)): ?>
      <div class="error-box">
        <?php foreach ($errors as $e) echo "<p>$e</p>"; ?>
      </div>
    <?php endif; ?>

    <!-- Success Message -->
    <?php if (!empty($success)): ?>
      <div class="success-box">
        <p><?php echo $success; ?></p>
      </div>
    <?php endif; ?>

    <form method="post">
      <input type="text" name="name" placeholder="Full Name" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <input type="password" name="confirm_password" placeholder="Confirm Password" required>
      <button type="submit">Register</button>
    </form>
    <p style="text-align:center;margin-top:10px;">
      Already have an account? <a href="login.php">Login</a>
    </p>
  </div>
</body>
</html>
