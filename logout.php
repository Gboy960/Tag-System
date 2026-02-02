<?php
session_start();
session_unset();     // Unset all session variables
session_destroy();   // Destroy the session

// Optional: Delay before redirecting to login
header("Location: login.php");  // Change to your login page
exit();