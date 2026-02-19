<?php
session_start();
require_once "config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$id = intval($_GET['id'] ?? 0);

// Update only if owner
$stmt = $conn->prepare("
    UPDATE items 
    SET status = 'Recovered' 
    WHERE id = ? AND user_id = ?
");

$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();

header("Location: my_posts.php");
exit();
?>