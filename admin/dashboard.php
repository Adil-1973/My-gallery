<?php
include '../includes/auth.php';
include '../includes/db.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-dark bg-dark px-3">
    <a class="navbar-brand" href="#">Gallery Admin</a>
    <a href="logout.php" class="btn btn-outline-light">Logout</a>
</nav>

<div class="container mt-4">
    <div class="mb-3">
        <a href="upload.php" class="btn btn-success">Upload New Image</a>
        <a href="categories.php" class="btn btn-secondary">Manage Categories</a>
        <a href="add_user.php" class="btn btn-info">Add user</a>

    </div>
    <div class="row">
        <?php
        $res = $conn->query("SELECT pictures.*, categories.name AS category FROM pictures JOIN categories ON pictures.category_id = categories.id ORDER BY uploaded_at DESC");
        while ($row = $res->fetch_assoc()) {
    echo '<div class="col-md-4 mb-4">
            <div class="card">
                <img src="../' . $row['image_path'] . '" class="card-img-top" alt="">
                <div class="card-body">
                    <h5 class="card-title">' . htmlspecialchars($row['category']) . '</h5>
                    <p class="card-text">' . htmlspecialchars($row['image_text']) . '</p>
                    <a href="edit.php?id=' . $row['id'] . '" class="btn btn-warning btn-sm">Edit</a>
                    <a href="delete.php?id=' . $row['id'] . '" class="btn btn-danger btn-sm" onclick="return confirm(\'Delete this image?\')">Delete</a>
                </div>';

    // Fetch comments for this image
    $pic_id = $row['id'];
    $cRes = $conn->query("SELECT c.id, c.comment_text, c.created_at, u.username 
                          FROM comments c 
                          JOIN usersaccounts u ON c.user_id = u.id 
                          WHERE picture_id = $pic_id 
                          ORDER BY c.created_at DESC");

    echo '<div class="card-footer bg-light">';
    echo '<h6 class="mb-2">Comments</h6>';
    if ($cRes->num_rows > 0) {
        while ($cRow = $cRes->fetch_assoc()) {
            echo '<div class="mb-2 border rounded p-2 bg-white">
                    <strong>' . htmlspecialchars($cRow['username']) . ':</strong> ' . htmlspecialchars($cRow['comment_text']) . '<br>
                    <small class="text-muted">' . date("d M Y, h:i A", strtotime($cRow['created_at'])) . '</small><br>
                    <a href="delete_comment.php?id=' . $cRow['id'] . '" class="text-danger small" onclick="return confirm(\'Delete this comment?\')">🗑 Delete</a>
                  </div>';
        }
    } else {
        echo '<p class="text-muted">No comments yet.</p>';
    }
    echo '</div>'; // end card-footer

    echo '</div></div>'; // end card & col
}
        ?>
    </div>
</div>
</body>
</html>
