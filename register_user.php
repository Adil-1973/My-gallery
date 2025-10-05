<?php
session_start();
include 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['username'])) {
    $username = trim($_POST['username']);
    $stmt = $conn->prepare("INSERT INTO usersaccounts (username) VALUES (?)");
    $stmt->bind_param("s", $username);
    $stmt->execute();

    $_SESSION['user_id'] = $stmt->insert_id;
    $_SESSION['username'] = $username;

    echo "OK";
}
?>