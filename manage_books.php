<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$conn = new PDO("mysql:host=localhost;dbname=bookstore", "root", "");
$success = $error = "";

// ✅ Add new book
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_book'])) {
    $title  = $_POST['title'];
    $author = $_POST['author'];
    $price  = $_POST['price'];
    $stock  = $_POST['stock'];
    $desc   = $_POST['description'];
    $cat    = $_POST['category'];

    $photo_name = null;
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $photo_name = uniqid('book_', true) . '.' . $ext;
        move_uploaded_file($_FILES['photo']['tmp_name'], $upload_dir . $photo_name);
    }

    if ($title && $author && $price && $stock && $cat) {
        $stmt = $conn->prepare("INSERT INTO books (title, author, category, price, stock, description, photo) VALUES (?,?,?,?,?,?,?)");
        $stmt->execute([$title, $author, $cat, $price, $stock, $desc, $photo_name]);
        $success = "✅ Book added successfully!";
    } else {
        $error = "⚠️ All required fields must be filled!";
    }
}

// ✅ Update book
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['update_book'])) {
    $id     = $_POST['book_id'];
    $title  = $_POST['title'];
    $author = $_POST['author'];
    $price  = $_POST['price'];
    $stock  = $_POST['stock'];
    $desc   = $_POST['description'];
    $cat    = $_POST['category'];

    // Get old photo
    $stmt_img = $conn->prepare("SELECT photo FROM books WHERE id=?");
    $stmt_img->execute([$id]);
    $old_photo = $stmt_img->fetchColumn();

    $photo_name = $old_photo;
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        if ($old_photo && file_exists('uploads/' . $old_photo)) {
            unlink('uploads/' . $old_photo);
        }
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $photo_name = uniqid('book_', true) . '.' . $ext;
        move_uploaded_file($_FILES['photo']['tmp_name'], $upload_dir . $photo_name);
    }

    $stmt = $conn->prepare("UPDATE books SET title=?, author=?, category=?, price=?, stock=?, description=?, photo=? WHERE id=?");
    $stmt->execute([$title, $author, $cat, $price, $stock, $desc, $photo_name, $id]);

    $success = "✅ Book updated successfully!";
    header("Location: manage_books.php"); // Refresh to exit edit mode
    exit;
}

// ✅ Delete book
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    $stmt_img = $conn->prepare("SELECT photo FROM books WHERE id=?");
    $stmt_img->execute([$id]);
    $photo = $stmt_img->fetchColumn();
    if ($photo && file_exists('uploads/' . $photo)) unlink('uploads/' . $photo);

    $conn->prepare("DELETE FROM books WHERE id=?")->execute([$id]);
    header("Location: manage_books.php");
    exit;
}

