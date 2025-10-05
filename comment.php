<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    echo "LOGIN_REQUIRED";
    exit;
}

$picture_id = $_POST['picture_id'] ?? null;
$comment_text = trim($_POST['comment_text'] ?? '');
$user_id = $_SESSION['user_id'];

if ($picture_id && $comment_text) {
    $stmt = $conn->prepare("INSERT INTO comments (picture_id, user_id, comment_text) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $picture_id, $user_id, $comment_text);
    $stmt->execute();
}

// Return updated comment list
$cRes = $conn->query("SELECT c.comment_text, c.created_at, u.username 
                      FROM comments c 
                      JOIN usersaccounts u ON c.user_id = u.id 
                      WHERE picture_id = $picture_id ORDER BY c.created_at DESC");

while ($cRow = $cRes->fetch_assoc()) {
    $text = htmlspecialchars($cRow['comment_text']);
    echo "<p><strong>" . htmlspecialchars($cRow['username']) . ":</strong> $text<br>
          <small class='text-muted'>" . date("d M Y, h:i A", strtotime($cRow['created_at'])) . "</small></p>";
}
?>
