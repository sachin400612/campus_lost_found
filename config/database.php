<?php
// Database connection file
$host = "sql108.infinityfree.com";
$user = "if0_41197684";
$pass = "Sachin207";
$db   = "if0_41197684_campuslostfound";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>