<?php
session_start();
if(!isset($_SESSION['logged_in'])){
    header("Location: parent_login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Parent Zone</title>
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;700&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Baloo 2', cursive;}
body{
    min-height:100vh;
    background:linear-gradient(180deg,#fff1b8,#ffd6e8,#b8e7ff);
    display:flex;
    justify-content:center;
    align-items:center;
}
.container{
    width:900px;
    background:white;
    border-radius:20px;
    padding:30px;
    box-shadow:0 10px 30px rgba(0,0,0,.15);
    animation:fade .6s;
}
@keyframes fade{
    from{opacity:0;transform:scale(.95);}
    to{opacity:1;transform:scale(1);}
}
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.header h2{color:#6a00ff;}
.back{
    text-decoration:none;
    background:#ff6fae;
    color:white;
    padding:8px 20px;
    border-radius:20px;
    font-weight:700;
}

/* CARDS */
.grid{
    margin-top:25px;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
    gap:20px;
}
.card{
    background:#f7f9ff;
    padding:20px;
    border-radius:16px;
}
.card h3{color:#ff3c91;margin-bottom:8px;}
.card p{font-size:14px;color:#555;}
</style>
</head>

<body>

<div class="container">

<div class="header">
    <h2>👨‍👩‍👧 Parent Zone</h2>
    <a href="dashboard.php" class="back">⬅ Dashboard</a>
</div>

<div class="grid">

    <div class="card">
        <h3>📊 Child Progress</h3>
        <p>• Learning modules opened: 6</p>
        <p>• Favorite activity: Drawing</p>
        <p>• Last active: Today</p>
    </div>

    <div class="card">
        <h3>⏱ Screen Time</h3>
        <p>Today usage: 25 minutes</p>
        <p>Recommended: Max 40 minutes</p>
    </div>

    <div class="card">
        <h3>💡 Parenting Tips</h3>
        <p>• Encourage reading daily</p>
        <p>• Avoid screens before sleep</p>
        <p>• Learn together with your child</p>
    </div>

</div>

</div>

</body>
</html>
