<?php
session_start();
session_unset();
session_destroy();
header("Location: adminlogin1.php");
exit();
?>
