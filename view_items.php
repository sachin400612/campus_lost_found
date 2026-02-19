<?php
// ===========================================
// VIEW ALL ITEMS WITH SEARCH & FILTER
// ===========================================

session_start();
require_once "config/database.php";

// Get search values
$search   = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';

// Base query
$sql = "SELECT items.*, users.email, users.first_name, users.last_name, users.phone
        FROM items
        JOIN users ON items.user_id = users.id
        WHERE items.expires_at > NOW()";
$params = [];
$types  = "";

// Search filter
if (!empty($search)) {
    $sql .= " AND title LIKE ?";
    $searchParam = "%" . $search . "%";
    $params[] = $searchParam;
    $types .= "s";
}

// Category filter
if (!empty($category)) {
    $sql .= " AND category = ?";
    $params[] = $category;
    $types .= "s";
}

$sql .= " ORDER BY post_date DESC";

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<?php include "includes/header.php"; ?>

<h2 class="mb-4">All Lost and Found Items</h2>

<!-- SEARCH FORM -->
<form method="GET" class="mb-4">
    <div class="row g-2">
        <div class="col-md-5">
            <input type="text" name="search"
                   class="form-control"
                   placeholder="Search by title"
                   value="<?php echo htmlspecialchars($search); ?>">
        </div>

        <div class="col-md-3">
            <select name="category" class="form-control">
                <option value="">All Categories</option>
                <option value="Lost"  <?php if($category=="Lost") echo "selected"; ?>>Lost</option>
                <option value="Found" <?php if($category=="Found") echo "selected"; ?>>Found</option>
            </select>
        </div>

        <div class="col-md-2">
            <button class="btn btn-primary w-100">Search</button>
        </div>
    </div>
</form>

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

                <button class="btn btn-outline-primary btn-sm mt-2"
                onclick="showContact(
                '<?php echo htmlspecialchars($row['first_name']); ?>',
                '<?php echo htmlspecialchars($row['last_name']); ?>',
                '<?php echo htmlspecialchars($row['email']); ?>',
                '<?php echo htmlspecialchars($row['phone']); ?>'
                )">

                
                📩 Contact Owner
                </button>

                <script>
                function showContact(firstName, lastName, email, phone) {
                alert(
                "Contact: " + firstName + " " + lastName +
                "\nEmail: " + email +
                "\nPhone: " + phone
                );
                }
                </script>

                <?php
                $cleanPhone = preg_replace('/[^0-9]/', '', $row['phone']);
                $whatsappNumber = "91" . $cleanPhone; // India country code
                $message = urlencode("Hi, I saw your item '" . $row['title'] . "' on Campus Lost & Found.");
                ?>

                <a href="https://wa.me/<?php echo $whatsappNumber; ?>?text=<?php echo $message; ?>"
                target="_blank"
                class="btn btn-success btn-sm mt-2">
                <i class="fab fa-whatsapp"></i> WhatsApp
                </a>

                <p>
                    <strong><?php echo htmlspecialchars($row['category']); ?></strong>
                    at <?php echo htmlspecialchars($row['location']); ?>
                </p>

                <!-- Dates -->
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

                <!-- Expired badge -->
                <?php if (strtotime($row['expires_at']) < time()): ?>
                    <span class="badge bg-secondary">Expired</span>
                <?php endif; ?>

                <?php if ($row['status'] == 'Recovered'): ?>
                <span class="badge bg-success">Recovered</span>
                <?php else: ?>
                <span class="badge bg-primary">Active</span>
                <?php endif; ?>

                <!-- Edit/Delete only for owner -->
                <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $row['user_id']): ?>

                    <a href="edit_item.php?id=<?php echo $row['id']; ?>"
                       class="btn btn-warning btn-sm mt-2">
                        Edit
                    </a>

                    <a href="delete_item.php?id=<?php echo $row['id']; ?>"
                       class="btn btn-danger btn-sm mt-2"
                       onclick="return confirm('Are you sure?')">
                        Delete
                    </a>

                <?php endif; ?>

            </div>
        </div>
    </div>

<?php endwhile; ?>

</div>

<a href="dashboard.php" class="btn btn-secondary mt-4">
    ⬅ Back to Dashboard
</a>

<?php include "includes/footer.php"; ?>