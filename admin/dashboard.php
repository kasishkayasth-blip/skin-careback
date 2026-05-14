<?php
session_start();
include("../connect.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin1.php");
    exit();
}

// Redirect to products as it's the more useful landing page in the simple version
header("Location: add_products.php");
exit();
?>
<!DOCTYPE html>
<html>
<head><title>Admin Dashboard</title></head>
<body>
    <p>Redirecting to Manage Products...</p>
</body>
</html>
