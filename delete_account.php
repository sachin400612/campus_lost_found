<?php
// ===========================================
// DELETE ACCOUNT (USER SELF DELETE)
// ===========================================

session_start();
require_once "config/database.php";

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Start transaction (important)
$conn->begin_transaction();

try {

    // 1️⃣ Delete user's items first
    $stmt1 = $conn->prepare("DELETE FROM items WHERE user_id = ?");
    $stmt1->bind_param("i", $user_id);
    $stmt1->execute();

    // 2️⃣ Delete user account
    $stmt2 = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt2->bind_param("i", $user_id);
    $stmt2->execute();

    // Commit changes
    $conn->commit();

    // Destroy session
    session_unset();
    session_destroy();

    header("Location: index.php");
    exit();

} catch (Exception $e) {

    $conn->rollback();
    echo "Error deleting account.";
}
?>