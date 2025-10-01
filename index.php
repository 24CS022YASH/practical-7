<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login System</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .container { max-width: 350px; margin: 50px auto; padding: 20px; border: 1px solid #ccc; border-radius: 5px; }
        label { display: block; margin-top: 10px; }
        input[type="text"], input[type="password"] { width: 100%; padding: 8px; margin-top: 5px; box-sizing: border-box; }
        button { margin-top: 20px; padding: 10px 15px; background-color: #3498db; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .message { color: red; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>User Login</h2>
        <form action="authenticate.php" method="POST">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <label style="display: flex; align-items: center; margin-top: 15px;">
                <input type="checkbox" name="remember_me" value="true" style="margin-right: 5px;">
                Remember Me (Intermediate Extension)
            </label>

            <button type="submit">Log In</button>

            <?php
            // Check if there is an error message in the URL (sent from authenticate.php)
            if (isset($_GET['error']) && $_GET['error'] == 1) {
                echo '<p class="message">Invalid username or password.</p>';
            }
            ?>
        </form>
    </div>
</body>
</html>