<?php
session_start();

// Destroy all session data
$_SESSION = [];
session_unset();
session_destroy();

// Redirect to main index page
header("Location: ../index.php"); // Adjust path if your index.php is in a different folder
exit;
?>

