<?php
    session_start();

    include 'config.php';

    if(!isset($_SESSION['id'])) {
       header('location:login.php'); 
       return;
    }


    $query      = "select * from students";
    $result     = mysqli_query($con, $query);
    $total_rows = mysqli_num_rows($result);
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
    <div class="users-container">

        <h2>All Users</h2>

        <?php
            if (isset($_SESSION['fullname'])) {
            ?>
        <h1> Hi! <?php echo $_SESSION['role'] ?> </h1>
        <a href="logout.php" class="form-link">Logout</a>
        <?php } ?>

        <table class="users-table">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Actions</th>

            </tr>

            <?php

                for ($i = 0; $i < $total_rows; $i++) {
                    $data = mysqli_fetch_assoc($result);       

                ?>

            <tr>
                <td> <?php echo $data['id']; ?></td>
                <td><?php echo $data['username']; ?></td>
                <td><?php echo $data['email']; ?></td>
                <td>
                    <a href="edit.php?editId=<?php echo $data['id']?>" class="edit-btn">Edit</a>

                    <a href="tasks.php?deleteid=<?php echo $data['id']?>" class="delete-btn"onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
                </td>
            </tr>

            <?php } ?>
        </table>
    </div>

</body>

</html>
