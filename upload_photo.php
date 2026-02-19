<?php
// =====================================
// PROFILE PHOTO UPLOAD
// =====================================

session_start();
require_once "config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === 0) {

    $fileName = uniqid() . "_" . basename($_FILES['profile_photo']['name']);
    $targetPath = "uploads/" . $fileName;

    // Check if file is image
    if (getimagesize($_FILES['profile_photo']['tmp_name']) === false) {
        die("Only image files allowed.");
    }

    if (move_uploaded_file($_FILES['profile_photo']['tmp_name'], $targetPath)) {

        $stmt = $conn->prepare("UPDATE users SET profile_photo = ? WHERE id = ?");
        $stmt->bind_param("si", $fileName, $user_id);
        $stmt->execute();

        header("Location: dashboard.php");
        exit();

    } else {
        echo "Upload failed.";
    }

} else {
    echo "No file selected.";
}
?>