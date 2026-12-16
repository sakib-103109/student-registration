<?php

session_start();
include 'config.php';

$action = $_POST['action'] ?? '';

if ($action == 'reg') {
    $name = $_POST['username'] ?? '';
    $email    = $_POST['email'] ?? '';
    $password = $_POST['pass'] ?? '';

    $role = 'user';

    $hashed = password_hash($password, PASSWORD_BCRYPT);
    
    
    $query = "insert into students (username, email, password, role) values ('$name','$email', '$hashed', '$role')";
    mysqli_query($con, $query);

    $sts = "Registration successful";

    header("location:register.php?info={$sts}");

} else if ($action == 'lgn') {
    $email = $_POST['email'] ?? "";
    $pass  = $_POST['pass'] ?? "";


    if ($email != "" && $pass != "") {

        $query     = "select * from students where email='$email' ";
        $result    = mysqli_query($con, $query);
        $total_row = mysqli_num_rows($result);

        if ($total_row > 0) {
            $data = mysqli_fetch_assoc($result);

            if (password_verify($pass, $data['password'])) {
                $_SESSION['fullname'] = $data['username'];
                $_SESSION['id'] = $data['id'];
                $_SESSION['role'] = $data['role'];
            if ($data['role'] == 'admin') {
                header("location:all-users.php");
            } else {
                header("location:dashboard.php");
            }

            exit;
            } else {
                echo "Incorrect email and passowrd";
            }

        } else {
            echo "No user is registered in this email";
        }

    } else {
        echo "Email or password is empty";
    }

}else if($action == 'edit') {
    $uname =  $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $userId = $_POST['user-id'] ?? '';

    $query = "update students set username='$uname', email='$email' where id = $userId";
    $response = mysqli_query($con, $query);

     if($userId ==  $_SESSION['id']) {
        $_SESSION['fullname'] = $uname;
     }

    if($response) {
        header("location:all-users.php");
    }   
}else if(isset($_GET['deleteid'])) {

    $deleteid = $_GET['deleteid'];

    $query = "delete from students where id = '$deleteid'";

    $response = mysqli_query($con, $query);

    if ($response) {
        header("location:all-users.php");
        exit;
    };
}$message = '';

if (isset($_POST['submit'])) {

    $email = $_POST['email'];

    $query = "select * form students where email = '$email'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {

        $password = $_POST['password'];
        $confirm = $_POST['confirm'];

        if ($password == $confirm) {

            $hashed = password_hash($password, PASSWORD_BCRYPT);

            $update = "update students set password='$hashed' where email='$email'";

            mysqli_query($conn, $update);

            $message = "Password changed successfully!";

        } else {

            $message = "Password does not match!";

        }

    } else {

        $message = "Email not found!";

    }
}

?>


