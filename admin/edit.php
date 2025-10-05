<?php
include '../includes/auth.php';
include '../includes/db.php';

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM pictures WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$picture = $result->fetch_assoc();

if (!$picture) {
    echo "Image not found.";
    exit();
}

// Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $text = $_POST['text'];
    $category = $_POST['category'];

    $update = $conn->prepare("UPDATE pictures SET image_text = ?, category_id = ? WHERE id = ?");
    $update->bind_param("sii", $text, $category, $id);
    $update->execute();

    header("Location: dashboard.php");
    exit();
}

$categories = $conn->query("SELECT * FROM categories ORDER BY name");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Image</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>Edit Image Info</h2>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Image Text</label>
            <textarea name="text" class="form-control" required><?= htmlspecialchars($picture['image_text']) ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category" class="form-select">
                <?php while ($cat = $categories->fetch_assoc()): ?>
                    <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $picture['category_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>
