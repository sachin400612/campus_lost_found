<?php
session_start();
require_once "../config/database.php";

$message = "";

if (isset($_POST['reset'])) {

    $email = trim($_POST['email']);

    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {

        $otp = rand(100000, 999999);

        $_SESSION['reset_email'] = $email;
        $_SESSION['reset_otp']   = $otp;
        $_SESSION['otp_time']    = time();

        $message = "Your OTP is: <strong>$otp</strong>";

        // DO NOT REDIRECT HERE
        // User will click next manually

    } else {
        $message = "Email not registered!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    
</head>
<body>

<h2>Forgot Password</h2>
<p style="color:red;"><?php echo $message; ?></p>

<form method="POST">
    <input type="email" name="email" placeholder="Enter Email" required>
    <button name="reset">Send OTP</button>
</form>

<?php if(isset($_SESSION['reset_otp'])): ?>
    <br>
    <a href="verify_otp.php">Go to Verify OTP</a>
<?php endif; ?>

</body>
</html>