<?php
session_start();
require('fpdf/fpdf.php');

// Check if user is logged in
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'user') {
    header("Location: login.php");
    exit;
}

$conn = new PDO("mysql:host=localhost;dbname=bookstore", "root", "");
$user_id = (int) $_SESSION['user']['id'];

// Fetch cart items
$stmt = $conn->prepare("SELECT c.book_id, c.quantity, b.title, b.price 
                        FROM cart c 
                        JOIN books b ON c.book_id = b.id 
                        WHERE c.user_id = ?");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Generate random tracking ID and delivery date
$tracking_id = strtoupper(substr(md5(time()), 0, 8));
$delivery_date = date("d M Y", strtotime("+5 days"));

$pdf = new FPDF();
$pdf->AddPage();

// -------- HEADER -----------
$pdf->SetFont('Arial','B',18);
$pdf->SetTextColor(33,37,41); // Dark text
$pdf->Cell(0,12,'📚 My Bookstore - Order Receipt',0,1,'C');
$pdf->Ln(3);
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,8,'Tracking ID: '.$tracking_id,0,1);
$pdf->Cell(0,8,'Delivery Date: '.$delivery_date,0,1);
$pdf->Cell(0,8,'Payment Mode: Cash on Delivery',0,1);
$pdf->Ln(10);

// -------- TABLE HEADER -----------
$pdf->SetFont('Arial','B',12);
$pdf->SetFillColor(52,152,219); // Blue background
$pdf->SetTextColor(255,255,255); // White text
$pdf->Cell(80,10,'Book Title',1,0,'C',true);
$pdf->Cell(30,10,'Qty',1,0,'C',true);
$pdf->Cell(40,10,'Price (Rs.)',1,0,'C',true);
$pdf->Cell(40,10,'Total (Rs.)',1,1,'C',true);

$pdf->SetFont('Arial','',12);
$pdf->SetTextColor(0,0,0); // Back to black text

$grand_total = 0;
foreach ($cart_items as $item) {
    $total = $item['price'] * $item['quantity'];
    $grand_total += $total;
    $pdf->Cell(80,10,$item['title'],1);
    $pdf->Cell(30,10,$item['quantity'],1,0,'C');
    $pdf->Cell(40,10,number_format($item['price'],2),1,0,'R');
    $pdf->Cell(40,10,number_format($total,2),1,1,'R');
}

// -------- GRAND TOTAL -----------
$pdf->SetFont('Arial','B',12);
$pdf->SetFillColor(231,76,60); // Red background
$pdf->SetTextColor(255,255,255); // White text
$pdf->Cell(150,10,'Grand Total',1,0,'R',true);
$pdf->Cell(40,10,'Rs. '.number_format($grand_total,2),1,1,'C',true);

// -------- FOOTER -----------
$pdf->Ln(15);
$pdf->SetFont('Arial','I',10);
$pdf->SetTextColor(100,100,100);
$pdf->Cell(0,10,'Thank you for shopping with My Bookstore!',0,1,'C');
$pdf->Cell(0,10,'For queries, contact: support@mybookstore.com',0,1,'C');

$pdf->Output('D','receipt.pdf'); // D = Force Download
exit;
?>

