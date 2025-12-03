<?php
include '../includes/header.php';
include '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$query = "SELECT b.*, u.username as author_name 
          FROM books b 
          LEFT JOIN users u ON b.author_id = u.id 
          WHERE b.is_published = 1 
          ORDER BY b.created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
    <h1>Programming Books</h1>
    
    <div class="resource-grid">
        <?php foreach ($books as $book): ?>
        <div class="resource-card">
            <img src="../assets/images/books/<?= $book['cover_image'] ?>" 
                 alt="<?= $book['title'] ?>" class="card-image">
            <div class="card-content">
                <h3><?= htmlspecialchars($book['title']) ?></h3>
                <p>By <?= htmlspecialchars($book['author_name']) ?></p>
                <p class="price">$<?= $book['price'] ?></p>
                
                <?php if (isLoggedIn()): ?>
                    <a href="download.php?id=<?= $book['id'] ?>" class="btn btn-primary">
                        Download
                    </a>
                <?php else: ?>
                    <a href="../auth/login.php" class="btn btn-secondary">
                        Login to Download
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>