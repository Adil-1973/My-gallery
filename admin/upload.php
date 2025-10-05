<?php
include '../includes/auth.php';
include '../includes/db.php';

// Handle upload
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $text = $_POST['text'];
    $category_id = $_POST['category'];
    $image = $_FILES['image'];

    if ($image['error'] == 0) {
        $targetDir = "../uploads/";
        $fileName = time() . "_" . basename($image["name"]);
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($image["tmp_name"], $targetFile)) {
            $stmt = $conn->prepare("INSERT INTO pictures (category_id, image_path, image_text, uploaded_at) VALUES (?, ?, ?, NOW())");
            $stmt->bind_param("iss", $category_id, $targetFile, $text);
            $stmt->execute();
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Failed to upload image.";
        }
    } else {
        $error = "Please select a valid image.";
    }
}

// Fetch categories
$categories = $conn->query("SELECT * FROM categories ORDER BY name");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload Image</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>Upload Image</h2>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="text" class="form-label">Image Text</label>
            <textarea name="text" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label for="category" class="form-label">Category</label>
            <select name="category" class="form-select" required>
                <?php while ($cat = $categories->fetch_assoc()): ?>
                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="image" class="form-label">Choose Image</label>
            <input type="file" name="image" class="form-control"  required>
        </div>
        <button type="submit" class="btn btn-primary">Upload</button>
        <a href="dashboard.php" class="btn btn-secondary">Back</a>
    </form>
</div>
</body>
</html>
