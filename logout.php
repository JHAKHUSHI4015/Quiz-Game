<?php
// Start session
session_start();

// Remove all session variables
session_unset();

// Destroy the session
session_destroy();

// Redirect to signup page after logout
header("Location: signup.php");
exit();
?>