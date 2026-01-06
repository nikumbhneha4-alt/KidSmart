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
<title>Learn Colours - KidSmart</title>

<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;}

body{
  min-height:100vh;
  font-family:'Fredoka', sans-serif;
  text-align:center;
  padding:30px 20px;
  background: linear-gradient(-45deg,#ffd6e8,#ffe9f3,#e6f3ff,#fff1c1);
  background-size:400% 400%;
  animation:bg 12s ease infinite;
}

@keyframes bg{
  0%{background-position:0% 50%}
  50%{background-position:100% 50%}
  100%{background-position:0% 50%}
}

h1{
  font-size:34px;
  color:#6a00ff;
  margin-bottom:40px;
}

/* GRID */
.grid{
  max-width:1100px;
  margin:auto;
  display:grid;
  grid-template-columns:repeat(auto-fill,minmax(140px,1fr));
  gap:36px;
}

/* COLOR CARD */
.color-card{
  height:120px;
  border-radius:26px;
  box-shadow:0 10px 22px rgba(0,0,0,.15);
  cursor:pointer;
  transition:.25s;
}

.color-card:hover{
  transform:scale(1.12);
}

/* POPUP */
.popup{
  position:fixed;
  inset:0;
  background:rgba(0,0,0,.35);
  display:none;
  align-items:center;
  justify-content:center;
}

.popup-box{
  background:white;
  padding:45px 55px;
  border-radius:30px;
}

.color-preview{
  width:160px;
  height:160px;
  border-radius:30px;
  margin:auto;
}

.word{
  font-size:36px;
  margin-top:15px;
  color:#444;
}

/* BACK */
.back{
  display:inline-block;
  margin-top:45px;
  padding:14px 36px;
  background:#6a00ff;
  color:white;
  border-radius:30px;
  text-decoration:none;
  font-size:17px;
}
.back:hover{background:#ff3c91;}
</style>
</head>

<body>

<h1>Tap a Colour 🎨</h1>

<div class="grid" id="grid"></div>

<a href="dashboard.php" class="back">← Back to Dashboard</a>

<!-- POPUP -->
<div class="popup" id="popup">
  <div class="popup-box">
    <div class="color-preview" id="preview"></div>
    <div class="word" id="word"></div>
  </div>
</div>

<script>
const colours = [
  {name:"Red", value:"#ff3b3b"},
  {name:"Blue", value:"#3b6cff"},
  {name:"Yellow", value:"#ffd93b"},
  {name:"Green", value:"#3bbf5f"},
  {name:"Orange", value:"#ff9f3b"},
  {name:"Pink", value:"#ff69b4"},
  {name:"Purple", value:"#9b59b6"},
  {name:"Brown", value:"#8e5a2b"},
  {name:"Black", value:"#000000"},
  {name:"White", value:"#ffffff"},
  {name:"Grey", value:"#9e9e9e"},
  {name:"Sky Blue", value:"#7ecbff"}
];

const grid=document.getElementById("grid");

colours.forEach(c=>{
  const d=document.createElement("div");
  d.className="color-card";
  d.style.background=c.value;
  d.onclick=()=>openPopup(c);
  grid.appendChild(d);
});

function openPopup(c){
  preview.style.background=c.value;
  word.innerText=c.name;
  popup.style.display="flex";

  const msg=new SpeechSynthesisUtterance(c.name);
  msg.rate=0.85;
  speechSynthesis.speak(msg);

  setTimeout(()=>popup.style.display="none",2500);
}
</script>

</body>
</html>
