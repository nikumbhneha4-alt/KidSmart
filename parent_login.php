<?php
session_start();
$error = "";

if(isset($_POST['login'])){
    if(isset($_SESSION['parent']) &&
        $_SESSION['parent']['email'] === $_POST['email'] &&
        password_verify($_POST['password'], $_SESSION['parent']['password'])
    ){
        $_SESSION['logged_in'] = true;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Wrong email or password 🐘";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Parent Login - KidSmart</title>
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;700&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;font-family:'Baloo 2', cursive;}
body{
    margin:0;
    height:100vh;
    background:linear-gradient(180deg,#b8e7ff,#ffd6e8,#fff1b8);
    display:flex;
    justify-content:center;
    align-items:center;
    overflow:hidden;
}

/* card */
.card{
    background:#fff;
    width:340px;
    padding:22px 22px 26px;
    border-radius:34px;
    text-align:center;
    box-shadow:0 18px 35px rgba(0,0,0,.15);
}
.sticker{
    width:170px;
    margin:-60px auto 6px;
    display:block;
}
h2{color:#ff6fae;margin-bottom:6px;}
input{
    width:90%;
    padding:10px;
    margin:6px 0;
    border-radius:30px;
    border:1px solid #ccc;
}
button{
    width:95%;
    padding:11px;
    background:linear-gradient(90deg,#ff6fae,#ff9f6e);
    border:none;
    color:white;
    font-size:17px;
    border-radius:30px;
    font-weight:700;
}
.error{color:red;font-size:14px;}
a{color:#6a00ff;font-weight:600;text-decoration:none;}
</style>
</head>
<body>

<div class="card">
    <img class="sticker" src="https://dbdzm869oupei.cloudfront.net/img/sticker/preview/19847.png">

    <h2>Welcome Back 💖</h2>

    <?php if($error) echo "<div class='error'>$error</div>"; ?>

    <form method="post">
        <input type="email" name="email" placeholder="Parent Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="login">Login</button>
    </form>

    <p>New here? <a href="parent_register.php">Register</a></p>
</div>

</body>
</html>
