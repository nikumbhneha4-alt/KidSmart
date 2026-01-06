<?php
session_start();
if(!isset($_SESSION['logged_in'])){
    header("Location: parent_login.php");
    exit;
}
$childName = htmlspecialchars($_SESSION['parent']['child']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Baby Sleep - KidSmart</title>

<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;700&display=swap" rel="stylesheet">

<style>
body{
    font-family:'Baloo 2', cursive;
    margin:0;
    min-height:100vh;
    background: linear-gradient(180deg,#020824,#0b1c3d,#1f4068);
    display:flex;
    flex-direction:column;
    align-items:center;
    color:white;
    text-align:center;
}
.controls{
    display:flex;
    gap:12px;
    flex-wrap:wrap;
    justify-content:center;
    margin:18px 0;
}
button{
    padding:15px 26px;
    border:none;
    border-radius:30px;
    background:#ffd166;
    font-size:15px;
    cursor:pointer;
    font-weight:700;
}
button:hover{background:#ffb703;}
.moon{font-size:110px;margin:18px;}
.volume{width:200px;}
.timer{margin-top:10px;}
</style>
</head>

<body>

<h1>Good Night <?php echo $childName; ?> 🌙</h1>
<h2>Mother Touch Lullabies 😴</h2>

<div class="moon">🌙</div>

<div class="controls">
    <button onclick="playLullaby(l1)">🤱 Lullaby 1</button>
    <button onclick="playLullaby(l2)">🤱 Lullaby 2</button>
    <button onclick="playLullaby(l3)">🤱 Lullaby 3</button>
    <button onclick="stopAll()">⏹ Stop</button>
</div>

<div>
    <label>🔈 Volume</label><br>
    <input type="range" min="0" max="1" step="0.01"
           value="0.35" class="volume"
           oninput="setVolume(this.value)">
</div>

<div class="controls">
    <button onclick="setTimer(5)">5 Min</button>
    <button onclick="setTimer(10)">10 Min</button>
    <button onclick="setTimer(15)">15 Min</button>
</div>

<div class="timer" id="timerText"></div>

<!-- 🎧 REAL LULLABY FILES -->
<audio id="l1" loop preload="auto">
    <source src="sounds/lullaby1.mp3" type="audio/mpeg">
</audio>

<audio id="l2" loop preload="auto">
    <source src="sounds/lullaby2.mp3" type="audio/mpeg">
</audio>

<audio id="l3" loop preload="auto">
    <source src="sounds/lullaby3.mp3" type="audio/mpeg">
</audio>

<script>
const l1 = document.getElementById("l1");
const l2 = document.getElementById("l2");
const l3 = document.getElementById("l3");

let current = null;
let timerInterval = null;

function playLullaby(audio){
    stopAll(false);
    current = audio;
    audio.volume = document.querySelector(".volume").value;
    audio.play().catch(()=>{
        alert("Please tap once on screen to allow sound");
    });
}

function stopAll(resetTimer=true){
    [l1,l2,l3].forEach(a=>{
        a.pause();
        a.currentTime = 0;
    });
    if(resetTimer){
        clearInterval(timerInterval);
        document.getElementById("timerText").innerText="";
    }
}

function setVolume(v){
    if(current) current.volume = v;
}

function setTimer(min){
    let sec = min*60;
    document.getElementById("timerText").innerText =
        "⏳ Timer: "+min+" minutes";

    clearInterval(timerInterval);
    timerInterval = setInterval(()=>{
        sec--;
        if(sec<=0) fadeOut();
    },1000);
}

// smooth fade-out (baby disturb na ho)
function fadeOut(){
    if(!current) return;
    let v = current.volume;
    let f = setInterval(()=>{
        if(v<=0.01){
            clearInterval(f);
            stopAll();
        }else{
            v -= 0.01;
            current.volume = v;
        }
    },200);
}
</script>

</body>
</html>
