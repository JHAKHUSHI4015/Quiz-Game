<?php
$login = false;
$showError = false;
if($_SERVER["REQUEST_METHOD"] == "POST"){
    include 'partials/_dbconnect.php';
    $username = $_POST["username"];
    $password = $_POST["password"]; 
    
     
    $sql = "Select * from users where username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);
    $num = mysqli_num_rows($result);
    if ($num == 1){
        $login = true;
        session_start();
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $username;
        header("location: welcome.php");
        exit;

    } 
    else{
        $showError = "Invalid Credentials";
    }
}
    
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Login</title>

<!-- Bootstrap -->
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">

<style>
    body {
        height: 100vh;
        margin: 0;
        background: linear-gradient(135deg, #667eea, #764ba2);
        display: flex;
        justify-content: center;
        align-items: center;
        font-family: Arial, sans-serif;
    }

    .login-box {
        background: white;
        padding: 40px;
        border-radius: 15px;
        width: 350px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        text-align: center;
    }

    .login-box h1 {
        margin-bottom: 20px;
        color: #333;
    }

    .form-control {
        border-radius: 25px;
    }

    .btn-primary {
        width: 100%;
        border-radius: 25px;
        padding: 10px;
        background: #667eea;
        border: none;
    }

    .btn-primary:hover {
        background: #764ba2;
    }

    .signup-link {
        margin-top: 15px;
        font-size: 14px;
    }

    .signup-link a {
        color: #667eea;
        text-decoration: none;
        font-weight: bold;
    }

    .signup-link a:hover {
        text-decoration: underline;
    }
</style>
</head>

<body>

<div class="login-box">

    <h1>Login</h1>

    <?php
    if($showError){
        echo '<div class="alert alert-danger">'.$showError.'</div>';
    }
    ?>

    <form action="login.php" method="post">

        <div class="form-group">
            <input type="text" class="form-control" name="username" placeholder="Username" required>
        </div>

        <div class="form-group">
            <input type="password" class="form-control" name="password" placeholder="Password" required>
        </div>

        <button type="submit" class="btn btn-primary">Login</button>
    </form>

    <!-- Signup Link -->
    <div class="signup-link">
        Don't have an account? <a href="signup.php">Sign Up</a>
    </div>

</div>

</body>
</html>