<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header("Location: parent_login.php");
    exit;
}
$childName = htmlspecialchars($_SESSION['parent']['child']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Poems - KidSmart</title>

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
    background: linear-gradient(180deg,#ffd6f0,#d2e7ff,#fff3c4);
    animation:bgMove 10s infinite alternate;
    text-align:center;
}

@keyframes bgMove{
    from{background-position:0% 50%;}
    to{background-position:100% 50%;}
}

.header{
    max-width:1000px;
    margin:20px auto;
    padding:15px 25px;
    background:white;
    border-radius:20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 6px 18px rgba(0,0,0,.1);
}

.logo{
    font-size:26px;
    font-weight:700;
    color:#6a00ff;
}

.back{
    padding:8px 18px;
    background:#ff3c91;
    color:white;
    border-radius:30px;
    text-decoration:none;
    font-weight:700;
}

h1{color:#ff3c91;margin-top:10px;}
h2{color:#6a00ff;margin-bottom:20px;}

.poem-grid{
    max-width:900px;
    margin:auto;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
    gap:20px;
    padding:20px;
}

.poem-card{
    background:white;
    border-radius:22px;
    padding:25px 15px;
    box-shadow:0 8px 20px rgba(0,0,0,.15);
    cursor:pointer;
    transition:.3s;
}

.poem-card:hover{
    transform:scale(1.1);
    background:#ffe066;
}

.poem-card span{
    font-size:50px;
}

.poem-card p{
    margin-top:10px;
    font-size:18px;
    font-weight:700;
    color:#6a00ff;
}

.poem-box{
    display:none;
    background:white;
    max-width:800px;
    margin:20px auto;
    padding:25px;
    border-radius:25px;
    box-shadow:0 10px 25px rgba(0,0,0,.2);
}

.poem-text{
    font-size:18px;
    line-height:1.8;
    color:#333;
    white-space:pre-line;
}

.controls{
    margin-top:15px;
    display:flex;
    justify-content:center;
    gap:15px;
}

button{
    padding:12px 25px;
    border:none;
    border-radius:30px;
    background:#6a00ff;
    color:white;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#ff3c91;
}
</style>
</head>

<body>

<div class="header">
    <div class="logo">KidSmart</div>
    <a href="dashboard.php" class="back">Back</a>
</div>

<h1>Hello <?= $childName ?> 👋</h1>
<h2>Tap a Poem 🎶</h2>

<div class="poem-grid">
    <div class="poem-card" onclick="showPoem('twinkle')">
        <span>⭐</span>
        <p>Twinkle Twinkle</p>
    </div>
    <div class="poem-card" onclick="showPoem('baa')">
        <span>🐑</span>
        <p>Baa Baa Black Sheep</p>
    </div>
    <div class="poem-card" onclick="showPoem('rain')">
        <span>🌧</span>
        <p>Rain Rain Go Away</p>
    </div>
    <div class="poem-card" onclick="showPoem('humpty')">
        <span>🥚</span>
        <p>Humpty Dumpty</p>
    </div>
    <div class="poem-card" onclick="showPoem('wheels')">
        <span>🚌</span>
        <p>Wheels on the Bus</p>
    </div>
</div>

<div class="poem-box" id="poemBox">
    <div class="poem-text" id="poemText"></div>

    <div class="controls">
        <button onclick="readPoem()">🔊 Read Again</button>
        <button onclick="closePoem()">❌ Close</button>
    </div>
</div>

<script>
const poems = {
    twinkle:`Twinkle, twinkle, little star,
How I wonder what you are!
Up above the world so high,
Like a diamond in the sky.`,

    baa:`Baa, baa, black sheep,
Have you any wool?
Yes sir, yes sir,
Three bags full.`,

    rain:`Rain, rain, go away,
Come again another day,
Little children want to play.`,

    humpty:`Humpty Dumpty sat on a wall,
Humpty Dumpty had a great fall.
All the king’s horses and all the king’s men,
Couldn't put Humpty together again.`,

    wheels:`The wheels on the bus go round and round,
Round and round, round and round,
The wheels on the bus go round and round,
All through the town.`
};

let currentPoem = "";

function showPoem(name){
    currentPoem = poems[name];
    document.getElementById("poemText").innerText = currentPoem;
    document.getElementById("poemBox").style.display = "block";
    readPoem();
}

function readPoem(){
    speechSynthesis.cancel();

    const utterance = new SpeechSynthesisUtterance(currentPoem);
    utterance.rate = 0.85;
    utterance.pitch = 1.3;

    const voices = speechSynthesis.getVoices();
    const kidVoice = voices.find(v =>
        v.lang.startsWith("en") && v.name.toLowerCase().includes("female")
    );

    if (kidVoice) utterance.voice = kidVoice;

    speechSynthesis.speak(utterance);
}

function closePoem(){
    speechSynthesis.cancel();
    document.getElementById("poemBox").style.display = "none";
}
</script>

</body>
</html>
