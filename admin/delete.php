<?php
include '../includes/auth.php';
include '../includes/db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $conn->prepare("SELECT image_path FROM pictures WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        $pic = $res->fetch_assoc();
        if (file_exists($pic['image_path'])) {
            unlink($pic['image_path']);
        }
        $conn->query("DELETE FROM pictures WHERE id = $id");
    }
}
header("Location: dashboard.php");
