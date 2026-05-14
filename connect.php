<?php
// Database connection for DailyGlow
$conn = mysqli_connect("localhost", "root", "", "dailyglow");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
