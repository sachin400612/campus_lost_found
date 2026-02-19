<?php
session_start();
require_once "../config/database.php";

$message = "";

// ================= LOGIN =================
if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['first_name'];

            header("Location: ../dashboard.php");
            exit();
        } else {
            $message = "Incorrect password";
        }
    } else {
        $message = "User not found";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login / Register</title>
    <link rel="stylesheet" href="../assets/css/auth-modern.css">
</head>
<body>

<div class="auth-container">

    <!-- SIGN IN -->
    <div id="loginBox">
        <h2>Sign In</h2>
        <p style="color:red;"><?php echo $message; ?></p>

        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <p style="text-align:right; margin-top:5px;">
            <a href="forgot_password.php" style="font-size:14px; text-decoration:none; color:#6c63ff;">
            Forgot Password?
            </a>
            </p>
            <button name="login">Sign In</button>
        </form>

        <div class="social">
            <a href="google-login.php" class="google-btn">Sign in with Google</a>
        </div>

        <p>Don't have account?
            <a href="register.php" onclick="showRegister()">Sign Up</a>
        </p>
    </div>

    <!-- REGISTER -->
    <div id="registerBox" style="display:none;">
        <h2>Register</h2>

        <form action="register.php" method="POST">
            <input type="text" name="first_name" placeholder="First Name" required>
            <input type="text" name="last_name" placeholder="Last Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button name="register">Sign Up</button>
        </form>

        <p>Already have account?
            <a href="#" onclick="showLogin()">Sign In</a>
        </p>
    </div>

</div>

<script src="../assets/js/auth-toggle.js"></script>

</body>
</html>