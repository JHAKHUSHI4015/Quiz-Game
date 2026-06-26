<?php
session_start();
include 'partials/_dbconnect.php';

$sql = "SELECT username,
        MAX(score) AS best_score,
        MAX(percentage) AS best_percentage
        FROM quiz_history
        GROUP BY username
        ORDER BY best_percentage DESC, best_score DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Leaderboard</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:linear-gradient(135deg,#667eea,#764ba2);
    min-height:100vh;
}

.header{
    text-align:center;
    color:white;
    padding:40px 20px;
}

.header h1{
    font-size:40px;
}

.container{
    width:90%;
    max-width:900px;
    margin:auto;
    background:white;
    border-radius:20px;
    padding:30px;
    box-shadow:0 10px 25px rgba(0,0,0,.2);
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#667eea;
    color:white;
    padding:15px;
}

td{
    padding:15px;
    text-align:center;
    border-bottom:1px solid #eee;
}

tr:hover{
    background:#f5f5ff;
}

.rank{
    font-size:28px;
}

.back-btn{
    display:inline-block;
    margin-top:30px;
    padding:12px 25px;
    background:#667eea;
    color:white;
    text-decoration:none;
    border-radius:10px;
}

.back-btn:hover{
    background:#764ba2;
}

</style>

</head>

<body>

<div class="header">
<h1>🏆 Quiz Leaderboard</h1>
<p>Top Players Based on Highest Score</p>
</div>

<div class="container">

<table>

<tr>

<th>Rank</th>

<th>Username</th>

<th>Best Score</th>

<th>Best Percentage</th>

</tr>

<?php

$rank=1;

while($row=mysqli_fetch_assoc($result))
{

echo "<tr>";

if($rank==1)
echo "<td class='rank'>🥇</td>";

else if($rank==2)
echo "<td class='rank'>🥈</td>";

else if($rank==3)
echo "<td class='rank'>🥉</td>";

else
echo "<td>".$rank."</td>";

echo "<td>".$row['username']."</td>";

echo "<td>".$row['best_score']."</td>";

echo "<td>".$row['best_percentage']."%</td>";

echo "</tr>";

$rank++;

}

?>

</table>

<center>

<a href="welcome.php" class="back-btn">
🏠 Back to Dashboard
</a>

</center>

</div>

</body>
</html>