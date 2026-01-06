<?php
session_start();
if(!isset($_SESSION['parent'])){
    header("Location: parent_login.php");
    exit;
}
$parent = $_SESSION['parent'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Numbers Learning - KidSmart</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:linear-gradient(to bottom,#fdf6ff,#f8f3ff);}
.header{width:100%;padding:20px 50px;display:flex;justify-content:space-between;align-items:center;background:white;box-shadow:0 3px 10px rgba(0,0,0,0.1);}
.logo{font-size:36px;font-weight:700;background:linear-gradient(90deg,#ff4d8a,#ffc34d,#4dd4ff,#7b4dff);-webkit-background-clip:text;color:transparent;}
.logout-btn{padding:10px 25px;background:#7D3CFF;color:white;border:none;border-radius:50px;font-size:16px;cursor:pointer;}
.logout-btn:hover{background:#5d25d5;}
.container{width:90%;margin:40px auto;text-align:center;}
.welcome{font-size:24px;color:#4C16DD;margin-bottom:30px;}
.numbers{display:grid;grid-template-columns:repeat(auto-fit,minmax(100px,1fr));gap:20px;}
.number{background:linear-gradient(135deg,#ff9a9e,#fad0c4,#a18cd1,#fbc2eb);border-radius:25px;box-shadow:0 6px 20px rgba(0,0,0,0.2);padding:25px 0;text-align:center;font-size:36px;color:white;font-weight:700;cursor:pointer;transition:transform 0.3s, box-shadow 0.3s;}
.number:hover{transform:scale(1.1);box-shadow:0 10px 30px rgba(0,0,0,0.25);}
</style>
</head>
<body>

<div class="header">
    <div class="logo">KidSmart</div>
    <form method="post" action="logout.php">
        <button type="submit" class="logout-btn">Logout</button>
    </form>
</div>

<div class="container">
    <div class="welcome">Hello <?php echo $parent['name']; ?>! Let's learn Numbers 🎉</div>

    <div class="numbers">
        <?php for($i=1;$i<=20;$i++): ?>
            <div class="number"><?php echo $i; ?></div>
        <?php endfor; ?>
    </div>
</div>

</body>
</html>
