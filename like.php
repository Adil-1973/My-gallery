<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    echo "LOGIN_REQUIRED";
    exit;
}

$user_id = $_SESSION['user_id'];
$picture_id = $_POST['picture_id'] ?? null;

if ($picture_id) {
    // Prevent duplicate likes
    $check = $conn->prepare("SELECT id FROM likes WHERE picture_id = ? AND user_id = ?");
    $check->bind_param("ii", $picture_id, $user_id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows === 0) {
        $stmt = $conn->prepare("INSERT INTO likes (picture_id, user_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $picture_id, $user_id);
        $stmt->execute();
    }

    $result = $conn->query("SELECT COUNT(*) AS total FROM likes WHERE picture_id = $picture_id");
    echo $result->fetch_assoc()['total'] . " likes";
}
?>
