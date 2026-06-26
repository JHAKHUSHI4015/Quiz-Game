<?php
session_start();
include 'partials/_dbconnect.php';

$answers = $_POST['answer'];

$score = 0;
$total = count($answers);

foreach($answers as $question_id => $user_answer){

    $sql = "SELECT correct_answer FROM questions WHERE id=$question_id";

    $result = mysqli_query($conn,$sql);

    $row = mysqli_fetch_assoc($result);

    if($user_answer == $row['correct_answer']){
        $score++;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Result</title>

<style>
body{
    font-family:Arial;
    background:#667eea;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.result-box{
    background:white;
    padding:40px;
    border-radius:15px;
    text-align:center;
}
</style>

</head>
<body>

<div class="result-box">

<h1>Quiz Completed 🎉</h1>

<h2>
Your Score:
<?php echo $score; ?> / <?php echo $total; ?>
</h2>

<br>

<a href="welcome.php">
<button>Back To Dashboard</button>
</a>

</div>

</body>
</html>