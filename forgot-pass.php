<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="forgot-page">

    <div class="forgot-card">

        <p class="title">Reset Password</p>

        <form method="POST">

            <label>Email:</label>
            <input type="email" name="email">

            <label>New Password:</label>
            <input type="password" name="password">

            <label>Confirm Password:</label>
            <input type="password" name="confirm_password">

            <input type="submit" value="Reset Password">

        </form>

        <a href="login.php" class="form-link">Back to Login</a>

    </div>

</body>
</html>