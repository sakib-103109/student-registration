<?php

$host = "localhost";

$user = "root";

$pass = "";

$nam = "students-info";


$con = mysqli_connect($host, $user, $pass, $nam);

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}


?>