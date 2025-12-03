<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hub Programming Resources</title>
    <link rel="stylesheet" href="assets/css/style.scss">
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">
                    <a href="index.php">HubProgramming</a>
                </div>
                
                <ul class="nav-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="books/">Books</a></li>
                    <li><a href="courses/">Courses</a></li>
                    <li><a href="projects/">Projects</a></li>
                    
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="user-menu">
                            <a href="#" class="user-toggle"><?= htmlspecialchars($_SESSION['username']) ?> ▼</a>
                            <div class="user-dropdown">
                                <a href="profile/">My Profile</a>
                                <?php if ($_SESSION['role'] === 'admin'): ?>
                                    <a href="admin/dashboard.php">Admin Panel</a>
                                <?php endif; ?>
                                <a href="auth/logout.php">Logout</a>
                            </div>
                        </li>
                    <?php else: ?>
                        <li><a href="auth/login.php">Login</a></li>
                        <li><a href="auth/register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>