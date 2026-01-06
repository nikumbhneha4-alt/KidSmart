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

<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Baloo 2', cursive;}

body{
  min-height:100vh;
  text-align:center;
  padding:25px 20px;
  background: linear-gradient(180deg,#ffd6e8,#ffeaf4,#fff3c4);
}

/* BUBBLES */
body::before{
  content:"";
  position:fixed;
  inset:0;
  background:
    radial-gradient(circle at 10% 20%,rgba(255,255,255,.35) 0 60px,transparent 61px),
    radial-gradient(circle at 80% 30%,rgba(255,255,255,.3) 0 80px,transparent 81px),
    radial-gradient(circle at 40% 80%,rgba(255,255,255,.25) 0 90px,transparent 91px);
  pointer-events:none;
}

/* TITLE */
h1{
  font-size:38px;
  color:#6a00ff;
  margin:15px 0 40px;
}

/* GRID */
.grid{
  max-width:1200px;
  margin:auto;
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(160px,1fr));
  gap:40px;
}

/* COLOR CARD */
.color-card{
  height:140px;
  border-radius:30px;
  box-shadow:0 12px 26px rgba(0,0,0,.18);
  cursor:pointer;
  transition:.3s;
  display:flex;
  align-items:flex-end;
  justify-content:center;
}

.color-card span{
  background:rgba(255,255,255,.85);
  padding:6px 18px;
  border-radius:20px;
  font-size:18px;
  margin-bottom:12px;
}

.color-card:hover{
  transform:scale(1.15) rotate(-2deg);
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
  padding:45px 55px;
  border-radius:40px;
  animation:pop .4s ease;
}

.color-preview{
  width:180px;
  height:180px;
  border-radius:35px;
  margin:auto;
  box-shadow:0 10px 25px rgba(0,0,0,.2);
}

.word{
  font-size:36px;
  margin-top:18px;
  color:#444;
}

/* BACK */
.back{
  display:inline-block;
  margin:50px auto 10px;
  padding:15px 40px;
  background:#7d3cff;
  color:white;
  border-radius:35px;
  text-decoration:none;
  font-size:18px;
}
.back:hover{background:#ff3c91;}

@keyframes pop{
  from{transform:scale(.6);opacity:0;}
  to{transform:scale(1);opacity:1;}
}
</style>
</head>

<body>

<h1>🎨 Learn Colours</h1>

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
const colours=[
 {name:"Red",value:"#ff3b3b"},
 {name:"Blue",value:"#3b6cff"},
 {name:"Yellow",value:"#ffd93b"},
 {name:"Green",value:"#3bbf5f"},
 {name:"Orange",value:"#ff9f3b"},
 {name:"Pink",value:"#ff69b4"},
 {name:"Purple",value:"#9b59b6"},
 {name:"Brown",value:"#8e5a2b"},
 {name:"Black",value:"#000000"},
 {name:"White",value:"#ffffff"},
 {name:"Grey",value:"#9e9e9e"},
 {name:"Sky Blue",value:"#7ecbff"}
];

const grid=document.getElementById("grid");

colours.forEach(c=>{
  const d=document.createElement("div");
  d.className="color-card";
  d.style.background=c.value;
  d.innerHTML=`<span>${c.name}</span>`;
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

  setTimeout(()=>popup.style.display="none",2600);
}
</script>

</body>
</html>
