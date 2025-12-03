// projects/index.php - Project showcase
<?php
// Display featured projects with filtering by technology
$query = "SELECT p.*, u.username 
          FROM projects p 
          LEFT JOIN users u ON p.user_id = u.id 
          WHERE p.is_featured = 1 
          ORDER BY p.views_count DESC";
?>

### Search and Filter System
```php
// includes/search.php
function searchResources($keyword, $type, $category = null) {
    global $db;
    
    $sql = "";
    $params = ["%$keyword%"];
    
    switch($type) {
        case 'books':
            $sql = "SELECT * FROM books WHERE title LIKE ? OR description LIKE ?";
            $params[] = "%$keyword%";
            break;
        case 'courses':
            $sql = "SELECT * FROM courses WHERE title LIKE ? OR description LIKE ?";
            $params[] = "%$keyword%";
            break;
    }
    
    if ($category) {
        $sql .= " AND category = ?";
        $params[] = $category;
    }
    
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}