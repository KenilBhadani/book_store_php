<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us - BookStore</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }

    /* Navbar */
    .navbar { 
        background: linear-gradient(90deg, #343a40, #212529); 
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    }
    .navbar-brand { font-size: 1.5rem; font-weight: bold; }
    .nav-link { color: #fff !important; margin-left: 10px; }
    .nav-link:hover { color: #0d6efd !important; }

    /* Hero */
    .hero {
        background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), 
                    url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f') center/cover no-repeat;
        height: 50vh;
        display: flex; align-items: center; justify-content: center;
        color: white;
        text-align: center;
    }
    .hero h1 { font-size: 3rem; font-weight: bold; animation: fadeIn 1s ease-in-out; }
    @keyframes fadeIn { from {opacity:0;} to {opacity:1;} }

    /* About Section */
    .about-section { padding: 60px 20px; }
    .about-section h2 { 
        font-weight: bold; 
        border-bottom: 3px solid #0d6efd; 
        display: inline-block; 
        padding-bottom: 5px; 
        margin-bottom: 20px;
    }
    .about-text { font-size: 1.1rem; line-height: 1.7; color: #444; }

    /* Back Button */
    .back-btn {
        background: #0d6efd;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        transition: 0.3s;
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }
    .back-btn:hover {
        background: #0b5ed7;
        transform: scale(1.05);
    }

    /* Footer */
    footer { background: #212529; color: #bbb; padding: 25px 0; }
    footer a { color: #0d6efd; text-decoration: none; }
    footer a:hover { color: #fff; }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">📚 BookStore</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
    
        <?php if(isset($_SESSION['user'])): ?>
            <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
        <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
            <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero -->
<div class="hero">
  <h1>About Us</h1>
</div>

<!-- About Section -->
<div class="container about-section text-center">
  <h2>Who We Are</h2>
  <p class="about-text">
    Welcome to <strong>BookStore</strong>, your trusted online destination for books of all kinds.  
    Our mission is to make reading accessible, enjoyable, and affordable for everyone.  
    From timeless classics to the latest bestsellers, we bring a wide collection right to your fingertips.  
    <br><br>
    Founded with a passion for literature and technology, BookStore is more than just a website—it’s a community of readers.  
    Whether you are a student, a professional, or simply someone who loves a good story, we are here to serve you.  
    <br><br>
    📦 Fast delivery | 💳 Secure Payments | ⭐ Customer-first experience
  </p>
  <a href="index.php" class="back-btn mt-4">⬅ Back to Home</a>
</div>

<!-- Footer -->
<footer class="text-center">
  <div class="container">
    <p class="mb-0">&copy; <?= date("Y") ?> BookStore. All Rights Reserved.</p>
    <small>
        <a href="index.php">Home</a> | 
        <a href="user_dashboard.php">Books</a> | 
        <a href="cart.php">Cart</a> | 
        <a href="about.php">About Us</a>
    </small>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
