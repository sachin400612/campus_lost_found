<?php
// ===========================================
// DELETE USER (ADMIN ONLY)
// ===========================================

session_start();
require_once "config/database.php";

if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] != 1) {
    die("Access denied.");
}

$id = intval($_GET['id'] ?? 0);

// Prevent deleting self
if ($id == $_SESSION['user_id']) {
    die("You cannot delete yourself.");
}

$stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: admin_dashboard.php");
exit();
?>