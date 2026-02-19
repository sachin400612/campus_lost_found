<?php
// ===========================================
// ADMIN DASHBOARD
// ===========================================

session_start();
require_once "config/database.php";

// Must be logged in AND admin
if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] != 1) {
    die("Access denied.");
}
?>

<?php include "includes/header.php"; ?>

<h2>Admin Dashboard</h2>

<!-- ================= USERS SECTION ================= -->
<h4 class="mt-4">All Users</h4>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>

<?php
$users = $conn->query("SELECT * FROM users");

while ($user = $users->fetch_assoc()):
?>

<tr>
    <td><?php echo $user['id']; ?></td>
    <td><?php echo htmlspecialchars($user['first_name'] . " " . $user['last_name']); ?></td>
    <td><?php echo htmlspecialchars($user['email']); ?></td>
    <td>
        <?php if ($user['is_admin'] != 1): ?>
        <a href="delete_user.php?id=<?php echo $user['id']; ?>"
           class="btn btn-danger btn-sm"
           onclick="return confirm('Delete this user?')">
           Delete
        </a>
        <?php endif; ?>
    </td>
</tr>

<?php endwhile; ?>

    </tbody>
</table>


<!-- ================= ITEMS SECTION ================= -->
<h4 class="mt-4">All Items</h4>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Category</th>
            <th>User ID</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>

<?php
$items = $conn->query("SELECT * FROM items ORDER BY post_date DESC");

while ($item = $items->fetch_assoc()):
?>

<tr>
    <td><?php echo $item['id']; ?></td>
    <td><?php echo htmlspecialchars($item['title']); ?></td>
    <td><?php echo htmlspecialchars($item['category']); ?></td>
    <td><?php echo $item['user_id']; ?></td>
    <td>
        <a href="delete_item_admin.php?id=<?php echo $item['id']; ?>"
           class="btn btn-danger btn-sm"
           onclick="return confirm('Delete this item?')">
           Delete
        </a>
    </td>
</tr>

<?php endwhile; ?>

    </tbody>
</table>

<?php include "includes/footer.php"; ?>