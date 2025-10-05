<?php
include '../includes/auth.php';
include '../includes/db.php';

if (isset($_GET['id'])) {
    $comment_id = intval($_GET['id']);

    $stmt = $conn->prepare("DELETE FROM comments WHERE id = ?");
    $stmt->bind_param("i", $comment_id);
    $stmt->execute();

    header("Location: dashboard.php?msg=comment_deleted");
    exit();
} else {
           header("Location: dashboard.php");
echo "Invalid comment ID.";
    
}
