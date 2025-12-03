<?php
include '../config/database.php';
include '../includes/functions.php';

if (!isLoggedIn()) {
    redirect('../auth/login.php');
}

$database = new Database();
$db = $database->getConnection();

if (!isset($_GET['id'])) {
    redirect('index.php');
}

$book_id = $_GET['id'];

// Get book details
$query = "SELECT * FROM books WHERE id = ? AND is_published = 1";
$stmt = $db->prepare($query);
$stmt->execute([$book_id]);
$book = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$book) {
    die("Book not found or not available");
}

// Check if user has purchased the book or is admin
if ($_SESSION['role'] !== 'admin') {
    $query = "SELECT id FROM user_purchases WHERE user_id = ? AND book_id = ?";
    $stmt = $db->prepare($query);
    $stmt->execute([$_SESSION['user_id'], $book_id]);
    
    if ($stmt->rowCount() === 0) {
        // Record purchase
        $query = "INSERT INTO user_purchases (user_id, book_id, amount) VALUES (?, ?, ?)";
        $stmt = $db->prepare($query);
        $stmt->execute([$_SESSION['user_id'], $book_id, $book['price']]);
    }
}

// Update download count
$query = "UPDATE books SET download_count = download_count + 1 WHERE id = ?";
$stmt = $db->prepare($query);
$stmt->execute([$book_id]);

// Serve file for download
$file_path = '../assets/books/' . $book['file_path'];
$file_name = $book['slug'] . '.pdf';

if (file_exists($file_path)) {
    header('Content-Description: File Transfer');
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . $file_name . '"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($file_path));
    readfile($file_path);
    exit;
} else {
    die("File not found");
}
?>