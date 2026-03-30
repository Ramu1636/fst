<?php
$host = "localhost";   // change later for online
$user = "root";
$pass = "";
$db   = "college";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
