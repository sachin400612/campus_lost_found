<?php
// ===========================================
// EDIT ITEM PAGE
// ===========================================

session_start();
require_once "config/database.php";

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get item ID safely
$id = intval($_GET['id'] ?? 0);

// Get item and verify ownership
$stmt = $conn->prepare("SELECT * FROM items WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Unauthorized access.");
}

$item = $result->fetch_assoc();

// If form submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title       = trim($_POST['title']);
    $description = trim($_POST['description']);
    $location    = trim($_POST['location']);
    $category    = $_POST['category'];

    $update = $conn->prepare("
        UPDATE items
        SET title=?, description=?, location=?, category=?
        WHERE id=? AND user_id=?
    ");

    $update->bind_param(
        "ssssii",
        $title,
        $description,
        $location,
        $category,
        $id,
        $user_id
    );

    $update->execute();

    header("Location: view_items.php");
    exit();
}
?>

<?php include "includes/header.php"; ?>

<h3>Edit Item</h3>

<form method="POST">

    <input type="text"
           name="title"
           value="<?php echo htmlspecialchars($item['title']); ?>"
           class="form-control mb-3"
           required>

    <textarea name="description"
              class="form-control mb-3"
              required><?php echo htmlspecialchars($item['description']); ?></textarea>

    <input type="text"
           name="location"
           value="<?php echo htmlspecialchars($item['location']); ?>"
           class="form-control mb-3"
           required>

    <select name="category" class="form-control mb-3">
        <option value="Lost"  <?php if($item['category']=="Lost") echo "selected"; ?>>Lost</option>
        <option value="Found" <?php if($item['category']=="Found") echo "selected"; ?>>Found</option>
    </select>

    <button class="btn btn-primary">Update</button>

</form>

<a href="view_items.php" class="btn btn-secondary mt-3">
    ⬅ Back
</a>

<?php include "includes/footer.php"; ?>