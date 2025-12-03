<?php
include '../includes/header.php';
include '../includes/auth.php';

if (!isAdmin()) {
    redirect('../index.php');
}

$database = new Database();
$db = $database->getConnection();

// Handle book actions
if ($_POST && isset($_POST['action'])) {
    switch ($_POST['action']) {
        case 'add_book':
            $title = sanitizeInput($_POST['title']);
            $description = sanitizeInput($_POST['description']);
            $price = sanitizeInput($_POST['price']);
            $category = sanitizeInput($_POST['category']);
            $author_id = $_SESSION['user_id'];
            
            // Handle file upload
            $cover_image = '';
            if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === 0) {
                $cover_image = uploadFile($_FILES['cover_image'], '../assets/images/books/');
            }
            
            $file_path = '';
            if (isset($_FILES['book_file']) && $_FILES['book_file']['error'] === 0) {
                $file_path = uploadFile($_FILES['book_file'], '../assets/books/');
            }
            
            $slug = strtolower(str_replace(' ', '-', $title)) . '-' . uniqid();
            
            $query = "INSERT INTO books (title, slug, description, author_id, price, category, cover_image, file_path) 
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $db->prepare($query);
            $stmt->execute([$title, $slug, $description, $author_id, $price, $category, $cover_image, $file_path]);
            
            break;
            
        case 'delete_book':
            $book_id = $_POST['book_id'];
            $query = "DELETE FROM books WHERE id = ?";
            $stmt = $db->prepare($query);
            $stmt->execute([$book_id]);
            break;
            
        case 'toggle_publish':
            $book_id = $_POST['book_id'];
            $query = "UPDATE books SET is_published = NOT is_published WHERE id = ?";
            $stmt = $db->prepare($query);
            $stmt->execute([$book_id]);
            break;
    }
}

// Fetch all books
$query = "SELECT b.*, u.username as author_name FROM books b LEFT JOIN users u ON b.author_id = u.id ORDER BY b.created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="admin-dashboard">
    <div class="sidebar">
        <h3>Admin Panel</h3>
        <ul class="menu">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="books.php" class="active">Manage Books</a></li>
            <li><a href="courses.php">Manage Courses</a></li>
            <li><a href="users.php">Manage Users</a></li>
            <li><a href="projects.php">Manage Projects</a></li>
        </ul>
    </div>
    
    <div class="main-content">
        <div class="admin-header">
            <h1>Manage Books</h1>
            <button class="btn btn-primary" onclick="toggleBookForm()">Add New Book</button>
        </div>
        
        <!-- Add Book Form -->
        <div id="bookForm" class="form-modal" style="display: none;">
            <form method="POST" enctype="multipart/form-data" class="modal-content">
                <h3>Add New Book</h3>
                
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" required>
                </div>
                
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="4" required></textarea>
                </div>
                
                <div class="form-group">
                    <label>Price ($)</label>
                    <input type="number" name="price" step="0.01" required>
                </div>
                
                <div class="form-group">
                    <label>Category</label>
                    <select name="category" required>
                        <option value="web-development">Web Development</option>
                        <option value="mobile-development">Mobile Development</option>
                        <option value="data-science">Data Science</option>
                        <option value="machine-learning">Machine Learning</option>
                        <option value="programming-languages">Programming Languages</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Cover Image</label>
                    <input type="file" name="cover_image" accept="image/*">
                </div>
                
                <div class="form-group">
                    <label>Book File (PDF)</label>
                    <input type="file" name="book_file" accept=".pdf" required>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="toggleBookForm()">Cancel</button>
                    <button type="submit" name="action" value="add_book" class="btn btn-primary">Add Book</button>
                </div>
            </form>
        </div>
        
        <!-- Books Table -->
        <div class="admin-table">
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Price</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Downloads</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($books as $book): ?>
                    <tr>
                        <td><?= htmlspecialchars($book['title']) ?></td>
                        <td><?= htmlspecialchars($book['author_name']) ?></td>
                        <td>$<?= $book['price'] ?></td>
                        <td><?= ucfirst(str_replace('-', ' ', $book['category'])) ?></td>
                        <td>
                            <span class="status <?= $book['is_published'] ? 'published' : 'draft' ?>">
                                <?= $book['is_published'] ? 'Published' : 'Draft' ?>
                            </span>
                        </td>
                        <td><?= $book['download_count'] ?></td>
                        <td class="actions">
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
                                <button type="submit" name="action" value="toggle_publish" 
                                        class="btn btn-sm <?= $book['is_published'] ? 'btn-warning' : 'btn-success' ?>">
                                    <?= $book['is_published'] ? 'Unpublish' : 'Publish' ?>
                                </button>
                            </form>
                            
                            <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure?')">
                                <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
                                <button type="submit" name="action" value="delete_book" class="btn btn-sm btn-danger">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function toggleBookForm() {
    const form = document.getElementById('bookForm');
    form.style.display = form.style.display === 'none' ? 'block' : 'none';
}
</script>

<?php include '../includes/footer.php'; ?>