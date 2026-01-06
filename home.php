<?php
// KidSmart Home Page – No Login Required
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>KidSmart – Fun Learning for Kids</title>
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;700&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Baloo 2', cursive;
}

body{
    min-height:100vh;
    background: linear-gradient(180deg,#b8e7ff,#ffd6e8,#fff1b8);
    position:relative;
    overflow-x:hidden;
    color:#333;
}

/* HEADER */
.header{
    position:sticky;
    top:0;
    z-index:99;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:18px 40px;
    background: rgba(255,255,255,0.7);
    backdrop-filter: blur(10px);
}
.logo{
    font-size:40px;
    font-weight:700;
    background: linear-gradient(90deg,#ff6fae,#ffb703,#42d6ff);
    -webkit-background-clip:text;
    color:transparent;
}
.nav a{
    background:linear-gradient(90deg,#ff6fae,#ff9f6e);
    padding:10px 22px;
    border-radius:40px;
    text-decoration:none;
    color:white;
    font-weight:700;
    box-shadow:0 6px 18px rgba(0,0,0,0.2);
    transition:.3s;
}
.nav a:hover{
    transform:scale(1.08);
}

/* HERO */
.hero{
    display:flex;
    align-items:center;
    justify-content:center;
    padding:80px 20px 50px;
    text-align:center;
    flex-direction:column;
    gap:24px;
}
.hero h1{
    font-size:56px;
    line-height:1.2;
    color:#6a00ff;
}
.hero h1 span{
    color:#ff6fae;
}
.hero p{
    font-size:20px;
    max-width:600px;
    color:#444;
}

/* BUTTON */
.btn{
    background:linear-gradient(90deg,#ff6fae,#ff9f6e);
    color:white;
    padding:16px 44px;
    border-radius:60px;
    font-size:18px;
    font-weight:700;
    text-decoration:none;
    box-shadow:0 10px 25px rgba(0,0,0,0.25);
    transition:.3s;
}
.btn:hover{
    transform:scale(1.1);
}

/* FOOTER (FIXED) */
.footer{
    background:transparent;
    text-align:center;
    padding:40px 20px 20px;
    font-weight:600;
    color:#555;
    margin-top:80px;
}

/* CLOUDS */
.cloud{
    position:absolute;
    background:white;
    width:90px;
    height:35px;
    border-radius:50px;
    opacity:.5;
    animation:cloudMove linear infinite;
}
.cloud::before,.cloud::after{
    content:'';
    position:absolute;
    background:white;
    border-radius:50%;
}
.cloud::before{width:40px;height:40px;top:-20px;left:10px;}
.cloud::after{width:50px;height:50px;top:-25px;right:10px;}

@keyframes cloudMove{
    from{transform:translateX(-120px);}
    to{transform:translateX(120vw);}
}

/* FLOATING DOTS (NEW & CUTE) */
.dot{
    position:absolute;
    width:14px;
    height:14px;
    border-radius:50%;
    opacity:0.4;
    animation:floatDot linear infinite;
}
@keyframes floatDot{
    from{transform:translateY(100vh);}
    to{transform:translateY(-50px);}
}

/* RESPONSIVE */
@media(max-width:900px){
    .hero h1{font-size:42px;}
    .btn{padding:12px 30px;}
}
</style>
</head>

<body>

<!-- FLOATING DOTS -->
<div class="dot" style="left:15%;background:#ff9fcb;animation-duration:18s"></div>
<div class="dot" style="left:35%;background:#ffd36f;animation-duration:22s"></div>
<div class="dot" style="left:60%;background:#9be7ff;animation-duration:20s"></div>
<div class="dot" style="left:80%;background:#cdb4ff;animation-duration:25s"></div>

<!-- CLOUDS -->
<div class="cloud" style="top:18%;animation-duration:40s"></div>
<div class="cloud" style="top:32%;animation-duration:55s"></div>

<!-- HEADER -->
<div class="header">
    <div class="logo">KidSmart</div>
    <div class="nav">
        <a href="parent_login.php">Parent Login</a>
    </div>
</div>

<!-- HERO -->
<div class="hero">
    <h1>Smart & Fun <span>Learning</span><br>for Little Kids 🧸</h1>
    <p>
        KidSmart helps parents guide their children through playful learning,
        creativity and fun activities every day 🌈
    </p>

    <a href="parent_register.php" class="btn">Get Started</a>
</div>

<!-- FOOTER -->
<div class="footer">
    © 2025 KidSmart Learning • Made with 💜 for Kids
</div>

</body>
</html>
