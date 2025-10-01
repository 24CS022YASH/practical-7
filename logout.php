<?php
// Start the session
session_start();

// 1. Destroy all session variables
$_SESSION = array();

// 2. Destroy the session cookie on the user's browser
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 3. Destroy the actual session on the server
session_destroy();

// 4. Remove the "Remember Me" cookie (Intermediate Extension)
if (isset($_COOKIE['user_auth'])) {
    // Setting the cookie with an old expiry time removes it
    setcookie("user_auth", "", time() - 3600, "/");
}

// Redirect the user back to the login page
header("Location: login.html");
exit;
?>