<?php
// Start the session at the very beginning
session_start();

// --- Configuration: Replace this with database lookups in a real application ---
$valid_username = "admin";
// NOTE: NEVER store passwords as plain text. Use password_hash() and password_verify() in real applications.
$valid_password = "password123";
// --- End Configuration ---

// Check if the form was submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember_me = isset($_POST['remember_me']);

    // 1. Basic Validation (replace with secure hashing/database check)
    if ($username === $valid_username && $password === $valid_password) {
        
        // --- Session Handling: Immediate Login ---
        // Set session variables to mark the user as logged in
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $username;
        $_SESSION['start_time'] = time(); // Track session start for security/inactivity

        // --- Cookie Handling: "Remember Me" (Intermediate Extension) ---
        if ($remember_me) {
            $cookie_name = "user_auth";
            // Create a unique, non-guessable token for "Remember Me" (a UUID or hash is better)
            $token = md5(uniqid(rand(), true)); 
            $expiry_time = time() + (86400 * 30); // 30 days (86400 seconds = 1 day)

            // Set the cookie. Note: In a real app, this token would be stored in the DB
            // linked to the user for validation.
            setcookie($cookie_name, $token, $expiry_time, "/", "", false, true); // secure and httponly flags are good practice
        }

        // Redirect to the protected dashboard
        header("Location: dashboard.php");
        exit;
    } else {
        // Redirect back to login with an error flag
        header("Location: login.html?error=1");
        exit;
    }
} else {
    // If accessed directly without POST, redirect to login
    header("Location: login.html");
    exit;
}