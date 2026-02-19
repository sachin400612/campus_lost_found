<?php
// =======================================
// SAVE ITEM LOGIC
// =======================================

session_start();
require_once "config/database.php";

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get form data safely
$title       = trim($_POST['title']);
$description = trim($_POST['description']);
$location    = trim($_POST['location']);
$category    = $_POST['category'];

// Expiry: 5 days from now
$expires_at = date('Y-m-d H:i:s', strtotime('+5 days'));

$image_path = NULL;

// Handle image upload (optional)
if (!empty($_FILES['image']['name'])) {

    if (getimagesize($_FILES['image']['tmp_name']) === false) {
        die("Only image files allowed.");
    }

    $fileName = uniqid() . "_" . basename($_FILES['image']['name']);
    $target   = "uploads/" . $fileName;

    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        $image_path = $target;
    }
}

// Insert using prepared statement
$stmt = $conn->prepare("
    INSERT INTO items
    (user_id, title, description, location, category, image_path, expires_at)
    VALUES (?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "issssss",
    $user_id,
    $title,
    $description,
    $location,
    $category,
    $image_path,
    $expires_at
);

$stmt->execute();

header("Location: view_items.php");
exit();
?>