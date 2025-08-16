<?php
session_start();

// Include cache control headers
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

// Store user type for proper redirection
$wasAdmin = isset($_SESSION['admin_id']) && $_SESSION['is_admin'];
$wasUser = isset($_SESSION['user_id']) && !isset($_SESSION['admin_id']);

// Unset all session variables
unset($_SESSION['user_id']);
unset($_SESSION['username']);
unset($_SESSION['avatar']);
unset($_SESSION['trust_score']);
unset($_SESSION['is_moderator']);
unset($_SESSION['isLoggedIn']);
unset($_SESSION['role']);
unset($_SESSION['category']);
unset($_SESSION['admin_id']);
unset($_SESSION['is_admin']);

// Destroy the session completely
session_destroy();

// Clear any session cookies
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// Redirect to the unified login page
header("Location: login.php");
exit;
?>