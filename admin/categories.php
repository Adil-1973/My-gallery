<?php
include '../includes/auth.php';
include '../includes/db.php';

// Handle add
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    if (!empty($name)) {
        $stmt = $conn->prepare("INSERT INTO categories (name, created_at) VALUES (?, NOW())");
        $stmt->bind_param("s", $name);
        $stmt->execute();
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM categories WHERE id = $id");
}

// Fetch categories
$categories = $conn->query("SELECT * FROM categories ORDER BY name");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Categories</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>Manage Categories</h2>
    <form method="POST" class="mb-4">
        <div class="row g-2">
            <div class="col-md-6">
                <input type="text" name="name" class="form-control" placeholder="New Category Name" required>
            </div>
            <div class="col-md-2">
                <button type="submit" name="add" class="btn btn-primary">Add</button>
            </div>
            <div class="col-md-4 text-end">
                <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
            </div>
        </div>
    </form>

    <ul class="list-group">
        <?php while ($cat = $categories->fetch_assoc()): ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <?= htmlspecialchars($cat['name']) ?>
                <a href="?delete=<?= $cat['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this category?')">Delete</a>
            </li>
        <?php endwhile; ?>
    </ul>
</div>
</body>
</html>
