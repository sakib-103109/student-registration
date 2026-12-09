<?php
    $sts = $_GET['info'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>

    <link rel="stylesheet" href="assets/css/style.css" />
</head>

<body>

    <div class="form-container">
        <div class="form-box">
            <h2>Registration Form</h2>
            <p>Please fill in this form</p>
            <h1><?php echo $sts; ?></h1>

            <form action="tasks.php" method="POST">
                <label>Name:</label>
                <input type="text" name="username"><br><br>

                <label>Email:</label>
                <input type="email" name="email"><br><br>

                <label>Password:</label>
                <input type="password" name="pass"><br><br>

                <!-- <label>Select Role:</label><br>

                <select name="role">
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>
                <br><br> -->
                
                <input type="hidden" name="action" value="reg">
                <input type="submit" value="Submit" class="registerbtn">
            </form>
            <p class="form-link">
                Already have an account?
                <a href="login.php">Log in</a>
            </p>

        </div>
    </div>

</body>
</html>
