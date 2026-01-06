<?php
session_start();
if(!isset($_SESSION['logged_in'])){
    header("Location: parent_login.php");
    exit;
}
$parentName = htmlspecialchars($_SESSION['parent']['name']);
$childName  = htmlspecialchars($_SESSION['parent']['child']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Puzzle Fun - KidSmart</title>
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;700&display=swap" rel="stylesheet">
<style>
body{
    font-family:'Baloo 2', cursive;
    margin:0; padding:0;
    min-height:100vh;
    background: linear-gradient(135deg,#ffd6f0,#d2e7ff,#ffecd2);
    display:flex;
    flex-direction:column;
    align-items:center;
    padding-bottom:50px;
    background-size: 400% 400%;
    animation: gradientShift 15s ease infinite;
}
@keyframes gradientShift{
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}

.header{
    width:100%;
    max-width:1000px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin:20px 0;
    padding:0 20px;
}
.logo{
    font-size:28px;font-weight:700;
    background: linear-gradient(90deg,#ff2f92,#ffb703,#00c2ff);
    -webkit-background-clip:text;color:transparent;
}
.back{
    padding:10px 22px;background:#7d3cff;color:white;border-radius:30px;text-decoration:none;font-weight:700;transition:.3s;
}
.back:hover{background:#ff3c91;}

h1{
    text-align:center;color:#6a00ff;margin-bottom:20px;font-size:28px;
}

#puzzle-container{
    width:500px; height:500px;
    display:grid;
    grid-template-columns:repeat(3,1fr);
    grid-template-rows:repeat(3,1fr);
    gap:5px;
    margin-top:20px;
}

.piece{
    background-size:cover;
    border-radius:10px;
    cursor:grab;
    transition: transform .2s;
}

.piece:active{
    transform: scale(1.1);
}

#message{
    margin-top:20px;
    font-size:22px;
    color:#6a00ff;
    font-weight:700;
}
</style>
</head>
<body>

<div class="header">
    <div class="logo">KidSmart</div>
    <a href="dashboard.php" class="back">Back</a>
</div>

<h1>Puzzle Fun 🧩</h1>

<div id="puzzle-container"></div>
<div id="message"></div>

<script>
const container = document.getElementById('puzzle-container');
const message = document.getElementById('message');

// 3x3 puzzle pieces
const images = [
    'https://upload.wikimedia.org/wikipedia/commons/thumb/5/50/Apple_fruit_picture.jpg/250px-Apple_fruit_picture.jpg',
];

let pieces = [];

// Initialize puzzle
function initPuzzle(){
    const img = new Image();
    img.src = images[0];
    img.onload = ()=>{
        // Split image into 3x3 pieces
        const rows=3, cols=3;
        const pieceWidth = img.width/cols;
        const pieceHeight = img.height/rows;

        for(let r=0;r<rows;r++){
            for(let c=0;c<cols;c++){
                const piece=document.createElement('div');
                piece.classList.add('piece');
                piece.style.width=`100%`;
                piece.style.height=`100%`;
                piece.style.backgroundImage=`url(${img.src})`;
                piece.style.backgroundPosition=`-${c*pieceWidth}px -${r*pieceHeight}px`;
                piece.dataset.correctIndex = r*cols+c;
                piece.draggable = true;

                piece.addEventListener('dragstart', dragStart);
                piece.addEventListener('dragover', dragOver);
                piece.addEventListener('drop', drop);
                container.appendChild(piece);
                pieces.push(piece);
            }
        }
        shufflePieces();
    }
}

function shufflePieces(){
    for(let i=pieces.length-1;i>0;i--){
        const j=Math.floor(Math.random()*(i+1));
        container.insertBefore(pieces[j], pieces[i]);
    }
}

// Drag & Drop
let dragSrc = null;

function dragStart(e){
    dragSrc = e.target;
}

function dragOver(e){
    e.preventDefault();
}

function drop(e){
    e.preventDefault();
    if(dragSrc === e.target) return;
    let nodes = Array.from(container.children);
    let srcIndex = nodes.indexOf(dragSrc);
    let tgtIndex = nodes.indexOf(e.target);
    if(srcIndex < tgtIndex){
        container.insertBefore(dragSrc, e.target.nextSibling);
    } else {
        container.insertBefore(dragSrc, e.target);
    }
    checkWin();
}

// Check if puzzle completed
function checkWin(){
    const nodes = Array.from(container.children);
    let won = true;
    nodes.forEach((n,i)=>{
        if(parseInt(n.dataset.correctIndex)!==i) won=false;
    });
    if(won){
        message.textContent="🎉 Congratulations! Puzzle Completed!";
    } else {
        message.textContent="";
    }
}

initPuzzle();
</script>

</body>
</html>
