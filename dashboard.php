<?php 
session_start();
if(!isset($_SESSION['logged_in'])){
    header("Location: parent_login.php");
    exit;
}
$parentName = htmlspecialchars($_SESSION['parent']['name']);
$childName  = htmlspecialchars($_SESSION['parent']['child']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>KidSmart Dashboard</title>

<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;700&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Baloo 2', cursive;}

body{
    min-height:100vh;
    background: linear-gradient(180deg,#ccefff,#ffe0f0,#fff3c4);
    position:relative;
    overflow-x:hidden;
    transition:.5s;
}
.fade-out{
    opacity:0;
    transform:scale(.98);
}

/* HEADER */
.header{
    max-width:1100px;
    margin:20px auto;
    padding:16px 25px;
    background:#fff;
    border-radius:18px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
}
.logo{
    font-size:28px;
    font-weight:700;
    color:#6a00ff;
}
.header a{
    text-decoration:none;
    padding:8px 18px;
    border-radius:25px;
    font-weight:700;
    margin-left:8px;
}
.parent-zone{
    background:#fff3c4;
    color:#6a00ff;
}
.logout{
    background:#ffe0f0;
    color:#ff3c91;
}

/* WELCOME */
.welcome{
    max-width:1100px;
    margin:15px auto 30px;
    padding:0 20px;
}
.welcome h1{font-size:30px;color:#ff3c91;}
.welcome p{margin-top:6px;color:#555;font-size:16px;}

/* GRID */
.grid{
    max-width:1100px;
    margin:auto;
    padding:0 20px 50px;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
    gap:22px;
}

/* CARD */
.card{
    background:white;
    border-radius:22px;
    padding:24px 20px 70px;
    box-shadow:0 10px 25px rgba(0,0,0,.1);
    transition:.3s;
    cursor:pointer;
    position:relative;
}
.card:hover{transform:translateY(-8px) scale(1.04);}

.card h3{color:#6a00ff;font-size:20px;}
.card p{font-size:14px;color:#666;margin-top:6px;}

/* STICKER */
.icon{
    width:72px;
    height:72px;
    position:absolute;
    bottom:15px;
    right:15px;
    animation: floatSticker 3s ease-in-out infinite;
}
.icon img{
    width:100%;
    height:100%;
    object-fit:contain;
}
.card:hover .icon{
    animation: popSticker .6s ease;
}

/* ANIMATIONS */
@keyframes floatSticker{
    0%{transform:translateY(0) scale(1);}
    50%{transform:translateY(-12px) scale(1.08);}
    100%{transform:translateY(0) scale(1);}
}
@keyframes popSticker{
    0%{transform:scale(1);}
    50%{transform:scale(1.25);}
    100%{transform:scale(1);}
}

/* FOOTER */
.footer{
    text-align:center;
    padding:20px;
    font-size:14px;
    color:#555;
}
</style>
</head>
<body>

<!-- HEADER -->
<div class="header">
    <div class="logo">KidSmart</div>
    <div>
        <a href="#" class="parent-zone" onclick="goParent()">Parent Zone 🔒</a>
        <a href="logout.php" class="logout">Logout</a>
    </div>
</div>

<!-- WELCOME -->
<div class="welcome">
    <h1>Hello <?= $parentName ?> 👋</h1>
    <p>Pick something fun for <?= $childName ?> 🌈</p>
</div>

<!-- GRID -->
<div class="grid">

    <div class="card" onclick="location='learn_menu.php'">
        <h3>Learn</h3>
        <p>Letters & numbers</p>
        <div class="icon">
            <img src="https://png.pngtree.com/png-vector/20230809/ourmid/pngtree-girl-reading-with-cartoon-flower-pot-and-book-vector-png-image_6838374.png">
        </div>
    </div>

    <div class="card" onclick="location='draw_fun.php'">
        <h3>Draw</h3>
        <p>Creative coloring</p>
        <div class="icon">
            <img src="https://img.freepik.com/premium-vector/water-colors-concept-vector-icon-eps-10-file_848977-7535.jpg">
        </div>
    </div>

    <div class="card" onclick="location='tap.php'">
        <h3>Tap & Match</h3>
        <p>Memory game</p>
        <div class="icon">
            <img src="https://static.vecteezy.com/system/resources/thumbnails/007/033/470/small_2x/touch-icon-design-free-vector.jpg">
        </div>
    </div>
    

    <div class="card" onclick="location='baby_sleep.php'">
        <h3>Baby Sleep</h3>
        <p>Calm sounds</p>
        <div class="icon">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSprCv7yNPh8ax-P1klAaBcqisTbxgoOZOAlQ&s">
        </div>
    </div>

    <div class="card" onclick="location='puzzle.php'">
        <h3>Puzzle</h3>
        <p>Brain fun</p>
        <div class="icon">
            <img src="https://cdn-icons-png.flaticon.com/256/10936/10936416.png">
        </div>
    </div>

    <div class="card" onclick="location='maths.php'">
        <h3>Math</h3>
        <p>Counting fun</p>
        <div class="icon">
            <img src="https://e7.pngegg.com/pngimages/847/490/png-clipart-street-music-academy-art-stories-faces-mathematics-mathematical-game-christmas-math-kids-math-game-mammal.png">
        </div>
    </div>
 <!-- ✅ POEMS -->
    <div class="card" onclick="location='poems.php'">
        <h3>Poems</h3>
        <p>Rhymes & fun poems</p>
        <div class="icon">
            <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png">
        </div>
    </div>




<!-- ✅ STORIES -->
    <div class="card" onclick="location='stories.php'">
        <h3>Stories</h3>
        <p>Short moral stories</p>
        <div class="icon">
            <img src="https://cdn-icons-png.flaticon.com/512/3870/3870992.png">
        </div>
    </div>


</div>

<div class="footer">
    © 2025 KidSmart • Fun & Learning 💜
</div>

<script>
function goParent(){
    document.body.classList.add("fade-out");
    setTimeout(()=>{
        window.location.href="parent_zone.php";
    },500);
}
</script>

</body>
</html>
