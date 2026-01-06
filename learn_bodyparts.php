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
<title>Learn Body Parts - KidSmart</title>

<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Baloo 2', cursive;}

body{
  min-height:100vh;
  background: linear-gradient(180deg,#ffc1dd,#ffe0f0,#fff3c4);
  text-align:center;
  padding:20px;
}

h1{
  font-size:34px;
  color:#6a00ff;
  margin-bottom:10px;
}

p{
  font-size:16px;
  color:#555;
  margin-bottom:20px;
}

/* IMAGE */
.scene{
  position:relative;
  width:600px;
  margin:auto;
}

.scene img{
  width:100%;
  border-radius:25px;
  box-shadow:0 10px 30px rgba(0,0,0,.18);
}

/* TAP ZONES (FIXED & NON-OVERLAPPING) */
.tap{ position:absolute; }

/* HEAD */
.head{
  top:5%;
  left:38%;
  width:24%;
  height:16%;
}

/* EYES */
.eyes{
  top:20%;
  left:40%;
  width:20%;
  height:10%;
}

/* NOSE */
.nose{
  top:30%;
  left:45%;
  width:10%;
  height:8%;
}

/* MOUTH */
.mouth{
  top:38%;
  left:42%;
  width:16%;
  height:8%;
}

/* HANDS */
.leftHand{
  top:42%;
  left:8%;
  width:22%;
  height:20%;
}

.rightHand{
  top:42%;
  left:70%;
  width:22%;
  height:20%;
}

/* STOMACH */
.stomach{
  top:52%;
  left:40%;
  width:20%;
  height:16%;
}

/* LEGS */
.legs{
  top:68%;
  left:38%;
  width:24%;
  height:20%;
}

/* FEET */
.feet{
  top:88%;
  left:36%;
  width:28%;
  height:10%;
}

/* BACK */
.back{
  display:inline-block;
  margin-top:30px;
  padding:12px 30px;
  background:#7d3cff;
  color:white;
  border-radius:30px;
  text-decoration:none;
  font-weight:700;
}
.back:hover{background:#ff3c91;}
</style>
</head>

<body>

<h1>Tap on Body Parts 👆</h1>
<p>Touch the picture to hear the name</p>

<div class="scene">

  <img src="https://i.pinimg.com/736x/e0/4b/f7/e04bf7868dfbc098b5a72fbe1a98c7f9.jpg">

  <div class="tap head" onclick="speak('Head')"></div>
  <div class="tap eyes" onclick="speak('Eyes')"></div>
  <div class="tap nose" onclick="speak('Nose')"></div>
  <div class="tap mouth" onclick="speak('Mouth')"></div>
  <div class="tap leftHand" onclick="speak('Left Hand')"></div>
  <div class="tap rightHand" onclick="speak('Right Hand')"></div>
  <div class="tap stomach" onclick="speak('Stomach')"></div>
  <div class="tap legs" onclick="speak('Legs')"></div>
  <div class="tap feet" onclick="speak('Feet')"></div>

</div>

<a href="dashboard.php" class="back">← Back to Dashboard</a>

<script>
function speak(text){
  speechSynthesis.cancel(); // IMPORTANT FIX
  const msg = new SpeechSynthesisUtterance(text);
  msg.rate = 0.85;
  msg.pitch = 1.2;
  speechSynthesis.speak(msg);
}
</script>

</body>
</html>
