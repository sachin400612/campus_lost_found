<?php
// ===========================================
// REGISTER USER
// ===========================================

session_start();
require_once "../config/database.php";

$message = "";

if (isset($_POST['register'])) {

    // Get form data safely
    $first_name = trim($_POST['first_name']);
    $last_name  = trim($_POST['last_name']);
    $email      = trim($_POST['email']);
    $password   = $_POST['password'];
    $phone      = trim($_POST['phone']);

    // Basic validation
    if (empty($first_name) || empty($last_name) || empty($email) || empty($password) || empty($phone)) {
        $message = "All fields are required!";
    } else {

        // Hash password securely
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Check if email already exists
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {

            $message = "Email already registered!";

        } else {

            // Insert new user
            $stmt = $conn->prepare("
                INSERT INTO users (first_name, last_name, email, password, phone)
                VALUES (?, ?, ?, ?, ?)
            ");

            // ✅ FIXED HERE → 5 s
            $stmt->bind_param(
                "sssss",
                $first_name,
                $last_name,
                $email,
                $hashedPassword,
                $phone
            );

            if ($stmt->execute()) {

                $_SESSION['success'] = "Registration successful! Please login.";
                header("Location: login.php");
                exit();

            } else {
                $message = "Something went wrong. Try again!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="../assets/css/auth-modern.css">
</head>
<body>

<div class="auth-container">
    <h2>Register</h2>

    <?php if (!empty($message)): ?>
        <p style="color:red;"><?php echo $message; ?></p>
    <?php endif; ?>

    <form method="POST">

        <input type="text"
               name="first_name"
               placeholder="First Name"
               required>

        <input type="text"
               name="last_name"
               placeholder="Last Name"
               required>

        <input type="email"
               name="email"
               placeholder="Email"
               required>

        <input type="password"
               name="password"
               placeholder="Password"
               required>

        <input type="text"
               name="phone"
               placeholder="Phone Number"
               required>
        

        <button name="register">Sign Up</button>

    </form>

    <p style="margin-top:15px;">
        Already have an account?
        <a href="login.php">Sign In</a>
    </p>
</div>

</body>
</html>