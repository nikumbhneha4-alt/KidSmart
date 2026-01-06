<?php
session_start();

if(isset($_POST['register'])){
    $_SESSION['parent'] = [
        'name'     => $_POST['parent_name'],
        'child'    => $_POST['child_name'],
        'email'    => $_POST['email'],
        'password' => password_hash($_POST['password'], PASSWORD_DEFAULT)
    ];

    // redirect after success
    header("Refresh:2; url=parent_login.php");
    $success = true;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Parent Register - KidSmart</title>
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

/* floating hearts */
.heart{
    position:absolute;
    width:18px;height:18px;
    background:#ff6fae;
    transform:rotate(45deg);
    animation:float 12s linear infinite;
    opacity:.35;
}
.heart::before,.heart::after{
    content:'';
    position:absolute;
    width:18px;height:18px;
    background:#ff6fae;
    border-radius:50%;
}
.heart::before{top:-9px;}
.heart::after{left:-9px;}

@keyframes float{
    from{transform:translateY(100vh) rotate(45deg);}
    to{transform:translateY(-50px) rotate(45deg);}
}

/* card */
.card{
    background:#fff;
    width:340px;
    padding:22px 22px 26px;
    border-radius:34px;
    text-align:center;
    box-shadow:0 18px 35px rgba(0,0,0,.15);
    position:relative;
    z-index:1;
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
.success{color:green;font-size:15px;}
a{color:#6a00ff;font-weight:600;text-decoration:none;}
</style>
</head>
<body>

<div class="heart" style="left:15%"></div>
<div class="heart" style="left:70%;animation-duration:15s"></div>

<div class="card">
    <img class="sticker" src="https://dbdzm869oupei.cloudfront.net/img/sticker/preview/19847.png">

    <h2>Create Parent Account</h2>

    <?php if(isset($success)): ?>
        <div class="success">
            Registered successfully 🎉 <br>
            Redirecting to login...
        </div>
    <?php else: ?>
    <form method="post">
        <input type="text" name="parent_name" placeholder="Parent Name" required>
        <input type="text" name="child_name" placeholder="Child Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="register">Register</button>
    </form>

    <p>Already registered? <a href="parent_login.php">Login</a></p>
    <?php endif; ?>
</div>

</body>
</html>
