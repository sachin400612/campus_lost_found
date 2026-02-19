<?php
// ===========================================
// MY POSTS PAGE
// Shows only logged-in user's items
// ===========================================

session_start();
require_once "config/database.php";

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user's posts
$stmt = $conn->prepare("
    SELECT * FROM items
    WHERE user_id = ?
    ORDER BY post_date DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<?php include "includes/header.php"; ?>

<h2 class="mb-4">📋 My Lost & Found Posts</h2>

<?php if ($result->num_rows > 0): ?>

<div class="row">

<?php while ($row = $result->fetch_assoc()): ?>

    <div class="col-md-4 mb-4">
        <div class="card shadow-sm">

            <?php if (!empty($row['image_path'])): ?>
                <a href="<?php echo htmlspecialchars($row['image_path']); ?>" target="_blank">
                    <img src="<?php echo htmlspecialchars($row['image_path']); ?>"
                         class="card-img-top"
                         style="height:200px; object-fit:cover;">
                </a>
            <?php endif; ?>

            <div class="card-body">

                <h5><?php echo htmlspecialchars($row['title']); ?></h5>

                <p><?php echo htmlspecialchars($row['description']); ?></p>

                <p>
                    <strong><?php echo htmlspecialchars($row['category']); ?></strong>
                    at <?php echo htmlspecialchars($row['location']); ?>
                </p>

                <p class="text-muted mb-0">
                    <small>
                        Posted: <?php echo date('d M Y', strtotime($row['post_date'])); ?>
                    </small>
                </p>

                <p class="text-muted">
                    <small>
                        Expires: <?php echo date('d M Y', strtotime($row['expires_at'])); ?>
                    </small>
                </p>

                <?php if (strtotime($row['expires_at']) < time()): ?>
                    <span class="badge bg-secondary">Expired</span>
                <?php endif; ?>

                <a href="edit_item.php?id=<?php echo $row['id']; ?>"
                   class="btn btn-warning btn-sm mt-2">
                   Edit
                </a>

                <a href="delete_item.php?id=<?php echo $row['id']; ?>"
                   class="btn btn-danger btn-sm mt-2"
                   onclick="return confirm('Are you sure?')">
                   Delete
                </a>

                <?php if ($row['status'] == 'Active'): ?>
                <a href="mark_recovered.php?id=<?php echo $row['id']; ?>"
                class="btn btn-success btn-sm mt-2">
                Mark as Recovered
                </a>
                <?php endif; ?>

            </div>
        </div>
    </div>

<?php endwhile; ?>

</div>

<?php else: ?>

<div class="alert alert-info">
    You haven't posted any items yet.
</div>

<?php endif; ?>

<a href="dashboard.php" class="btn btn-secondary mt-4">
    ⬅ Back to Dashboard
</a>

<?php include "includes/footer.php"; ?>