<?php
session_start();

if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] != true){
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Quiz Dashboard</title>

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

/* HEADER */

.header{
    height:80px;
    background:white;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:0 40px;
    box-shadow:0 2px 10px rgba(0,0,0,.08);
}

.logo{
    font-size:32px;
    font-weight:bold;
    color:#667eea;
}

.search{
    width:400px;
    padding:12px 20px;
    border:none;
    border-radius:30px;
    background:#eef1f7;
    outline:none;
}

.profile{
    position:relative;
}

.profile-btn{
    border:none;
    background:#667eea;
    color:white;
    padding:12px 20px;
    border-radius:25px;
    cursor:pointer;
}

.dropdown{
    display:none;
    position:absolute;
    top:55px;
    right:0;
    width:200px;
    background:white;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,.15);
    overflow:hidden;
    z-index:999;
}

.dropdown.show{
    display:block;
}

.dropdown a{
    display:block;
    padding:15px;
    color:#333;
    text-decoration:none;
}

.dropdown a:hover{
    background:#f5f5f5;
}

/* MAIN */

.container{
    width:90%;
    margin:auto;
    padding:40px 0;
}

/* HERO */

.hero{
    background:linear-gradient(135deg,#667eea,#764ba2);
    color:white;
    padding:60px;
    border-radius:25px;
    margin-bottom:40px;
}

.hero h1{
    font-size:42px;
    margin-bottom:10px;
}

.hero p{
    font-size:18px;
    margin-bottom:20px;
}

.start-btn{
    background:white;
    color:#667eea;
    border:none;
    padding:12px 30px;
    border-radius:30px;
    font-weight:bold;
    cursor:pointer;
}

/* SECTION */

.section-title{
    margin-bottom:20px;
    color:#333;
}

.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
    margin-bottom:40px;
}

.card{
    background:white;
    padding:30px;
    border-radius:20px;
    text-align:center;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
    transition:.3s;
    cursor:pointer;
}

.card:hover{
    transform:translateY(-8px);
}

.icon{
    font-size:50px;
    margin-bottom:15px;
}

.card p{
    color:#777;
    margin-top:10px;
}

/* QUIZ CARDS */

.quiz-card{
    background:white;
    border-radius:20px;
    padding:25px;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
}

.quiz-card h3{
    margin-bottom:10px;
}

.quiz-card p{
    color:#666;
}


/* FOOTER */