// ✅ Category filter
$filterCategory = isset($_GET['filter_category']) ? $_GET['filter_category'] : '';
$categories = $conn->query("SELECT DISTINCT category FROM books ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);

if ($filterCategory && $filterCategory !== "All") {
    $stmt = $conn->prepare("SELECT * FROM books WHERE category = ? ORDER BY created_at DESC");
    $stmt->execute([$filterCategory]);
    $books = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $books = $conn->query("SELECT * FROM books ORDER BY created_at ASC")->fetchAll(PDO::FETCH_ASSOC);
}

// ✅ Edit Mode
$editBook = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM books WHERE id=?");
    $stmt->execute([$id]);
    $editBook = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Books - Admin</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 0; background: #f9fafb; }
    .container { width: 85%; margin: 30px auto; }
    h1 { text-align: center; }
    .msg { padding: 10px; margin: 10px 0; border-radius: 5px; font-weight: bold; }
    .success { background: #2ecc71; color: white; }
    .error { background: #e74c3c; color: white; }
    form { background: white; padding: 20px; margin-bottom: 20px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    input, textarea, select { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ccc; border-radius: 5px; }
    button { background: #2563eb; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; }
    button:hover { background: #1d4ed8; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; box-shadow: 0 3px 10px rgba(0,0,0,0.05); }
    th, td { padding: 10px; border: 1px solid #ddd; text-align: center; }
    th { background: #1f2937; color: white; }
    a.delete { color: red; text-decoration: none; }
    a.edit { color: green; text-decoration: none; margin-right: 10px; }
    img.book-img { max-width: 70px; max-height: 90px; border-radius: 5px; }
    .back-btn { display:inline-block; margin-bottom:15px; background:#2563eb; color:white; padding:8px 14px; border-radius:6px; text-decoration:none; font-weight:bold; }
    .back-btn:hover { background:#1d4ed8; }
    .cancel-btn { display:inline-block; margin-top:10px; background:#e74c3c; color:white; padding:8px 14px; border-radius:6px; text-decoration:none; font-weight:bold; }
    .cancel-btn:hover { background:#c0392b; }
  </style>
</head>
<body>
  <div class="container">
    <a href="admin_dashboard.php" class="back-btn">← Back to Dashboard</a>
    <h1>📚 Manage Books</h1>

    <?php if(!empty($success)): ?><div class="msg success"><?= $success ?></div><?php endif; ?>
    <?php if(!empty($error)): ?><div class="msg error"><?= $error ?></div><?php endif; ?>

    <!-- ✅ Add / Update Book Form -->
    <form method="POST" enctype="multipart/form-data">
        <h2><?= $editBook ? "✏️ Edit Book (ID: ".$editBook['id'].")" : "➕ Add New Book" ?></h2>
        <?php if ($editBook): ?>
            <input type="hidden" name="book_id" value="<?= $editBook['id'] ?>">
        <?php endif; ?>
        <input type="text" name="title" placeholder="Book Title" required value="<?= $editBook['title'] ?? '' ?>">
        <input type="text" name="author" placeholder="Author" required value="<?= $editBook['author'] ?? '' ?>">
        <select name="category" required>
            <option value="">-- Select Category --</option>
            <?php foreach(["Fiction","Science","Technology","History","Other"] as $cat): ?>
                <option value="<?= $cat ?>" <?= ($editBook && $editBook['category']==$cat) ? 'selected' : '' ?>><?= $cat ?></option>
            <?php endforeach; ?>
        </select>
        <input type="number" step="0.01" name="price" placeholder="Price" required value="<?= $editBook['price'] ?? '' ?>">
        <input type="number" name="stock" placeholder="Stock Quantity" required value="<?= $editBook['stock'] ?? '' ?>">
        <textarea name="description" placeholder="Description (optional)"><?= $editBook['description'] ?? '' ?></textarea>
        <?php if ($editBook && $editBook['photo']): ?>
            <p>Current Photo:</p>
            <img src="uploads/<?= $editBook['photo'] ?>" class="book-img">
        <?php endif; ?>
        <label for="photo">Book Photo (<?= $editBook ? "Upload new to replace" : "optional" ?>)</label>
        <input type="file" name="photo" id="photo" accept="image/*">
        <button type="submit" name="<?= $editBook ? "update_book" : "add_book" ?>">
            <?= $editBook ? "💾 Update Book" : "➕ Add Book" ?>
        </button>

        <!-- ✅ Cancel button only when editing -->
        <?php if ($editBook): ?>
            <a href="manage_books.php" class="cancel-btn">❌ Cancel</a>
        <?php endif; ?>
    </form>

    <!-- ✅ Category Filter -->
    <form method="GET" class="filter-form">
        <label for="filter_category">Filter by Category:</label>
        <select name="filter_category" id="filter_category" onchange="this.form.submit()">
            <option value="All">All</option>
            <?php foreach($categories as $c): ?>
                <option value="<?= htmlspecialchars($c) ?>" <?= ($filterCategory == $c) ? 'selected' : '' ?>><?= htmlspecialchars($c) ?></option>
            <?php endforeach; ?>
        </select>
    </form>

    <!-- ✅ Book List -->
    <h2>All Books <?= $filterCategory && $filterCategory !== "All" ? " (Category: $filterCategory)" : "" ?></h2>
    <table>
      <tr>
        <th>ID</th><th>Photo</th><th>Title</th><th>Author</th><th>Category</th><th>Price</th><th>Stock</th><th>Action</th>
      </tr>
      <?php foreach($books as $b): ?>
      <tr>
        <td><?= $b['id'] ?></td>
        <td>
          <?php if(!empty($b['photo']) && file_exists('uploads/'.$b['photo'])): ?>
            <img src="uploads/<?= htmlspecialchars($b['photo']) ?>" class="book-img" alt="Book Photo">
          <?php else: ?>
            <span style="color:#888;">No Photo</span>
          <?php endif; ?>
        </td>
        <td><?= htmlspecialchars($b['title']) ?></td>
        <td><?= htmlspecialchars($b['author']) ?></td>
        <td><?= htmlspecialchars($b['category']) ?></td>
        <td>₹<?= number_format($b['price'], 2) ?></td>
        <td><?= $b['stock'] ?></td>
        <td>
          <a class="edit" href="?edit=<?= $b['id'] ?>">✏️ Edit</a>
          <a class="delete" href="?delete=<?= $b['id'] ?>" onclick="return confirm('Delete this book?')">🗑 Delete</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </table>
  </div>
</body>
</html>
