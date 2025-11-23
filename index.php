<?php
session_start();
require 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Store</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            background-color: #f8f9fa; 
            font-family: 'Segoe UI', Tahoma, sans-serif;
        }

        /* Navbar */
        .navbar { 
            background: linear-gradient(90deg, #343a40, #212529); 
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        }
        .navbar-brand { 
            font-size: 1.5rem; 
            font-weight: bold; 
        }
        .nav-link { 
            color: #fff !important; 
            margin-left: 10px; 
            transition: color 0.3s ease; 
        }
        .nav-link:hover { 
            color: #0d6efd !important; 
        }

        /* Hero Section */
        .hero { 
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                        url('https://images.unsplash.com/photo-1512820790803-83ca734da794') center/cover no-repeat; 
            height: 70vh; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            color: white; 
            text-shadow: 2px 2px 6px rgba(0,0,0,0.8);
        }
        .hero h1 { 
            font-size: 3.5rem; 
            background: rgba(0,0,0,0.5); 
            padding: 20px 40px; 
            border-radius: 12px; 
            animation: fadeInDown 1s ease; 
        }
        @keyframes fadeInDown {
            from { transform: translateY(-30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        /* Featured Books */
        h2 { 
            font-weight: bold; 
            color: #212529; 
            border-bottom: 3px solid #0d6efd; 
            display: inline-block; 
            padding-bottom: 5px; 
        }
        .book-card { 
            transition: transform 0.3s ease, box-shadow 0.3s ease; 
            border-radius: 12px; 
            overflow: hidden; 
        }
        .book-card:hover { 
            transform: translateY(-8px); 
            box-shadow: 0 8px 20px rgba(0,0,0,0.2); 
        }
        .card-title { font-weight: 600; }
        .btn-primary { 
            background: #0d6efd; 
            border: none; 
            border-radius: 8px; 
            transition: all 0.3s ease; 
            box-shadow: 0 4px 8px rgba(0,0,0,0.2); 
        }
        .btn-primary:hover { 
            background: #0b5ed7; 
            transform: scale(1.05); 
        }

        /* Footer */
        footer { 
            background: #212529; 
            color: #bbb; 
            padding: 25px 0; 
        }
        footer p { margin: 0; }
        footer a { color: #0d6efd; transition: 0.3s; }
        footer a:hover { color: #fff; }
    </style>
</head>
<body>

<!-- Header -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">📚 BookStore</a>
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
            <li class="nav-item"><a class="nav-link" href="about_us.php">About Us</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<div class="hero text-center">
    <h1>Welcome to Your Online Bookstore</h1>
</div>

<!-- Featured Books -->
<div class="container my-5">
    <h2 class="text-center mb-4">📖 Featured Books</h2>
    <div class="row">
        <?php
        try {
            $stmt = $pdo->query("SELECT * FROM books LIMIT 6");
            $books = $stmt->fetchAll();
            if ($books):
                foreach ($books as $book):
        ?>
        <div class="col-md-4 mb-4">
            <div class="card book-card shadow-sm">
                <?php
                $photo = !empty($book['photo']) && file_exists('uploads/'.$book['photo'])
                         ? 'uploads/'.$book['photo'] 
                         : 'https://via.placeholder.com/200';
                ?>
                <img src="<?= htmlspecialchars($photo) ?>" 
                     class="card-img-top" alt="<?= htmlspecialchars($book['title']) ?>">
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($book['title']) ?></h5>
                    <p class="card-text text-muted">By <?= htmlspecialchars($book['author']) ?></p>
                    <p class="fw-bold">₹<?= number_format($book['price'], 2) ?></p>
                    <a href="add_to_cart.php?id=<?= $book['id'] ?>&qty=1" 
                       class="btn btn-primary"
                       onclick="return confirm('✅ Do you want to add this book to your cart?');">
                       Add to Cart
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; else: ?>
            <p class="text-center">No books available.</p>
        <?php endif; 
        } catch (PDOException $e) {
            echo "<p class='text-danger text-center'>Error loading books: " . $e->getMessage() . "</p>";
        }
        ?>
    </div>
</div>

<!-- Footer -->
<footer class="text-center">
  <div class="container">
    <p class="mb-0">&copy; <?= date("Y") ?> BookStore. All Rights Reserved.</p>
    <small>
        <a href="index.php" class="text-decoration-none">Home</a> | 
        <a href="user_dashboard.php" class="text-decoration-none">Books</a> | 
        <a href="cart.php" class="text-decoration-none">Cart</a>
    </small>
  </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
