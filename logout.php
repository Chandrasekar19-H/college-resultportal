<?php
/**
 * Logout - Student Result Management System
 */

require_once 'config/database.php';
initSession();

// Clear all session data
$_SESSION = array();

// Destroy session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy session
session_destroy();

// Redirect to login
header("Location: index.php?error=logged_out");
exit();
?>