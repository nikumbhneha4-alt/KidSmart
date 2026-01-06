<?php
session_start();
if(!isset($_SESSION['logged_in'])){
    header("Location: parent_login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Draw Fun - KidSmart</title>

<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Baloo 2', cursive;}

body{
    min-height:100vh;
    background:linear-gradient(135deg,#ffd6f0,#d2e7ff,#ffecd2);
    text-align:center;
}

.header{
    display:flex;
    justify-content:space-between;
    padding:20px;
}
.logo{
    font-size:28px;
    font-weight:700;
    background:linear-gradient(90deg,#ff3c91,#ffb703,#00c2ff);
    -webkit-background-clip:text;
    color:transparent;
}
.back{
    background:#7d3cff;
    color:white;
    padding:10px 22px;
    border-radius:30px;
    text-decoration:none;
}

.draw-box{
    position:relative;
    width:800px;
    margin:auto;
}

#traceSVG{
    position:absolute;
    inset:0;
    width:100%;
    height:450px;
    opacity:0.25;
    pointer-events:none;
}

canvas{
    width:100%;
    height:450px;
    background:white;
    border:5px dashed #6a00ff;
    border-radius:20px;
}

.controls,.refs{
    display:flex;
    justify-content:center;
    gap:12px;
    margin:15px;
    flex-wrap:wrap;
}

.ref{
    padding:10px 18px;
    border-radius:30px;
    border:2px solid #6a00ff;
    cursor:pointer;
    font-weight:700;
}
.ref.active{
    background:#6a00ff;
    color:white;
}

.color{
    width:40px;height:40px;border-radius:50%;
    border:2px solid #fff;
    cursor:pointer;
}

button{
    padding:10px 20px;
    border-radius:30px;
    border:none;
    font-weight:700;
    cursor:pointer;
}
.undo{background:#ff6b81;color:white;}
.clear{background:#6a00ff;color:white;}

@media(max-width:900px){
    .draw-box{width:95%;}
}
</style>
</head>

<body>

<div class="header">
    <div class="logo">KidSmart</div>
    <a class="back" href="dashboard.php">Back</a>
</div>

<h1>Draw & Color 🎨</h1>

<div class="draw-box">
    <div id="traceSVG"></div>
    <canvas id="canvas" width="800" height="450"></canvas>
</div>

<div class="refs">
    <div class="ref active" onclick="setRef('A',this)">A</div>
    <div class="ref" onclick="setRef('B',this)">B</div>
    <div class="ref" onclick="setRef('1',this)">1</div>
    <div class="ref" onclick="setRef('2',this)">2</div>
</div>

<div class="controls">
    <div class="color" style="background:#6a00ff" onclick="setColor('#6a00ff')"></div>
    <div class="color" style="background:#ff3c91" onclick="setColor('#ff3c91')"></div>
    <div class="color" style="background:#ffb703" onclick="setColor('#ffb703')"></div>
    <div class="color" style="background:#00c2ff" onclick="setColor('#00c2ff')"></div>

    <button class="undo" onclick="undo()">Undo</button>
    <button class="clear" onclick="clearCanvas()">Clear</button>
</div>

<script>
const canvas=document.getElementById("canvas");
const ctx=canvas.getContext("2d");
let drawing=false,color="#6a00ff",history=[];

function setColor(c){color=c;}

canvas.onmousedown=start;
canvas.onmousemove=draw;
canvas.onmouseup=stop;
canvas.onmouseout=stop;

function start(e){
    drawing=true;
    ctx.beginPath();
    const r=canvas.getBoundingClientRect();
    ctx.moveTo(e.clientX-r.left,e.clientY-r.top);
}
function draw(e){
    if(!drawing) return;
    const r=canvas.getBoundingClientRect();
    ctx.lineTo(e.clientX-r.left,e.clientY-r.top);
    ctx.strokeStyle=color;
    ctx.lineWidth=8;
    ctx.lineCap="round";
    ctx.stroke();
}
function stop(){
    if(drawing) history.push(ctx.getImageData(0,0,canvas.width,canvas.height));
    drawing=false;
}
function undo(){
    history.pop();
    ctx.clearRect(0,0,canvas.width,canvas.height);
    if(history.length) ctx.putImageData(history[history.length-1],0,0);
}
function clearCanvas(){
    ctx.clearRect(0,0,canvas.width,canvas.height);
    history=[];
}

const svgs={
A:`<svg viewBox="0 0 200 300"><text x="100" y="250" font-size="260" text-anchor="middle" fill="none" stroke="#6a00ff" stroke-width="8">A</text></svg>`,
B:`<svg viewBox="0 0 200 300"><text x="100" y="250" font-size="260" text-anchor="middle" fill="none" stroke="#6a00ff" stroke-width="8">B</text></svg>`,
1:`<svg viewBox="0 0 200 300"><text x="100" y="250" font-size="260" text-anchor="middle" fill="none" stroke="#6a00ff" stroke-width="8">1</text></svg>`,
2:`<svg viewBox="0 0 200 300"><text x="100" y="250" font-size="260" text-anchor="middle" fill="none" stroke="#6a00ff" stroke-width="8">2</text></svg>`
};

function setRef(r,el){
    document.querySelectorAll(".ref").forEach(x=>x.classList.remove("active"));
    el.classList.add("active");
    document.getElementById("traceSVG").innerHTML=svgs[r];
    clearCanvas();
    speechSynthesis.speak(new SpeechSynthesisUtterance("Draw "+r));
}

setRef('A',document.querySelector('.ref'));
</script>

</body>
</html>
