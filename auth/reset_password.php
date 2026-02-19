<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION['otp_verified'])) {
    die("Unauthorized access!");
}

$message = "";

if (isset($_POST['update'])) {

    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    if ($password !== $confirm) {
        $message = "Passwords do not match!";
    } else {

        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $email  = $_SESSION['reset_email'];

        $stmt = $conn->prepare("UPDATE users SET password=? WHERE email=?");
        $stmt->bind_param("ss", $hashed, $email);
        $stmt->execute();

        session_destroy();

        $message = "Password updated successfully!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    
</head>
<body>

<h2>Reset Password</h2>
<p style="color:green;"><?php echo $message; ?></p>

<form method="POST">
    <input type="password" name="password" placeholder="New Password" required>
    <input type="password" name="confirm" placeholder="Confirm Password" required>
    <button name="update">Update Password</button>
</form>

</body>
</html>