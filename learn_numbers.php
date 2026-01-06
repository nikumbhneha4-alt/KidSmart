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
<title>Learn Numbers 1–100</title>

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
  max-width:1200px;
  margin:auto;
  display:grid;
  grid-template-columns:repeat(auto-fill,minmax(120px,1fr));
  gap:32px;
}

/* NUMBER CARD */
.number-card{
  background:white;
  border-radius:22px;
  padding:30px 0;
  font-size:46px;
  color:#ff3c91;
  box-shadow:0 10px 22px rgba(0,0,0,.12);
  cursor:pointer;
  transition:.25s;
}

.number-card:hover{
  transform:scale(1.15);
  background:#ff3c91;
  color:white;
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

.big-number{
  font-size:90px;
  color:#ff3c91;
}

.word{
  font-size:36px;
  margin-top:8px;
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

<h1>Tap a Number 👆</h1>

<div class="grid" id="grid"></div>

<a href="dashboard.php" class="back">← Back to Dashboard</a>

<!-- POPUP -->
<div class="popup" id="popup">
  <div class="popup-box">
    <div class="big-number" id="bigNumber"></div>
    <div class="word" id="word"></div>
  </div>
</div>

<script>
const words=[
"Zero","One","Two","Three","Four","Five","Six","Seven","Eight","Nine","Ten",
"Eleven","Twelve","Thirteen","Fourteen","Fifteen","Sixteen","Seventeen","Eighteen","Nineteen","Twenty",
"Twenty One","Twenty Two","Twenty Three","Twenty Four","Twenty Five","Twenty Six","Twenty Seven","Twenty Eight","Twenty Nine","Thirty",
"Thirty One","Thirty Two","Thirty Three","Thirty Four","Thirty Five","Thirty Six","Thirty Seven","Thirty Eight","Thirty Nine","Forty",
"Forty One","Forty Two","Forty Three","Forty Four","Forty Five","Forty Six","Forty Seven","Forty Eight","Forty Nine","Fifty",
"Fifty One","Fifty Two","Fifty Three","Fifty Four","Fifty Five","Fifty Six","Fifty Seven","Fifty Eight","Fifty Nine","Sixty",
"Sixty One","Sixty Two","Sixty Three","Sixty Four","Sixty Five","Sixty Six","Sixty Seven","Sixty Eight","Sixty Nine","Seventy",
"Seventy One","Seventy Two","Seventy Three","Seventy Four","Seventy Five","Seventy Six","Seventy Seven","Seventy Eight","Seventy Nine","Eighty",
"Eighty One","Eighty Two","Eighty Three","Eighty Four","Eighty Five","Eighty Six","Eighty Seven","Eighty Eight","Eighty Nine","Ninety",
"Ninety One","Ninety Two","Ninety Three","Ninety Four","Ninety Five","Ninety Six","Ninety Seven","Ninety Eight","Ninety Nine","One Hundred"
];

const grid=document.getElementById("grid");

for(let i=1;i<=100;i++){
  const d=document.createElement("div");
  d.className="number-card";
  d.innerText=i;
  d.onclick=()=>openPopup(i);
  grid.appendChild(d);
}

function openPopup(num){
  bigNumber.innerText=num;
  word.innerText=words[num];
  popup.style.display="flex";

  const msg=new SpeechSynthesisUtterance(words[num]);
  msg.rate=0.85;
  speechSynthesis.speak(msg);

  setTimeout(()=>popup.style.display="none",2500);
}
</script>

</body>
</html>
