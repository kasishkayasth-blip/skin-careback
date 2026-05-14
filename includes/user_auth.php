<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if user not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: signin1.php");
    exit();
}
?>
