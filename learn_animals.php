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
<title>Learn Animals - KidSmart</title>

<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Fredoka',cursive}

body{
  min-height:100vh;
  background: linear-gradient(180deg,#ffd6f0,#d2e7ff,#fff3c4);
  padding:20px;
  text-align:center;
}

h1{
  font-size:36px;
  color:#6a00ff;
  margin-bottom:25px;
}

/* TOP BUTTON */
.top-controls{
  position:fixed;
  top:15px;
  right:15px;
}
.mute-btn{
  padding:10px 18px;
  border-radius:25px;
  border:none;
  background:#000;
  color:#fff;
  font-weight:600;
  cursor:pointer;
}

/* GRID */
.grid{
  max-width:1200px;
  margin:auto;
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
  gap:28px;
}

/* CARD */
.animal-card{
  background:white;
  border-radius:35px;
  padding:22px;
  box-shadow:0 12px 24px rgba(0,0,0,.15);
  transition:.3s;
}

.animal-card img{
  width:160px;
  height:160px;
  object-fit:contain;
}

.animal-card h3{
  margin:12px 0;
  font-size:22px;
  color:#ff3c91;
}

/* SOUND BUTTON */
.sound-btn{
  padding:10px 22px;
  border:none;
  border-radius:25px;
  background:#ff3c91;
  color:white;
  font-size:16px;
  font-weight:600;
  cursor:pointer;
}
.sound-btn:hover{background:#7d3cff}

/* PLAYING EFFECT */
.animal-card.playing{
  animation:jump .6s ease;
  box-shadow:0 0 28px #ff3c91;
}

@keyframes jump{
  0%{transform:scale(1)}
  50%{transform:scale(1.15) rotate(3deg)}
  100%{transform:scale(1)}
}

/* BACK */
.back{
  display:inline-block;
  margin:40px auto 10px;
  padding:14px 40px;
  background:#7d3cff;
  color:white;
  border-radius:40px;
  text-decoration:none;
  font-weight:600;
  font-size:18px;
}
.back:hover{background:#ff3c91}
</style>
</head>

<body>

<h1>Tap an Animal 🐾</h1>

<div class="top-controls">
  <button class="mute-btn" onclick="toggleMute()">🔊 Sound ON</button>
</div>

<div class="grid">

  <div class="animal-card" id="dog">
    <img src="https://i.pinimg.com/736x/1f/16/f9/1f16f932ecca0df62cac42cd05c38e37.jpg">
    <h3>Dog</h3>
    <button class="sound-btn" onclick="playSound('dog')">🔊 Sound</button>
  </div>

  <div class="animal-card" id="cat">
    <img src="https://ih1.redbubble.net/image.5242300593.6041/st,small,507x507-pad,600x600,f8f8f8.u1.jpg">
    <h3>Cat</h3>
    <button class="sound-btn" onclick="playSound('cat')">🔊 Sound</button>
  </div>

  <div class="animal-card" id="cow">
    <img src="https://img.freepik.com/premium-vector/cute-cow-sticker_134830-496.jpg">
    <h3>Cow</h3>
    <button class="sound-btn" onclick="playSound('cow')">🔊 Sound</button>
  </div>

  <div class="animal-card" id="lion">
    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQnoS05Z69HcMCDIC5Wx5bWecTqj0Z9J6jqtg&s">
    <h3>Lion</h3>
    <button class="sound-btn" onclick="playSound('lion')">🔊 Sound</button>
  </div>

  <div class="animal-card" id="elephant">
    <img src="https://m.media-amazon.com/images/I/51TqfGGhHvL.jpg">
    <h3>Elephant</h3>
    <button class="sound-btn" onclick="playSound('elephant')">🔊 Sound</button>
  </div>

  <div class="animal-card" id="horse">
    <img src="https://img.freepik.com/premium-vector/cute-horse-sticker_134830-531.jpg">
    <h3>Horse</h3>
    <button class="sound-btn" onclick="playSound('horse')">🔊 Sound</button>
  </div>

  <div class="animal-card" id="monkey">
    <img src="https://img.freepik.com/premium-vector/cute-monkey-sticker_134830-518.jpg">
    <h3>Monkey</h3>
    <button class="sound-btn" onclick="playSound('monkey')">🔊 Sound</button>
  </div>

  <div class="animal-card" id="sheep">
    <img src="https://img.freepik.com/premium-vector/cute-sheep-sticker_134830-520.jpg">
    <h3>Sheep</h3>
    <button class="sound-btn" onclick="playSound('sheep')">🔊 Sound</button>
  </div>

</div>

<a href="dashboard.php" class="back">← Back to Dashboard</a>

<script>
let muted=false;
let lastSound=null;

function toggleMute(){
  muted=!muted;
  document.querySelector(".mute-btn").innerText =
    muted ? "🔇 Sound OFF" : "🔊 Sound ON";
}

function playSound(animal){
  if(muted) return;

  const sounds={
    dog:"https://actions.google.com/sounds/v1/animals/dog_bark.ogg",
    cat:"https://actions.google.com/sounds/v1/animals/cat_purr_close.ogg",
    cow:"https://actions.google.com/sounds/v1/animals/cow_moo.ogg",
    lion:"https://actions.google.com/sounds/v1/animals/lion_roar.ogg",
    elephant:"https://actions.google.com/sounds/v1/animals/elephant_trumpet.ogg",
    horse:"https://actions.google.com/sounds/v1/animals/horse_whinny.ogg",
    monkey:"https://actions.google.com/sounds/v1/animals/monkey_chatter.ogg",
    sheep:"https://actions.google.com/sounds/v1/animals/sheep_baa.ogg"
  };

  if(lastSound){
    lastSound.pause();
    lastSound.currentTime=0;
  }

  const audio=new Audio(sounds[animal]);
  lastSound=audio;

  const card=document.getElementById(animal);
  card.classList.add("playing");

  audio.play();
  audio.onended=()=>card.classList.remove("playing");
}
</script>

</body>
</html>
