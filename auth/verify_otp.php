<?php
session_start();

if (!isset($_SESSION['reset_email'])) {
    die("Unauthorized access!");
}

$message = "";

if (isset($_POST['verify'])) {

    $entered_otp = $_POST['otp'];

    if (!isset($_SESSION['reset_otp'])) {
        $message = "Session expired!";
    }
    elseif (time() - $_SESSION['otp_time'] > 300) {
        $message = "OTP expired!";
    }
    elseif ($entered_otp == $_SESSION['reset_otp']) {

        $_SESSION['otp_verified'] = true;
        header("Location: reset_password.php");
        exit();

    } else {
        $message = "Invalid OTP!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Verify OTP</title>
    
</head>
<body>

<h2>Verify OTP</h2>
<p style="color:red;"><?php echo $message; ?></p>

<form method="POST">
    <input type="number" name="otp" placeholder="Enter OTP" required>
    <button name="verify">Verify</button>
</form>

</body>
</html>