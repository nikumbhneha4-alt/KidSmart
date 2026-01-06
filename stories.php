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
<title>Stories - KidSmart</title>

<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;700&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Baloo 2', cursive;}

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

.logo{font-size:26px;font-weight:700;color:#6a00ff;}
.back{
    padding:8px 18px;
    background:#ff3c91;
    color:white;
    border-radius:30px;
    text-decoration:none;
    font-weight:700;
}

h1{color:#ff3c91;margin-top:15px;}
h2{color:#6a00ff;margin-bottom:20px;}

.story-grid{
    max-width:900px;
    margin:auto;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:22px;
    padding:20px;
}

.story-card{
    background:white;
    border-radius:25px;
    padding:28px 15px;
    box-shadow:0 10px 22px rgba(0,0,0,.15);
    cursor:pointer;
    transition:.3s;
}
.story-card:hover{
    transform:scale(1.1);
    background:#ffe066;
}

.story-card span{
    font-size:55px;
}
.story-card p{
    margin-top:10px;
    font-size:18px;
    font-weight:700;
    color:#6a00ff;
}

.story-box{
    display:none;
    background:white;
    max-width:850px;
    margin:20px auto;
    padding:30px;
    border-radius:30px;
    box-shadow:0 12px 30px rgba(0,0,0,.2);
}

.story-text{
    font-size:18px;
    line-height:1.8;
    color:#333;
}

button{
    margin-top:18px;
    padding:14px 28px;
    border:none;
    border-radius:30px;
    background:#6a00ff;
    color:white;
    font-size:16px;
    cursor:pointer;
    font-weight:700;
}
button:hover{background:#ff3c91;}
</style>
</head>

<body>

<div class="header">
    <div class="logo">KidSmart</div>
    <a href="dashboard.php" class="back">Back</a>
</div>

<h1>Hello <?= $childName ?> 👋</h1>
<h2>Tap a Story 📚</h2>

<div class="story-grid">
    <div class="story-card" onclick="showStory('lion')">
        <span>🦁</span>
        <p>The Lion & Mouse</p>
    </div>

    <div class="story-card" onclick="showStory('crow')">
        <span>🦅</span>
        <p>The Thirsty Crow</p>
    </div>

    <div class="story-card" onclick="showStory('hare')">
        <span>🐢</span>
        <p>Rabbit & Tortoise</p>
    </div>

    <div class="story-card" onclick="showStory('boy')">
        <span>🐑</span>
        <p>The Honest Boy</p>
    </div>
</div>

<div class="story-box" id="storyBox">
    <div class="story-text" id="storyText"></div>
    <button onclick="readStory()">🔊 Read Story</button>
</div>

<script>
const stories = {
lion:`Once a lion was sleeping in the forest.
A little mouse started playing on him.
The lion woke up and caught the mouse.
The mouse begged for forgiveness.
The lion let him go.
One day the lion was caught in a net.
The mouse came and cut the net.
Moral: Kindness is never wasted.`,

crow:`A crow was very thirsty.
He found a pot with little water.
He dropped stones into the pot.
The water came up.
The crow drank water and flew away happily.
Moral: Think smart and never give up.`,

hare:`A rabbit laughed at a slow tortoise.
They decided to race.
The rabbit slept on the way.
The tortoise kept walking and won the race.
Moral: Slow and steady wins the race.`,

boy:`A poor boy found a purse.
He returned it to the owner.
The owner rewarded him.
Moral: Honesty is the best policy.`
};

let currentStory = "";

function showStory(name){
    currentStory = stories[name];
    document.getElementById("storyText").innerText = currentStory;
    document.getElementById("storyBox").style.display="block";
    speak(name.replace(/_/g," "));
}

function speak(text){
    speechSynthesis.cancel();
    const u = new SpeechSynthesisUtterance(text);
    u.rate = 0.85;
    u.pitch = 1.2;
    speechSynthesis.speak(u);
}

function readStory(){
    speak(currentStory);
}
</script>

</body>
</html>
