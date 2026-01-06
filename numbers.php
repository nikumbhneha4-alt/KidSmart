<?php
session_start();
if(!isset($_SESSION['logged_in'])){
    header("Location: parent_login.php");
    exit;
}
$childName  = $_SESSION['parent']['child'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Baby Sleep - KidSmart</title>

<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;700&display=swap" rel="stylesheet">

<style>
body{
    font-family:'Baloo 2', cursive;
    margin:0;
    min-height:100vh;
    background: linear-gradient(180deg,#0b1c3d,#1f4068,#5f9cff);
    display:flex;
    flex-direction:column;
    align-items:center;
    color:white;
    text-align:center;
}
.header{
    width:100%;
    max-width:1000px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px;
}
.logo{
    font-size:26px;
    font-weight:700;
    background: linear-gradient(90deg,#ffb703,#ffd6f0,#8ec5ff);
    -webkit-background-clip:text;
    color:transparent;
}
.back{
    padding:8px 20px;
    background:#ffb703;
    color:#000;
    border-radius:30px;
    text-decoration:none;
    font-weight:700;
}
h1{margin-top:10px;}
h2{font-weight:500;opacity:0.9;}

.moon{
    font-size:120px;
    margin:20px;
    animation: float 4s ease-in-out infinite;
}
@keyframes float{
    0%{transform:translateY(0);}
    50%{transform:translateY(-15px);}
    100%{transform:translateY(0);}
}

.controls{
    display:flex;
    gap:15px;
    flex-wrap:wrap;
    justify-content:center;
    margin:20px 0;
}
button{
    padding:15px 25px;
    border:none;
    border-radius:30px;
    background:#ffd166;
    font-size:18px;
    cursor:pointer;
    font-weight:700;
}
button:hover{background:#ffb703;}

.timer{
    margin-top:15px;
    font-size:20px;
}

.stars{
    position:fixed;
    inset:0;
    pointer-events:none;
    background-image:radial-gradient(white 1px, transparent 1px);
    background-size:40px 40px;
    opacity:0.3;
}
</style>
</head>

<body>

<div class="stars"></div>

<div class="header">
    <div class="logo">KidSmart</div>
    <a href="dashboard.php" class="back">Back</a>
</div>

<h1>Good Night <?php echo htmlspecialchars($childName); ?> 🌙</h1>
<h2>Sweet Dreams Baby 😴</h2>

<div class="moon">🌙</div>

<div class="controls">
    <button onclick="playSound(lullaby)">🎵 Lullaby</button>
    <button onclick="playSound(rain)">🌧 Rain</button>
    <button onclick="playSound(heartbeat)">💓 Heartbeat</button>
    <button onclick="stopSound()">⏹ Stop</button>
</div>

<div class="controls">
    <button onclick="setTimer(5)">5 Min</button>
    <button onclick="setTimer(10)">10 Min</button>
    <button onclick="setTimer(15)">15 Min</button>
</div>

<div class="timer" id="timerText"></div>

<!-- ONLINE READY SONGS -->
<audio id="lullaby" loop>
    <source src="https://cdn.pixabay.com/download/audio/2022/03/15/audio_6b1d7b57b0.mp3" type="audio/mpeg">
</audio>

<audio id="rain" loop>
    <source src="https://cdn.pixabay.com/download/audio/2022/03/09/audio_5c3f1a6a4c.mp3" type="audio/mpeg">
</audio>

<audio id="heartbeat" loop>
    <source src="https://cdn.pixabay.com/download/audio/2022/02/23/audio_4a6b1b9d25.mp3" type="audio/mpeg">
</audio>

<script>
let currentAudio = null;
let timerInterval = null;

function playSound(audio){
    stopSound();
    currentAudio = audio;
    currentAudio.volume = 0.4;
    currentAudio.play();
}

function stopSound(){
    if(currentAudio){
        currentAudio.pause();
        currentAudio.currentTime = 0;
    }
    clearInterval(timerInterval);
    document.getElementById("timerText").innerText = "";
}

function setTimer(minutes){
    let seconds = minutes * 60;
    document.getElementById("timerText").innerText =
        "⏳ Timer: " + minutes + " minutes";

    clearInterval(timerInterval);
    timerInterval = setInterval(()=>{
        seconds--;
        if(seconds <= 0){
            stopSound();
        }
    },1000);
}
</script>

</body>
</html>
