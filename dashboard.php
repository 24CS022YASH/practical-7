<?php
// Start the session
session_start();

// Check if user is NOT logged in via session
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    
    // --- Cookie Check (Only if session is absent) ---
    if (isset($_COOKIE['user_auth'])) {
        // In a real application, you would lookup this cookie token in a database
        // to verify it belongs to a known user and hasn't been revoked.

        // For this simple example, we assume the mere presence of the cookie is enough.
        
        // Re-establish the session using the cookie data
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = "admin"; // Re-set the known username
        $_SESSION['start_time'] = time();

    } else {
        // If no session and no valid cookie, redirect to login
        header("Location: login.html");
        exit;
    }
}

// User is now guaranteed to be logged in (either via session or cookie re-login)
$username = $_SESSION['username'];
$session_duration = time() - $_SESSION['start_time'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .container { max-width: 600px; margin: 50px auto; padding: 30px; border: 1px solid #2ecc71; border-radius: 5px; background-color: #ecf0f1; }
        .success { color: #27ae60; }
        a { color: #c0392b; text-decoration: none; padding: 8px 15px; border: 1px solid #c0392b; border-radius: 3px; display: inline-block; margin-top: 20px;}
        a:hover { background-color: #c0392b; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="success">Welcome, <?php echo htmlspecialchars($username); ?>!</h1>
        <p>You have successfully logged into the protected area.</p>
        <p>Your current session has been active for: **<?php echo $session_duration; ?>** seconds.</p>
        
        <?php if (isset($_COOKIE['user_auth'])): ?>
            <p style="color: blue;">*Your "Remember Me" cookie is active.*</p>
        <?php endif; ?>

        <a href="logout.php">Log Out</a>
    </div>
</body>
</html>