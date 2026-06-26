<?php
session_start();

$username = isset($_SESSION['username']) ? $_SESSION['username'] : "Guest";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit_Profile</title>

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
    padding:20px;
}

.profile-card{
    width:100%;
    max-width:650px;
    background:rgba(255,255,255,0.12);
    backdrop-filter:blur(15px);
    border-radius:25px;
    padding:35px;
    box-shadow:0 8px 32px rgba(0,0,0,0.2);
    border:1px solid rgba(255,255,255,0.2);
}

.profile-header{
    text-align:center;
    margin-bottom:30px;
}

.avatar{
    width:110px;
    height:110px;
    border-radius:50%;
    background:white;
    color:#667eea;
    font-size:45px;
    font-weight:bold;
    display:flex;
    justify-content:center;
    align-items:center;
    margin:auto;
    margin-bottom:15px;
}

.profile-header h2{
    color:white;
    font-size:28px;
}

.profile-header p{
    color:#ddd;
    margin-top:5px;
}

.input-group{
    margin-bottom:18px;
}

.input-group label{
    display:block;
    color:white;
    margin-bottom:6px;
    font-weight:600;
}

.input-group input{
    width:100%;
    padding:12px 15px;
    border:none;
    border-radius:12px;
    outline:none;
    font-size:15px;
}

.gender-box{
    display:flex;
    gap:25px;
    color:white;
    margin-top:8px;
}

.gender-box label{
    cursor:pointer;
}

.save-btn{
    width:100%;
    padding:14px;
    border:none;
    border-radius:14px;
    background:white;
    color:#667eea;
    font-size:17px;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

.save-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 5px 15px rgba(255,255,255,0.3);
}

.back-btn{
    display:block;
    text-align:center;
    margin-top:15px;
    color:white;
    text-decoration:none;
}

</style>
</head>

<body>

<div class="profile-card">

    <div class="profile-header">

        <div class="avatar">
            <?php echo strtoupper(substr($username,0,1)); ?>
        </div>

        <h2><?php echo $username; ?></h2>
        <p>Quiz Game Member</p>

    </div>

    <form action="update_profile.php" method="POST">

        <div class="input-group">
            <label>Full Name</label>
            <input type="text" name="fullname" value="<?php echo $username; ?>" placeholder="Enter Full Name">
        </div>

        <div class="input-group">
            <label>Gender</label>

            <div class="gender-box">
                <label>
                    <input type="radio" name="gender" value="Male">
                    Male
                </label>

                <label>
                    <input type="radio" name="gender" value="Female">
                    Female
                </label>
            </div>
        </div>

        <div class="input-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="Enter Email">
        </div>

        <div class="input-group">
            <label>Phone Number</label>
            <input type="text" name="phone" placeholder="Enter Phone Number">
        </div>

        <div class="input-group">
            <label>College</label>
            <input type="text" name="college" placeholder="Enter College Name">
        </div>

        <div class="input-group">
            <label>City</label>
            <input type="text" name="city" placeholder="Enter City">
        </div>

        <button type="submit" class="save-btn">
            Save Profile
        </button>

    </form>

    <a href="welcome.php" class="back-btn">
        ← Back to Dashboard
    </a>

</div>

</body>
</html>
```
