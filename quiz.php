
<?php
session_start();
include 'partials/_dbconnect.php';

if(!isset($_SESSION['loggedin'])){
    header("Location: login.php");
    exit();
}

$subject = $_GET['subject'];

$sql = "SELECT * FROM questions WHERE subject='$subject'";
$result = mysqli_query($conn, $sql);

$questions = [];

while($row = mysqli_fetch_assoc($result)){
    $questions[] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title><?php echo ucfirst($subject); ?> Quiz</title>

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
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
}

.quiz-box{
    width:100%;
    max-width:800px;
    background:white;
    padding:35px;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,.2);
}

h1{
    text-align:center;
    color:#667eea;
    margin-bottom:20px;
}

.progress{
    width:100%;
    height:12px;
    background:#eee;
    border-radius:20px;
    overflow:hidden;
    margin-bottom:20px;
}

.progress-bar{
    height:100%;
    width:0%;
    background:linear-gradient(90deg,#667eea,#764ba2);
    transition:.4s;
}

.question-number{
    color:#666;
    margin-bottom:15px;
}

.question{
    font-size:24px;
    font-weight:600;
    margin-bottom:20px;
}

.option{
    display:block;
    background:#f5f6fa;
    padding:15px;
    border-radius:12px;
    margin-bottom:12px;
    cursor:pointer;
    transition:.3s;
}

.option:hover{
    background:#e8edff;
}

.option input{
    margin-right:10px;
}

.navigation{
    display:flex;
    justify-content:space-between;
    margin-top:25px;
}

.btn{
    background:#667eea;
    color:white;
    border:none;
    padding:12px 25px;
    border-radius:10px;
    cursor:pointer;
    font-size:16px;
}

.btn:hover{
    background:#764ba2;
}

.result{
    text-align:center;
}

.score{
    font-size:40px;
    color:#667eea;
    margin:20px 0;
}

.home-btn{
    text-decoration:none;
    background:#667eea;
    color:white;
    padding:12px 25px;
    border-radius:10px;
}

.review-question{
text-align:left;
margin-top:20px;
}

.correct{
background:#d4edda;
border:2px solid green;
padding:12px;
margin:8px 0;
border-radius:10px;
font-weight:bold;
}

.wrong{
background:#f8d7da;
border:2px solid red;
padding:12px;
margin:8px 0;
border-radius:10px;
font-weight:bold;
}



</style>
</head>
<body>

<div class="quiz-box" id="quizBox">

<h1><?php echo ucfirst($subject); ?> Quiz</h1>

<div class="question-number" id="questionNumber"></div>

<div class="progress">
    <div class="progress-bar" id="progressBar"></div>
</div>

<div class="question" id="question"></div>

<div id="options"></div>

<div class="navigation">

    <button class="btn" onclick="prevQuestion()">
        Previous
    </button>

    <button class="btn" onclick="nextQuestion()" id="nextBtn">
        Next
    </button>

</div>

</div>

<script>

const questions =
<?php echo json_encode($questions); ?>;

let current = 0;

let answers = [];

function loadQuestion(){

    let q = questions[current];

    document.getElementById("questionNumber").innerHTML =
    "Question " + (current+1) +
    " of " + questions.length;

    document.getElementById("question").innerHTML =
    q.question;

    let progress =
    ((current+1)/questions.length)*100;

    document.getElementById("progressBar").style.width =
    progress + "%";

    let optionsHTML = "";

    let opts = [
        q.option1,
        q.option2,
        q.option3,
        q.option4
    ];

    opts.forEach(option => {

        let checked =
        answers[current] === option
        ? "checked"
        : "";

        optionsHTML += `
        <label class="option">

        <input
        type="radio"
        name="answer"
        value="${option}"
        ${checked}
        onchange="saveAnswer(this.value)"
        >

        ${option}

        </label>
        `;
    });

    document.getElementById("options").innerHTML =
    optionsHTML;

    if(current == questions.length-1){
        document.getElementById("nextBtn")
        .innerHTML = "Submit Quiz";
    }else{
        document.getElementById("nextBtn")
        .innerHTML = "Next";
    }
}

function saveAnswer(value){
    answers[current] = value;
}

function nextQuestion(){

    if(current == questions.length-1){

        calculateScore();
        return;
    }

    current++;
    loadQuestion();
}

function prevQuestion(){

    if(current > 0){
        current--;
        loadQuestion();
    }
}
function calculateScore() {

    let score = 0;

    for (let i = 0; i < questions.length; i++) {
        if (answers[i] === questions[i].correct_answer) {
            score++;
        }
    }

    // Play victory sound
    const victorySound = document.getElementById("victorySound");

   victorySound.currentTime = 0;

victorySound.play().catch(function(error){
    console.log(error);
});

// Launch confetti
launchConfetti();

    let percentage = ((score / questions.length) * 100).toFixed(0);
    fetch("save_score.php", {

    method: "POST",

    headers: {
        "Content-Type": "application/x-www-form-urlencoded"
    },

    body:
        "subject=<?php echo $subject; ?>" +
        "&score=" + score +
        "&total=" + questions.length +
        "&percentage=" + percentage

})
.then(response => response.text())
.then(data => console.log(data));

    document.getElementById("quizBox").innerHTML = `
        <div class="result">

            <h1>🎉 Quiz Completed</h1>

            <div class="score">
                ${score} / ${questions.length}
            </div>

            <h2>Percentage : ${percentage}%</h2>

            <br>

            <h3>🏆 Congratulations!</h3>

            <br><br>

          

            <br><br>

            <a href="welcome.php" class="home-btn">
                Back To Dashboard
            </a>
            <button class="btn" onclick="showReview()">
              📖 Review Answers
            </button>

        </div>
    `;
}

function playSound(){

    const victorySound = document.getElementById("victorySound");

    victorySound.currentTime = 0;

    victorySound.play();

    launchConfetti();

}
function showReview(){

let html = "<h1>Answer Review</h1><br>";

for(let i=0;i<questions.length;i++){

    let q = questions[i];

    html += `
    <div class="review-question">

    <h3>Q${i+1}. ${q.question}</h3>
    `;

    let options=[q.option1,q.option2,q.option3,q.option4];

    options.forEach(option=>{

        let cls="";

        if(option==q.correct_answer){
            cls="correct";
        }

        if(option==answers[i] && answers[i]!=q.correct_answer){
            cls="wrong";
        }

        html+=`
        <div class="${cls}">
        ${option}
        </div>
        `;

    });

    html+="<hr>";

}

html+=`

<br>

<a href="welcome.php" class="home-btn">

Back To Dashboard

</a>

`;

document.getElementById("quizBox").innerHTML=html;
fetch("save_score.php", {
    method: "POST",
    headers: {
        "Content-Type": "application/x-www-form-urlencoded"
    },
    body:
        "subject=<?php echo $subject; ?>" +
        "&score=" + score +
        "&total=" + questions.length +
        "&percentage=" + percentage
});

}
function launchConfetti(){

    confetti({
        particleCount: 250,
        spread: 180,
        startVelocity: 45,
        origin: {
            x: 0.5,
            y: 0.6
        }
    });

}



loadQuestion();

</script>

<audio id="victorySound" preload="auto">
    <source src="sounds/victory.wav" type="audio/wav">
    Your browser does not support audio.
</audio>

<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>

</body>
</html>


