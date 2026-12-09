<?php

include 'config.php';

$editId = $_GET['editId'] ?? '';

$query = "select * from students where id='$editId' ";
$result = mysqli_query($con, $query);
$data = mysqli_fetch_assoc($result);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>

    <link rel="stylesheet" href="assets/css/style.css" />
</head>

<body class = "edit-page">

    <div class="edit-card">

        <h2>Edit your information</h2>


        <form action="tasks.php" method="POST">
            <label>Name:</label><br>
            <input type="text" name="username" value="<?php echo $data['username']; ?>"><br><br>

            <label>Email:</label><br>
            <input type="email" name="email" value="<?php echo $data['email']; ?>"><br><br>

            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="user-id" value="<?php echo $data['id']; ?>"><br><br>

            <input type="submit" value="Edit">
        </form>

    </div>
</body>

</html>