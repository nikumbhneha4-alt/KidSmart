<?php
session_start();
if(!isset($_SESSION['logged_in'])){
    header("Location: parent_login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Learn Shapes - KidSmart</title>

<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Baloo 2', cursive;}

body{
  min-height:100vh;
  background: linear-gradient(180deg,#ffd6e8,#ffe9f3,#fff);
  text-align:center;
  padding:25px;
  overflow:hidden;
}

/* FLOATING BUBBLES */
.bubble{
  position:absolute;
  bottom:-120px;
  width:60px;
  height:60px;
  border-radius:50%;
  opacity:.25;
  animation: float 18s linear infinite;
}
@keyframes float{
  0%{transform:translateY(0);}
  100%{transform:translateY(-130vh);}
}

h1{
  font-size:34px;
  color:#ff3c91;
  margin:20px 0 35px;
}

/* GRID */
.grid{
  max-width:1200px;
  margin:auto;
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
  gap:35px;
}

/* CARD */
.card{
  background:white;
  border-radius:35px;
  padding:40px 15px;
  box-shadow:0 14px 30px rgba(0,0,0,.15);
  cursor:pointer;
  transition:.3s;
}
.card:hover{
  transform:scale(1.12);
}

/* SHAPE */
.shape{
  margin:0 auto 18px;
}

/* SHAPES */
.circle{
  width:90px;height:90px;
  background:#ff5252;
  border-radius:50%;
}

.square{
  width:90px;height:90px;
  background:#4caf50;
}

.rectangle{
  width:120px;height:70px;
  background:#2196f3;
}

.triangle{
  width:0;height:0;
  border-left:50px solid transparent;
  border-right:50px solid transparent;
  border-bottom:90px solid #ff9800;
}

.oval{
  width:120px;height:70px;
  background:#9c27b0;
  border-radius:50%;
}

.star{
  font-size:90px;
  color:#ffc107;
}

.card span{
  font-size:22px;
  font-weight:700;
}

/* POPUP */
.popup{
  position:fixed;
  inset:0;
  background:rgba(0,0,0,.4);
  display:none;
  align-items:center;
  justify-content:center;
  z-index:999;
}

.popup-box{
  background:white;
  padding:45px;
  border-radius:45px;
  animation:pop .4s ease;
}

.popup h2{
  font-size:46px;
  color:#ff3c91;
}

.big-shape{
  margin:25px auto;
  transform:scale(1.5);
}

@keyframes pop{
  from{transform:scale(.5);opacity:0;}
  to{transform:scale(1);opacity:1;}
}

/* BACK */
.back{
  display:inline-block;
  margin-top:45px;
  padding:15px 40px;
  background:#7d3cff;
  color:white;
  border-radius:40px;
  text-decoration:none;
  font-weight:700;
  font-size:18px;
}
.back:hover{background:#ff3c91;}
</style>
</head>

<body>

<!-- BUBBLES -->
<div class="bubble" style="left:5%;background:red"></div>
<div class="bubble" style="left:25%;background:blue;animation-delay:4s"></div>
<div class="bubble" style="left:45%;background:green;animation-delay:8s"></div>
<div class="bubble" style="left:65%;background:orange;animation-delay:2s"></div>
<div class="bubble" style="left:85%;background:purple;animation-delay:6s"></div>

<h1>Tap a Shape 🔷</h1>

<div class="grid">

  <div class="card" onclick="openPopup('Circle')">
    <div class="shape circle"></div>
    <span>Circle</span>
  </div>

  <div class="card" onclick="openPopup('Square')">
    <div class="shape square"></div>
    <span>Square</span>
  </div>

  <div class="card" onclick="openPopup('Rectangle')">
    <div class="shape rectangle"></div>
    <span>Rectangle</span>
  </div>

  <div class="card" onclick="openPopup('Triangle')">
    <div class="shape triangle"></div>
    <span>Triangle</span>
  </div>

  <div class="card" onclick="openPopup('Oval')">
    <div class="shape oval"></div>
    <span>Oval</span>
  </div>

  <div class="card" onclick="openPopup('Star')">
    <div class="shape star">⭐</div>
    <span>Star</span>
  </div>

</div>

<a href="dashboard.php" class="back">← Back to Dashboard</a>

<!-- POPUP -->
<div class="popup" id="popup">
  <div class="popup-box">
    <h2 id="shapeName"></h2>
    <div class="big-shape" id="bigShape"></div>
  </div>
</div>

<script>
function openPopup(shape){
  shapeName.innerText=shape;

  let html="";
  if(shape==="Circle") html='<div class="shape circle"></div>';
  if(shape==="Square") html='<div class="shape square"></div>';
  if(shape==="Rectangle") html='<div class="shape rectangle"></div>';
  if(shape==="Triangle") html='<div class="shape triangle"></div>';
  if(shape==="Oval") html='<div class="shape oval"></div>';
  if(shape==="Star") html='<div class="shape star">⭐</div>';

  bigShape.innerHTML=html;
  popup.style.display="flex";

  const msg=new SpeechSynthesisUtterance(shape);
  msg.rate=0.8;
  msg.pitch=1.2;
  speechSynthesis.speak(msg);

  setTimeout(()=>popup.style.display="none",2800);
}
</script>

</body>
</html>
