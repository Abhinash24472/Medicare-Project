<?php
session_start();

// Clear all session variables
session_unset();

// Destroy session
session_destroy();

// Clear remember me cookies
setcookie('user_email', '', time() - 3600, "/");
setcookie('user_password', '', time() - 3600, "/");

// Redirect to login page
header('Location: login.php?message=loggedout');
exit();
?>