<?php
$showAlert = false;
$showError = false;
if($_SERVER["REQUEST_METHOD"] == "POST"){
    include 'partials/_dbconnect.php';
    $username = $_POST["username"];
    $password = $_POST["password"];
    $cpassword = $_POST["cpassword"];
    $exists=false;
    if(($password == $cpassword) && $exists==false){
        $sql = "INSERT INTO `users` ( `username`, `password`, `dt`) VALUES ('$username', '$password', current_timestamp())";
        $result = mysqli_query($conn, $sql);
        if ($result){
            $showAlert = true;
        }
    }
    else{
        $showError = "Passwords do not match";
    }
}
    
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>SignUp</title>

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

/* Signup Box */
.signup-box {
    background: #fff;
    padding: 40px;
    border-radius: 15px;
    width: 350px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    text-align: center;
}

.signup-box h1 {
    margin-bottom: 20px;
    color: #333;
}

/* Inputs */
.form-control {
    border-radius: 25px;
    padding: 10px;
}

/* Button */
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

/* Login link */
.login-link {
    margin-top: 15px;
    font-size: 14px;
}

.login-link a {
    color: #667eea;
    text-decoration: none;
    font-weight: bold;
}

.login-link a:hover {
    text-decoration: underline;
}
</style>
</head>

<body>

<div class="signup-box">

    <h1>Sign Up</h1>

    <?php
    if($showAlert){
        echo '<div class="alert alert-success">Account created successfully</div>';
    }
    if($showError){
        echo '<div class="alert alert-danger">'.$showError.'</div>';
    }
    ?>

    <!-- SAME FORM (logic unchanged) -->
    <form action="/quizGame/signup.php" method="post">

        <div class="form-group">
            <input type="text" class="form-control" name="username" placeholder="Username" required>
        </div>

        <div class="form-group">
            <input type="password" class="form-control" name="password" placeholder="Password" required>
        </div>

        <div class="form-group">
            <input type="password" class="form-control" name="cpassword" placeholder="Confirm Password" required>
            <small class="form-text text-muted">Make sure passwords match</small>
        </div>

        <button type="submit" class="btn btn-primary">Sign Up</button>
    </form>

    <!-- Login Link -->
    <div class="login-link">
        Already have an account? <a href="login.php">Login</a>
    </div>

</div>

</body>
</html>