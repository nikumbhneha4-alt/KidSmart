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
<title>Learn Alphabets - KidSmart</title>
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;700&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Baloo 2', cursive;}

body{
  background: linear-gradient(180deg,#ccefff,#ffe0f0,#fff3c4);
  min-height:100vh;
  padding:20px;
  text-align:center;
}

h1{
  font-size:34px;
  color:#6a00ff;
  margin:15px 0 8px;
}
.subtitle{
  color:#555;
  font-size:16px;
  margin-bottom:25px;
}

/* GRID */
.grid{
  max-width:1100px;
  margin:auto;
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(120px,1fr));
  gap:22px;
}

/* CARD */
.card{
  background:white;
  border-radius:22px;
  padding:25px 10px;
  box-shadow:0 10px 25px rgba(0,0,0,.12);
  cursor:pointer;
  transition:.3s;
  position:relative;
}
.card:hover{
  transform:translateY(-10px) scale(1.1);
  background:#ffb703;
  color:white;
}

/* LETTER */
.letter{
  font-size:48px;
  font-weight:700;
  color:#6a00ff;
}
.card:hover .letter{
  color:white;
}

/* WORD */
.word{
  font-size:14px;
  margin-top:6px;
  color:#555;
}
.card:hover .word{
  color:white;
}

/* BACK */
.back{
  display:inline-block;
  margin:40px auto 20px;
  padding:12px 28px;
  background:#7d3cff;
  color:white;
  border-radius:30px;
  text-decoration:none;
  font-weight:700;
  transition:.3s;
}
.back:hover{
  transform:scale(1.12);
  background:#ff3c91;
}

.footer{
  margin-top:20px;
  color:#555;
  font-size:14px;
}
</style>
</head>

<body>

<h1>Learn Alphabets 🔤</h1>
<div class="subtitle">Tap a letter to hear it 🎵</div>

<div class="grid">

  <div class="card" onclick="speak('A for Apple')">
    <div class="letter">A</div>
    <div class="word">Apple 🍎</div>
  </div>

  <div class="card" onclick="speak('B for Ball')">
    <div class="letter">B</div>
    <div class="word">Ball ⚽</div>
  </div>

  <div class="card" onclick="speak('C for Cat')">
    <div class="letter">C</div>
    <div class="word">Cat 🐱</div>
  </div>

  <div class="card" onclick="speak('D for Dog')">
    <div class="letter">D</div>
    <div class="word">Dog 🐶</div>
  </div>

  <div class="card" onclick="speak('E for Elephant')">
    <div class="letter">E</div>
    <div class="word">Elephant 🐘</div>
  </div>

  <div class="card" onclick="speak('F for Fish')">
    <div class="letter">F</div>
    <div class="word">Fish 🐟</div>
  </div>

  <div class="card" onclick="speak('G for Grapes')">
    <div class="letter">G</div>
    <div class="word">Grapes 🍇</div>
  </div>

  <div class="card" onclick="speak('H for Hat')">
    <div class="letter">H</div>
    <div class="word">Hat 🎩</div>
  </div>

  <div class="card" onclick="speak('I for Ice Cream')">
    <div class="letter">I</div>
    <div class="word">Ice Cream 🍦</div>
  </div>

  <div class="card" onclick="speak('J for Jug')">
    <div class="letter">J</div>
    <div class="word">Jug 🫗</div>
  </div>

  <div class="card" onclick="speak('K for Kite')">
    <div class="letter">K</div>
    <div class="word">Kite 🪁</div>
  </div>

  <div class="card" onclick="speak('L for Lion')">
    <div class="letter">L</div>
    <div class="word">Lion 🦁</div>
  </div>

  <div class="card" onclick="speak('M for Mango')">
    <div class="letter">M</div>
    <div class="word">Mango 🥭</div>
  </div>

  <div class="card" onclick="speak('N for Nest')">
    <div class="letter">N</div>
    <div class="word">Nest 🪺</div>
  </div>

  <div class="card" onclick="speak('O for Orange')">
    <div class="letter">O</div>
    <div class="word">Orange 🍊</div>
  </div>

  <div class="card" onclick="speak('P for Parrot')">
    <div class="letter">P</div>
    <div class="word">Parrot 🦜</div>
  </div>

  <div class="card" onclick="speak('Q for Queen')">
    <div class="letter">Q</div>
    <div class="word">Queen 👑</div>
  </div>

  <div class="card" onclick="speak('R for Rabbit')">
    <div class="letter">R</div>
    <div class="word">Rabbit 🐰</div>
  </div>

  <div class="card" onclick="speak('S for Sun')">
    <div class="letter">S</div>
    <div class="word">Sun ☀️</div>
  </div>

  <div class="card" onclick="speak('T for Tiger')">
    <div class="letter">T</div>
    <div class="word">Tiger 🐯</div>
  </div>

  <div class="card" onclick="speak('U for Umbrella')">
    <div class="letter">U</div>
    <div class="word">Umbrella ☂️</div>
  </div>

  <div class="card" onclick="speak('V for Van')">
    <div class="letter">V</div>
    <div class="word">Van 🚐</div>
  </div>

  <div class="card" onclick="speak('W for Watch')">
    <div class="letter">W</div>
    <div class="word">Watch ⌚</div>
  </div>

  <div class="card" onclick="speak('X for Xylophone')">
    <div class="letter">X</div>
    <div class="word">Xylophone 🎶</div>
  </div>

  <div class="card" onclick="speak('Y for Yak')">
    <div class="letter">Y</div>
    <div class="word">Yak 🦬</div>
  </div>

  <div class="card" onclick="speak('Z for Zebra')">
    <div class="letter">Z</div>
    <div class="word">Zebra 🦓</div>
  </div>

</div>

<a href="learn_menu.php" class="back">← Back</a>

<div class="footer">
  © 2025 KidSmart • Learn Alphabets 💜
</div>

<script>
function speak(text){
  const msg = new SpeechSynthesisUtterance(text);
  msg.rate = 0.8;
  msg.pitch = 1.2;
  speechSynthesis.speak(msg);
}
</script>

</body>
</html>
