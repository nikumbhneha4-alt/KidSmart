<?php
session_start();
if(!isset($_SESSION['logged_in'])){
    header("Location: parent_login.php");
    exit;
}
$parentName = $_SESSION['parent']['name'];
$childName  = $_SESSION['parent']['child'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tap & Set Game - KidSmart</title>

<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;700&display=swap" rel="stylesheet">

<style>
body{
    font-family:'Baloo 2', cursive;
    margin:0;
    min-height:100vh;
    background: linear-gradient(135deg,#ffd6f0,#d2e7ff,#ffecd2);
    display:flex;
    flex-direction:column;
    align-items:center;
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
    font-size:28px;
    font-weight:700;
    background: linear-gradient(90deg,#ff2f92,#ffb703,#00c2ff);
    -webkit-background-clip:text;
    color:transparent;
}
.back{
    padding:8px 20px;
    background:#7d3cff;
    color:white;
    border-radius:30px;
    text-decoration:none;
    font-weight:700;
}
.back:hover{background:#ff3c91;}

h1{color:#6a00ff;margin:5px;}
h2{color:#ff3c91;margin-bottom:10px;}

.game-grid{
    display:grid;
    grid-template-columns:repeat(4,120px);
    gap:15px;
    margin-bottom:30px;
}

.card{
    width:120px;
    height:120px;
    background:#fff;
    border-radius:20px;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:50px;
    cursor:pointer;
    box-shadow:0 6px 15px rgba(0,0,0,0.15);
    transition: transform 0.3s, background 0.3s;
    user-select:none;
}

.card.flipped{
    background:#ffe066;
    transform:scale(1.1);
}

.card.matched{
    background:#00c2ff;
    transform:scale(1.1);
    animation: glow 0.8s infinite alternate;
}

@keyframes glow{
    from{box-shadow:0 0 10px #00c2ff;}
    to{box-shadow:0 0 25px #00c2ff;}
}

.win-screen{
    display:none;
    text-align:center;
    font-size:40px;
    color:#ff3c91;
    margin-bottom:20px;
}

button{
    padding:12px 30px;
    border:none;
    border-radius:30px;
    background:#ff3c91;
    color:white;
    font-size:18px;
    cursor:pointer;
}
button:hover{background:#7d3cff;}
</style>
</head>

<body>

<div class="header">
    <div class="logo">KidSmart</div>
    <a href="dashboard.php" class="back">Back</a>
</div>

<h1>Hello <?php echo htmlspecialchars($childName); ?> 👋</h1>
<h2>Tap & Set Game 🎮</h2>

<div class="win-screen" id="winScreen">
    🎉 Great Job! 🎉<br>
    <button onclick="location.reload()">Play Again</button>
</div>

<div class="game-grid" id="gameGrid"></div>

<script>
/* -------- SPEECH -------- */
function speak(msg){
    if('speechSynthesis' in window){
        speechSynthesis.cancel();
        const u = new SpeechSynthesisUtterance(msg);
        u.rate = 1.1;
        u.pitch = 1.2;
        const voices = speechSynthesis.getVoices();
        u.voice = voices.find(v=>v.lang.startsWith('en')) || voices[0];
        speechSynthesis.speak(u);
    }
}

/* -------- GAME DATA -------- */
const emojiNames = {
    '🍎':'Apple',
    '🍌':'Banana',
    '🐶':'Dog',
    '🐱':'Cat',
    '⭐':'Star',
    '🌙':'Moon',
    '🎵':'Music',
    '⚽':'Ball'
};

const items = Object.keys(emojiNames);
let cards = [...items, ...items].sort(()=>Math.random()-0.5);

const grid = document.getElementById('gameGrid');
const winScreen = document.getElementById('winScreen');

let first = null;
let second = null;
let lock = false;
let matched = 0;

/* -------- CREATE CARDS -------- */
cards.forEach(val=>{
    const c = document.createElement('div');
    c.className = 'card';
    c.dataset.value = val;
    c.onclick = ()=>flip(c);
    grid.appendChild(c);
});

/* -------- FLIP -------- */
function flip(card){
    if(lock || card.classList.contains('flipped') || card.classList.contains('matched')) return;

    card.textContent = card.dataset.value;
    card.classList.add('flipped');
    speak(emojiNames[card.dataset.value]);

    if(!first){
        first = card;
    }else{
        second = card;
        lock = true;
        setTimeout(check,400);
    }
}

/* -------- CHECK MATCH -------- */
function check(){
    if(first.dataset.value === second.dataset.value){
        first.classList.add('matched');
        second.classList.add('matched');
        speak("Yeah");
        matched += 2;

        if(matched === cards.length){
            setTimeout(()=>{
                winScreen.style.display = "block";
                speak("Congratulations");
            },500);
        }
    }else{
        first.textContent = '';
        second.textContent = '';
        first.classList.remove('flipped');
        second.classList.remove('flipped');
        speak("Oops");
    }
    first = null;
    second = null;
    lock = false;
}
</script>

</body>
</html>
