<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
</head>

<body>

    <h2>Reset Password</h2>

    <form method="POST">

        <input type="email" name="email" placeholder="Enter Email" required>
        <br><br>

        <input type="password" name="password" placeholder="New Password" required>
        <br><br>

        <input type="password" name="confirm" placeholder="Confirm Password" required>
        <br><br>

        <button type="submit" name="submit">
            Reset Password
        </button>

    </form>

    <p><?php echo $message; ?></p>

    <a href="login.php">Back to Login</a>

</body>
</html>
