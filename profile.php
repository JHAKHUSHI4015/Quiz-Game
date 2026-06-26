<?php
session_start();
include 'partials/_dbconnect.php';

$username = $_SESSION['username'];

$result = mysqli_query(
    $conn,
    "SELECT * FROM profiles WHERE username='$username'"
);

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>My Profile</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#667eea,#764ba2);
}

.profile-card{
    width:650px;
    background:rgba(255,255,255,.12);
    backdrop-filter:blur(15px);
    border-radius:25px;
    padding:35px;
    color:white;
    box-shadow:0 8px 32px rgba(0,0,0,.25);
}

.avatar{
    width:110px;
    height:110px;
    border-radius:50%;
    background:white;
    color:#667eea;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:40px;
    font-weight:bold;
    margin:auto;
}

h2{
    text-align:center;
    margin-top:15px;
}

.info{
    margin-top:30px;
}

.row{
    display:flex;
    justify-content:space-between;
    padding:12px 0;
    border-bottom:1px solid rgba(255,255,255,.2);
}

.label{
    font-weight:bold;
}

.btn{
    display:inline-block;
    margin-top:25px;
    padding:12px 25px;
    background:white;
    color:#667eea;
    text-decoration:none;
    border-radius:10px;
    font-weight:bold;
}

.center{
    text-align:center;
}

</style>

</head>
<body>

<div class="profile-card">

    <div class="avatar">
        <?php echo strtoupper(substr($username,0,1)); ?>
    </div>

    <h2><?php echo $username; ?></h2>

    <div class="info">

        <div class="row">
            <span class="label">Full Name</span>
            <span><?php echo $row['fullname']; ?></span>
        </div>

        <div class="row">
            <span class="label">Gender</span>
            <span><?php echo $row['gender']; ?></span>
        </div>

        <div class="row">
            <span class="label">Email</span>
            <span><?php echo $row['email']; ?></span>
        </div>

        <div class="row">
            <span class="label">Phone</span>
            <span><?php echo $row['phone']; ?></span>
        </div>

        <div class="row">
            <span class="label">College</span>
            <span><?php echo $row['college']; ?></span>
        </div>

        <div class="row">
            <span class="label">City</span>
            <span><?php echo $row['city']; ?></span>
        </div>

    </div>

    <div class="center">
        <a href="edit_profile.php" class="btn">
            Edit Profile
        </a>
    </div>

</div>

</body>
</html>
```

