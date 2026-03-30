<?php
$host = "sql109.infinityfree.com";
$user = "if0_41511434";
$pass = "YOUR_VPANEL_PASSWORD";
$db   = "if0_41511434_college";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
