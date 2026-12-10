
<?php
session_start();

// Clear admin session
session_unset();
session_destroy();

// Redirect to admin login
header("Location: login.php");
exit();
?>
