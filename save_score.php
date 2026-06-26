<?php
session_start();
include 'partials/_dbconnect.php';

if(!isset($_SESSION['loggedin'])){
    exit();
}

$username = $_SESSION['username'];

$subject = $_POST['subject'];
$score = $_POST['score'];
$total = $_POST['total'];
$percentage = $_POST['percentage'];

$sql = "INSERT INTO quiz_history
(username, subject, score, total_questions, percentage)
VALUES
('$username','$subject','$score','$total','$percentage')";

mysqli_query($conn,$sql);

echo "Success";
?>