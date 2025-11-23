<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'user') {
    header("Location: login.php");
    exit;
}

$user_id = (int)$_SESSION['user']['id'];
$book_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$qty     = isset($_GET['qty']) ? (int)$_GET['qty'] : 1;

// Validate book
$stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
$stmt->execute([$book_id]);
$book = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$book) {
    $_SESSION['flash_error'] = "Invalid book selected.";
    header("Location: index.php");
    exit;
}

// ✅ Prevent adding more than stock
if ($qty > $book['stock']) {
    $_SESSION['flash_error'] = "Only {$book['stock']} copies available in stock.";
    header("Location: index.php");
    exit;
}

// ✅ Check if book already exists in cart
$stmt = $pdo->prepare("SELECT * FROM cart WHERE user_id = ? AND book_id = ?");
$stmt->execute([$user_id, $book_id]);
$cart_item = $stmt->fetch(PDO::FETCH_ASSOC);

if ($cart_item) {
    // Update existing cart item
    $new_qty = $cart_item['quantity'] + $qty;

    if ($new_qty > $book['stock']) {
        $new_qty = $book['stock']; // prevent over-stock
    }

    $total_price = $new_qty * $book['price'];

    $stmt = $pdo->prepare("UPDATE cart SET quantity = ?, total_price = ? WHERE user_id = ? AND book_id = ?");
    $stmt->execute([$new_qty, $total_price, $user_id, $book_id]);

    $_SESSION['flash_success'] = "Cart updated successfully.";
} else {
    // Insert new cart item
    $total_price = $qty * $book['price'];

    $stmt = $pdo->prepare("INSERT INTO cart (user_id, book_id, quantity, total_price) VALUES (?, ?, ?, ?)");
    $stmt->execute([$user_id, $book_id, $qty, $total_price]);

    $_SESSION['flash_success'] = "Book added to cart.";
}

header("Location: cart.php");
exit;
?>
