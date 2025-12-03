<?php
include '../includes/header.php';
include '../includes/auth.php';

if (!isAdmin()) {
    redirect('../index.php');
}

$database = new Database();
$db = $database->getConnection();

// Get stats
$users_count = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
$books_count = $db->query("SELECT COUNT(*) FROM books")->fetchColumn();
$courses_count = $db->query("SELECT COUNT(*) FROM courses")->fetchColumn();
$projects_count = $db->query("SELECT COUNT(*) FROM projects")->fetchColumn();
?>

<div class="admin-dashboard">
    <div class="sidebar">
        <h3>Admin Panel</h3>
        <ul class="menu">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="books.php">Manage Books</a></li>
            <li><a href="courses.php">Manage Courses</a></li>
            <li><a href="users.php">Manage Users</a></li>
            <li><a href="projects.php">Manage Projects</a></li>
        </ul>
    </div>
    
    <div class="main-content">
        <h1>Dashboard Overview</h1>
        
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Users</h3>
                <p><?= $users_count ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Books</h3>
                <p><?= $books_count ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Courses</h3>
                <p><?= $courses_count ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Projects</h3>
                <p><?= $projects_count ?></p>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>