.footer{
    margin-top:60px;
    background:linear-gradient(135deg,#667eea,#764ba2,#ff6b6b);
    color:white;
    padding:50px 10%;
}

.footer-container{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:30px;
}

.footer-logo h2{
    font-size:32px;
    margin-bottom:10px;
}

.footer-logo p{
    opacity:.9;
    line-height:1.6;
}

.footer-links h3,
.footer-contact h3,
.footer-social h3{
    margin-bottom:15px;
}

.footer-links a{
    display:block;
    color:white;
    text-decoration:none;
    margin:8px 0;
    transition:.3s;
}

.footer-links a:hover{
    padding-left:8px;
}

.footer-social-icons{
    display:flex;
    gap:15px;
    margin-top:10px;
}

.footer-social-icons a{
    width:45px;
    height:45px;
    background:rgba(255,255,255,.2);
    border-radius:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    text-decoration:none;
    color:white;
    font-size:20px;
    transition:.3s;
}

.footer-social-icons a:hover{
    transform:translateY(-5px);
    background:white;
    color:#667eea;
}

.footer-bottom{
    text-align:center;
    margin-top:30px;
    padding-top:20px;
    border-top:1px solid rgba(255,255,255,.3);
}

/* Floating Images */

.footer-images{
    display:flex;
    gap:15px;
    margin-top:20px;
}

.footer-images img{
    width:70px;
    height:70px;
    object-fit:cover;
    border-radius:15px;
    border:3px solid rgba(255,255,255,.4);
    transition:.3s;
}

.footer-images img:hover{
    transform:scale(1.1);
}

.search{

    width:420px;

    padding:14px 25px;

    border-radius:40px;

    border:2px solid transparent;

    background:white;

    font-size:16px;

    box-shadow:0 5px 15px rgba(0,0,0,.08);

    transition:.3s;
}

.search:focus{

    border-color:#667eea;

    box-shadow:0 8px 25px rgba(102,126,234,.35);
}

</style>
</head>

<body>

<div class="header">

    <div class="logo">Quiz Game</div>

    <input
   type="text"
  class="search"
  id="searchBox"
  placeholder="🔍 Search Subject..."
  onkeyup="searchQuiz()">

    <div class="profile">

        <button class="profile-btn" onclick="toggleMenu()">
            👤 <?php echo $username; ?>
        </button>

        <div class="dropdown" id="menu">
            <a href="profile.php">My Profile</a>
            <a href="edit_profile.php">Edit Profile</a>
            <a href="history.php">📜 Quiz History</a>
            <a href="leaderboard.php">🏆 Leaderboard</a>
            <a href="logout.php">Logout</a>
        </div>

    </div>

</div>

<div class="container">

    <div class="hero">
        <h1>Welcome, <?php echo $username; ?>!</h1>
        <p>Challenge yourself with exciting quizzes from multiple categories.</p>
        <button class="start-btn">Start Quiz</button>
    </div>

    <h2 class="section-title">📚 Categories</h2>

    <div class="grid" id="categoryGrid">

        <div class="card">
            <div class="icon">🔬</div>
            <div class="card" onclick="location.href='quiz.php?subject=science'">
                 <h2>Science</h2>
</div>
            <p>Physics, Chemistry & Biology</p>
            
        </div>

        <div class="card">
            <div class="icon">📜</div>
            <div class="card" onclick="location.href='quiz.php?subject=history'">
            <h2>History</h2>
</div>
            <p>World & Ancient History</p>
        </div>

        <div class="card">
            <div class="icon">🧠</div>
            <div class="card" onclick="location.href='quiz.php?subject=general knowledge'">
            <h2>General Knowledge</h2>
</div>
            <p>Current affairs & facts</p>
        </div>

        <div class="card">
            <div class="icon">⚽</div>
            <div class="card" onclick="location.href='quiz.php?subject=sports'">
            <h2>Sports</h2>
</div>
            <p>Cricket, Football & More</p>
        </div>

        <div class="card">
            <div class="icon">💻</div>
            <div class="card" onclick="location.href='quiz.php?subject=computer science'">
            <h2>Computer Science</h2>
</div>
            <p>Programming & Technology</p>
        </div>

        <div class="card">
            <div class="icon">🌍</div>
            <div class="card" onclick="location.href='quiz.php?subject=geography'">
            <h2>Geography</h2>
</div>
            <p>Countries & Maps</p>
        </div>

    </div>
    <p id="notFound"
style="
display:none;
text-align:center;
font-size:22px;
margin-top:30px;
color:#888;">
❌ No Subject Found
</p>

    <h2 class="section-title">🔥 Featured Quizzes</h2>

    <div class="grid">

        <div class="quiz-card">
            <h3>Physics Master Quiz</h3>
            <p>20 Questions</p>
        </div>

        <div class="quiz-card">
            <h3>Java Programming Quiz</h3>
            <p>15 Questions</p>
        </div>

        <div class="quiz-card">
            <h3>World History Quiz</h3>
            <p>25 Questions</p>
        </div>

    </div>

</div>

<script>

function toggleMenu(){
    document.getElementById("menu").classList.toggle("show");
}

window.onclick=function(e){

    if(!e.target.matches('.profile-btn')){

        var menu=document.getElementById("menu");

        if(menu.classList.contains("show")){
            menu.classList.remove("show");
        }
    }
}

function searchQuiz(){

    let input =
    document.getElementById("searchBox")
    .value.toLowerCase();

    let cards =
    document.querySelectorAll(".grid .card");

    let found = false;

    cards.forEach(function(card){

        let title =
        card.querySelector("h2");

        if(title){

            let text =
            title.innerText.toLowerCase();

            if(text.includes(input)){

                card.style.display="block";
                found = true;

            }else{

                card.style.display="none";
            }
        }
    });

    if(found){

        document.getElementById("notFound")
        .style.display="none";

    }else{

        document.getElementById("notFound")
        .style.display="block";
    }
}

</script>

<footer class="footer">

    <div class="footer-container">

        <div class="footer-logo">
            <h2>🎯 Quiz Game</h2>
            <p>
                Learn, Play and Challenge Yourself.
                Explore hundreds of quizzes and improve
                your knowledge every day.
            </p>

            <div class="footer-images">

                <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=300" alt="">

                <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=300" alt="">

                <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?w=300" alt="">

            </div>

        </div>

        <div class="footer-links">
            <h3>Quick Links</h3>

            <a href="welcome.php">Home</a>
            <a href="profile.php">My Profile</a>
            <a href="edit_profile.php">Edit Profile</a>
            <a href="#">Categories</a>
            <a href="logout.php">Logout</a>
        </div>

        <div class="footer-contact">
            <h3>Contact</h3>

            <p>📧 support@quizgame.com</p>
            <p>📱 +91 9876543210</p>
            <p>📍 India</p>
        </div>

        <div class="footer-social">

            <h3>Follow Us</h3>

            <div class="footer-social-icons">

                <a href="https://www.linkedin.com/in/khushi-jha-6b460032a?utm_source=share_via&utm_content=profile&utm_medium=member_android">🔗 </a>LinkedIn<br>
                <a href="https://www.instagram.com/khushijha7143?igsh=cTI4cThueDFseDIw">📸 </a>Instagram
                <a href="#">🐦</a>
                <a href="#">▶️</a>
                

            </div>

        </div>

    </div>

    <div class="footer-bottom">
        © 2025 Quiz Game | Developed by KHUSHI.
    </div>

</footer>

</body>
</html>
```
