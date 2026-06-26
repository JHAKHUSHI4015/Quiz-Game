<?php
session_start();
include 'partials/_dbconnect.php';

if(!isset($_SESSION['loggedin'])){
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

$sql = "SELECT * FROM quiz_history
        WHERE username='$username'
        ORDER BY quiz_date DESC";

$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Quiz History</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:#f4f6fb;
}

.header{
    background:linear-gradient(135deg,#667eea,#764ba2);
    color:white;
    padding:25px;
    text-align:center;
    font-size:32px;
    font-weight:bold;
}

.container{
    width:90%;
    max-width:1000px;
    margin:40px auto;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,.15);
}

th{
    background:#667eea;
    color:white;
    padding:15px;
    font-size:18px;
}

td{
    padding:15px;
    text-align:center;
    border-bottom:1px solid #eee;
}

tr:hover{
    background:#f5f8ff;
}

.score{
    color:#28a745;
    font-weight:bold;
}

.home{
    display:inline-block;
    margin-top:30px;
    background:#667eea;
    color:white;
    text-decoration:none;
    padding:12px 25px;
    border-radius:10px;
}

.home:hover{
    background:#764ba2;
}

.empty{
    text-align:center;
    background:white;
    padding:40px;
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,.1);
    font-size:22px;
}

</style>
</head>

<body>

<div class="header">
📜 My Quiz History
</div>

<div class="container">

<?php
if(mysqli_num_rows($result)>0){
?>

<table>

<tr>
<th>Subject</th>
<th>Score</th>
<th>Percentage</th>
<th>Date</th>
</tr>

<?php

while($row=mysqli_fetch_assoc($result)){

echo "

<tr>

<td>".$row['subject']."</td>

<td class='score'>
".$row['score']." / ".$row['total_questions']."
</td>

<td>".$row['percentage']."%</td>

<td>".date("d M Y h:i A",strtotime($row['quiz_date']))."</td>

</tr>

";

}

?>

</table>

<?php
}
else{
?>

<div class="empty">

😔 No Quiz History Found

</div>

<?php
}
?>

<center>

<a href="welcome.php" class="home">

🏠 Back to Dashboard

</a>

</center>

</div>

</body>
</html>