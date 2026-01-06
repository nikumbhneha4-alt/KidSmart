<?php
session_start();
if(!isset($_SESSION['child'])){
    header("Location: child_login.php");
    exit;
}
$child = $_SESSION['child'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>KidSmart Home</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#f8f3ff;}
.header{width:100%;padding:20px 50px;background:white;display:flex;justify-content:space-between;align-items:center;box-shadow:0 3px 12px rgba(0,0,0,0.08);}
.logo{font-size:28px;font-weight:700;background:linear-gradient(90deg,#ff4d8a,#ffc34d,#4dd4ff,#7b4dff);-webkit-background-clip:text;color:transparent;animation:logoColor 6s infinite linear;}
@keyframes logoColor{0%{background-position:0%;}100%{background-position:300%;}}
.logout-btn{padding:10px 25px;background:#7D3CFF;color:white;border:none;border-radius:50px;font-weight:600;cursor:pointer;transition:0.3s;}
.logout-btn:hover{background:#5d25d5;}
.container{width:90%;margin:40px auto;text-align:center;}
.welcome{font-size:22px;color:#4C16DD;margin-bottom:30px;}
.cards{display:flex;flex-wrap:wrap;justify-content:center;gap:20px;}
.card{width:180px;height:180px;background:white;border-radius:20px;box-shadow:0 6px 20px rgba(0,0,0,0.15);display:flex;flex-direction:column;justify-content:center;align-items:center;font-size:18px;font-weight:600;color:#7D3CFF;cursor:pointer;transition:0.3s;}
.card:hover{transform:scale(1.05);}
.card span{font-size:48px;margin-bottom:10px;}
</style>
</head>
<body>

<div class="header">
    <div class="logo">KidSmart</div>
    <form method="post" action="child_logout.php">
        <button type="submit" class="logout-btn">Logout</button>
    </form>
</div>

<div class="container">
    <div class="welcome">Welcome, <?php echo $child['name']; ?>! Choose a learning section:</div>

    <div class="cards">
        <div class="card" onclick="location.href='abc_learning.php'">
            <span>🔤</span>
            ABC Learning
        </div>
        <div class="card" onclick="location.href='numbers.php'">
            <span>🔢</span>
            Numbers
        </div>
        <div class="card" onclick="location.href='games.php'">
            <span>🎮</span>
            Mini Games
        </div>
        <div class="card" onclick="location.href='stories.php'">
            <span>📖</span>
            Stories
        </div>
        <div class="card" onclick="location.href='rewards.php'">
            <span>🏆</span>
            Rewards
        </div>
    </div>
</div>

</body>
</html>
