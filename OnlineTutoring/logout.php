<?php
session_start();

// Clear all session variables
session_unset();

// Destroy the session
session_destroy();

// Show a message and redirect back to login/home page
echo "You are now logged out. Redirecting to homepage...";
header("refresh: 2; url = index.html");
exit();
?>
