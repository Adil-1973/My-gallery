<?php
session_start();
include '../includes/auth.php';
include 'includes/db.php';



$user_id = $_SESSION['user_id'];
$picture_id = $_POST['picture_id'];

// Prevent duplicate like
$check = $conn->prepare("SELECT * FROM likes WHERE user_id = ? AND picture_id = ?");
$check->bind_param("ii", $user_id, $picture_id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows === 0) {
    $stmt = $conn->prepare("INSERT INTO likes (user_id, picture_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $user_id, $picture_id);
    $stmt->execute();
}

header("Location: dashboard.php");
exit;
