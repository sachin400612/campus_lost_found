<?php
// =====================================
// USER DASHBOARD
// =====================================

session_start();
require_once "config/database.php";

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get latest user data
$stmt = $conn->prepare("SELECT first_name, last_name, email, profile_photo FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>

<?php include "includes/header.php"; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>Welcome, <?php echo htmlspecialchars($user['first_name'] . " " . $user['last_name']); ?></h2>
        <p class="text-muted">Manage your lost & found activity here.</p>
    </div>
    <div>
        <a href="auth/logout.php" class="btn btn-outline-danger">Logout</a>
        <br>
        <a href="delete_account.php"
   class="btn btn-outline-danger mt-3"
   onclick="return confirm('Are you sure you want to delete your account permanently?')">
   Delete My Account
        </a>
    </div>
    
    

</div>



<!-- Profile Section -->
<div class="card mb-4 p-3">
    <div class="d-flex align-items-center">
        <img src="uploads/<?php echo htmlspecialchars($user['profile_photo']); ?>" 
             class="rounded-circle me-4"
             width="100" height="100"
             style="object-fit:cover; border:2px solid #007bff;">

        <div>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>

            <!-- Upload Photo -->
            <form action="upload_photo.php" method="POST" enctype="multipart/form-data">
                <input type="file" name="profile_photo" class="form-control mb-2" required>
                <button class="btn btn-sm btn-primary">Change Photo</button>
            </form>
        </div>
    </div>
</div>

<!-- Action Buttons -->
<div class="row g-3">
    <div class="col-md-4">
        <a href="post_item.php" class="btn btn-primary w-100">➕ Post Lost/Found Item</a>
    </div>
    <div class="col-md-4">
        <a href="view_items.php" class="btn btn-success w-100">👀 View All Items</a>
    </div>
    <div class="col-md-4">
        <a href="my_posts.php" class="btn btn-warning w-100">📋 My Posts</a>
    </div>
</div>

<div class="alert alert-info mt-4">
    💡 Tip: Use clear images and accurate details when posting.
</div>

<?php include "includes/footer.php"; ?>