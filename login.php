<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>

    <link rel="stylesheet" href="assets/css/style.css" />
</head>

<body class="login-page">

    <div class="login-card">

        <p class="welcome-title">Welcome Back!</p>
        <p class="title">Login to your account</p>

        <form action="tasks.php" method="POST">

            <label>Email:</label>
            <input type="email" name="email"><br><br>

            <label>Password:</label>
            <input type="password" name="pass"><br><br>

            <input type="hidden" name="action" value="lgn">

            <input type="submit" value="Login">

        </form>

        <div class="login-links">

            <p>
                Don't have an account?
                <a href="register.php">Register</a>
            </p>

            <a href="forgot-pass.php" class="forgot-link">
                Forgot Password?
            </a>

        </div>
    </div>

</body>

</html>