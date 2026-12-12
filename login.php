<?php
session_start();
$message = isset($_SESSION['loginMessage']) ? $_SESSION['loginMessage'] : '';
session_destroy(); // destroy any existing session
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Form</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body background="playground.jpg" class="bg-img">
    <center>
        <div class="form-deg">
            <center class="title-deg">
                Login Form
                <h4 style="color:red;">
                    <?= htmlspecialchars($message) ?>
                </h4>
            </center>

            <form action="login-check.php" method="POST" class="login-form">
                <div>
                    <label class="label-deg"> Username:</label>
                    <input type="text" name="username" required>
                </div>
                <div>
                    <label class="label-deg"> Password:</label>
                    <input type="password" name="password" required>
                </div>
                <div>
                    <input class="btn btn-primary" type="submit" name="submit" value="Login">
                </div>
            </form>
        </div>
    </center>
</body>
</html>
