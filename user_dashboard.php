<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'user') {
    header("Location: login.php");
    exit;
}

$conn = new PDO("mysql:host=localhost;dbname=bookstore", "root", "");

// ✅ Handle Add to Cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $book_id = (int) $_POST['book_id'];
    $qty     = (int) $_POST['quantity'];
    $user_id = (int) $_SESSION['user']['id'];

    $stmt = $conn->prepare("SELECT * FROM cart WHERE user_id = ? AND book_id = ?");
    $stmt->execute([$user_id, $book_id]);
    $row = $stmt->fetch();

    if ($row) {
        $stmt = $conn->prepare("UPDATE cart SET quantity = quantity + ? WHERE user_id = ? AND book_id = ?");
        $stmt->execute([$qty, $user_id, $book_id]);
    } else {
        $stmt = $conn->prepare("INSERT INTO cart (user_id, book_id, quantity) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $book_id, $qty]);
    }

    header("Location: cart.php");
    exit;
}

// ✅ Fetch Categories
$categories = $conn->query("SELECT DISTINCT category FROM books ORDER BY category ASC")->fetchAll(PDO::FETCH_COLUMN);

// ✅ Handle search & filter
$search = "";
$selected_category = "";
$query = "SELECT * FROM books WHERE 1";
$params = [];

if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $search = trim($_GET['search']);
    $query .= " AND (title LIKE :search OR author LIKE :search)";
    $params['search'] = "%$search%";
}

if (isset($_GET['category']) && !empty($_GET['category'])) {
    $selected_category = $_GET['category'];
    $query .= " AND category = :category";
    $params['category'] = $selected_category;
}

$stmt = $conn->prepare($query);
$stmt->execute($params);
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0; padding: 0;
            background: #f4f7fa;
            color: #333;
        }
        .header {
            background: linear-gradient(90deg, #3b82f6, #2563eb);
            padding: 20px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header h1 { margin: 0; font-size: 22px; }
        .logout {
            background: #ef4444;
            padding: 8px 14px;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }
        .logout:hover { background: #dc2626; }

        /* ✅ Search & Filter Layout */
        .search-filter-container {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            padding: 20px;
            flex-wrap: wrap;
        }
        .search-box {
            flex: 1;
            text-align: center;
        }
        .search-box input {
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 15px;
            min-width: 280px;
        }
        .search-box button {
            padding: 10px 20px;
            background: linear-gradient(90deg, #2563eb, #1d4ed8);
            border: none;
            color: white;
            font-size: 15px;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            margin-left: 10px;
        }

        .filter-box {
            max-width: 250px;
            text-align: left;
        }
        .filter-box label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
            color: #2563eb;
        }
        .filter-box select {
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 15px;
            width: 100%;
            margin-bottom: 10px;
        }
        .filter-box button {
            width: 100%;
            padding: 10px;
            background: #16a34a;
            color: white;
            font-size: 15px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        .filter-box button:hover { background: #15803d; }

        /* ✅ Books Grid */
        .book-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
            padding: 20px;
        }
        .book {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            padding: 15px;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .book:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }
        .book img {
            max-width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 8px;
        }
        .book h3 { margin: 12px 0 6px; font-size: 18px; }
        .book p { margin: 5px 0; font-size: 14px; color: #555; }
        .book .price { font-size: 16px; font-weight: bold; color: #2563eb; }
        .book button {
            margin-top: 10px;
            background: #16a34a;
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            cursor: pointer;
        }
        .book button:hover { background: #15803d; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user']['username']); ?> 🎉</h1>
        <div>
            <a href="cart.php" style="background:#f59e0b; padding:8px 14px; border-radius:6px; color:white; text-decoration:none; margin-right:10px;">🛒 Cart</a>
            <a href="logout.php" class="logout">Logout</a>
        </div>
    </div>

    <!-- ✅ Search & Filter Section -->
    <div class="search-filter-container">
        <!-- Filter Left -->
        <form method="GET" class="filter-box">
            <label>📂 Search by Category</label>
            <select name="category">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo htmlspecialchars($cat); ?>" <?php if ($cat == $selected_category) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($cat); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit">Filter</button>
        </form>

        <!-- Search Center -->
        <form method="GET" class="search-box">
            <input type="text" name="search" placeholder="🔍 Search by title or author..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit">Search</button>
        </form>
    </div>

    <!-- ✅ Book Grid -->
    <div class="book-grid">
        <?php if ($books): ?>
            <?php foreach ($books as $book): ?>
                <div class="book">
                    <img src="<?php echo !empty($book['photo']) ? 'uploads/'.$book['photo'] : 'uploads/default.png'; ?>" alt="Book Image">
                    <h3><?php echo htmlspecialchars($book['title']); ?></h3>
                    <p><b>Author:</b> <?php echo htmlspecialchars($book['author']); ?></p>
                    <p><b>Category:</b> <?php echo htmlspecialchars($book['category']); ?></p>
                    <p class="price">₹<?php echo htmlspecialchars($book['price']); ?></p>
                    <form method="POST" class="add-to-cart-form">
                        <input type="hidden" name="book_id" value="<?php echo $book['id']; ?>">
                        <input type="hidden" name="add_to_cart" value="1">
                        <input type="number" name="quantity" min="1" max="<?php echo $book['stock']; ?>" value="1" required>
                        <button type="submit">+ Add to Cart</button>
                    </form>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="grid-column:1/-1; text-align:center; font-size:18px; color:#666;">⚠️ No books found!</p>
        <?php endif; ?>
    </div>
</body>
</html>
