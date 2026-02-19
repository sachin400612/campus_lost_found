<?php
// =======================================
// POST ITEM PAGE
// =======================================

session_start();

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}
?>

<?php include "includes/header.php"; ?>

<h2 class="mb-4">Post Lost or Found Item</h2>

<form action="save_item.php" method="POST" enctype="multipart/form-data">

    <!-- Title -->
    <input type="text" name="title" class="form-control mb-3"
           placeholder="Item Title" required>

    <!-- Description -->
    <textarea name="description" class="form-control mb-3"
              placeholder="Item Details" required></textarea>

    <!-- Location -->
    <input type="text" name="location" class="form-control mb-3"
           placeholder="Location (Library, Canteen, etc.)" required>

    <!-- Category -->
    <select name="category" class="form-control mb-3" required>
        <option value="Lost">Lost</option>
        <option value="Found">Found</option>
    </select>

    <!-- Image -->
    <input type="file" name="image" class="form-control mb-3">

    <button class="btn btn-primary">Submit</button>
</form>

<a href="dashboard.php" class="btn btn-secondary mt-3">⬅ Back to Dashboard</a>

<?php include "includes/footer.php"; ?>