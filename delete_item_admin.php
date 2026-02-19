<?php
// ===========================================
// DELETE ITEM BY ADMIN
// ===========================================

session_start();
require_once "config/database.php";

if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] != 1) {
    die("Access denied.");
}

$id = intval($_GET['id'] ?? 0);

$stmt = $conn->prepare("DELETE FROM items WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: admin_dashboard.php");
exit();
?>