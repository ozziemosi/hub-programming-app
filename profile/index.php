<?php
include '../includes/header.php';
include '../includes/auth.php';

if (!isLoggedIn()) {
    redirect('../auth/login.php');
}

$database = new Database();
$db = $database->getConnection();

$user_id = $_SESSION['user_id'];

// Get user data
$query = "SELECT * FROM users WHERE id = ?";
$stmt = $db->prepare($query);
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Get user's purchases
$query = "SELECT b.*, up.purchase_date 
          FROM user_purchases up 
          JOIN books b ON up.book_id = b.id 
          WHERE up.user_id = ? AND up.book_id IS NOT NULL 
          ORDER BY up.purchase_date DESC";
$stmt = $db->prepare($query);
$stmt->execute([$user_id]);
$purchases = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get user's projects
$query = "SELECT * FROM projects WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute([$user_id]);
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
    <div class="profile-header">
        <div class="profile-info">
            <h1><?= htmlspecialchars($user['username']) ?>'s Profile</h1>
            <p>Member since <?= date('F Y', strtotime($user['created_at'])) ?></p>
        </div>
        <div class="profile-stats">
            <div class="stat">
                <h3><?= count($purchases) ?></h3>
                <p>Books Purchased</p>
            </div>
            <div class="stat">
                <h3><?= count($projects) ?></h3>
                <p>Projects Shared</p>
            </div>
        </div>
    </div>
    
    <div class="profile-content">
        <div class="profile-section">
            <h2>My Books</h2>
            <?php if (empty($purchases)): ?>
                <p>You haven't purchased any books yet.</p>
            <?php else: ?>
                <div class="resource-grid">
                    <?php foreach ($purchases as $book): ?>
                    <div class="resource-card">
                        <img src="../assets/images/books/<?= $book['cover_image'] ?>" 
                             alt="<?= $book['title'] ?>" class="card-image">
                        <div class="card-content">
                            <h3><?= htmlspecialchars($book['title']) ?></h3>
                            <p>Purchased: <?= date('M j, Y', strtotime($book['purchase_date'])) ?></p>
                            <a href="download.php?id=<?= $book['id'] ?>" class="btn btn-primary">Download</a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="profile-section">
            <h2>My Projects</h2>
            <a href="../projects/create.php" class="btn btn-primary">Add New Project</a>
            
            <?php if (empty($projects)): ?>
                <p>You haven't shared any projects yet.</p>
            <?php else: ?>
                <div class="projects-grid">
                    <?php foreach ($projects as $project): ?>
                    <div class="project-card">
                        <h3><?= htmlspecialchars($project['title']) ?></h3>
                        <p><?= htmlspecialchars($project['description']) ?></p>
                        <div class="project-meta">
                            <span>Views: <?= $project['views_count'] ?></span>
                            <span>Created: <?= date('M j, Y', strtotime($project['created_at'])) ?></span>
                        </div>
                        <div class="project-actions">
                            <a href="../projects/view.php?id=<?= $project['id'] ?>" class="btn btn-sm">View</a>
                            <a href="../projects/edit.php?id=<?= $project['id'] ?>" class="btn btn-sm btn-secondary">Edit</a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>