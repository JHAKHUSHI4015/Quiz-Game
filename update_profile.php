<?php
session_start();
include 'partials/_dbconnect.php';

$username = $_SESSION['username'];

$fullname = $_POST['fullname'];
$gender   = $_POST['gender'];
$email    = $_POST['email'];
$phone    = $_POST['phone'];
$college  = $_POST['college'];
$city     = $_POST['city'];

$sql = "INSERT INTO profiles
(username, fullname, gender, email, phone, college, city)
VALUES
('$username', '$fullname', '$gender', '$email', '$phone', '$college', '$city')";

$result = mysqli_query($conn, $sql);

if($result){
    header("Location: profile.php");
    exit();
}
else{
    echo "Error: " . mysqli_error($conn);
}
?>