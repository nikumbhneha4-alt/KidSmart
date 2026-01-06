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
<title>Puzzle Fun - KidSmart</title>
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;700&display=swap" rel="stylesheet">
<style>
body{
    font-family:'Baloo 2', cursive;
    margin:0; min-height:100vh;
    background: linear-gradient(135deg,#ffd6f0,#d2e7ff,#ffecd2);
    display:flex; flex-direction:column; align-items:center;
    overflow-x:hidden;
}
.header{
    width:100%; max-width:1000px;
    display:flex; justify-content:space-between; align-items:center;
    margin:15px 0;
}
.logo{
    font-size:28px;font-weight:700;
    background: linear-gradient(90deg,#ff2f92,#ffb703,#00c2ff);
    -webkit-background-clip:text;color:transparent;
}
.back{
    padding:8px 20px;background:#7d3cff;color:white;border-radius:30px;
    text-decoration:none;font-weight:700;transition:.3s;
}
.back:hover{background:#ff3c91;}
h1{text-align:center;color:#6a00ff;margin-bottom:15px;}
.puzzle-buttons{
    display:flex; flex-wrap:wrap; justify-content:center; gap:10px; margin-bottom:15px;
}
.puzzle-buttons button{
    padding:8px 15px; border:none; border-radius:20px;
    background:#6a00ff;color:white;font-weight:700;cursor:pointer;
    transition:.3s;
}
.puzzle-buttons button:hover{transform:scale(1.1);}
#puzzle-wrapper{
    display:flex; justify-content:center; align-items:flex-start; gap:20px; flex-wrap:wrap; margin-bottom:30px;
}
#puzzle-container{
    display:grid;
    grid-template-columns:repeat(3,100px);
    grid-template-rows:repeat(3,100px);
    gap:2px;
}
.piece{
    width:100px;height:100px;border-radius:12px;
    cursor:grab;background-size:300px 300px;background-repeat:no-repeat;
}
#reference-container{
    display:flex; flex-direction:column; align-items:center;
}
#reference-container img{
    width:150px;height:150px;
    border:4px solid #6a00ff;border-radius:20px;margin-bottom:10px;
}
#message{
    font-size:24px;font-weight:700;color:#ff3c91;
    text-align:center;margin-bottom:30px;text-shadow:2px 2px 4px #fff;
}
.confetti-piece{
    position:absolute;width:8px;height:8px;top:0;border-radius:50%;
    opacity:0.9;transform:translateY(0) rotate(0deg);
    animation-name:confettiFall; animation-timing-function:linear;
}
@keyframes confettiFall{
    0% { transform: translateY(0) rotate(0deg); opacity:1; }
    25% { transform: translateY(25vh) rotate(90deg); }
    50% { transform: translateY(50vh) rotate(180deg); }
    75% { transform: translateY(75vh) rotate(270deg); }
    100% { transform: translateY(100vh) rotate(360deg); opacity:0; }
}
</style>
</head>
<body>

<div class="header">
    <div class="logo">KidSmart</div>
    <a href="dashboard.php" class="back">Back</a>
</div>

<h1>Puzzle Fun 🧩</h1>

<div class="puzzle-buttons">
    <button data-image="https://media.istockphoto.com/id/1208971224/vector/cute-happy-apple-character-vector.jpg?s=612x612&w=0&k=20&c=YflS5wqrA0ilM75GkrJxyyJsPCcF1wxBwET5j7wRK34=" data-ref="https://media.istockphoto.com/id/1208971224/vector/cute-happy-apple-character-vector.jpg?s=612x612&w=0&k=20&c=YflS5wqrA0ilM75GkrJxyyJsPCcF1wxBwET5j7wRK34=">Apple</button>
    <button data-image="https://www.shutterstock.com/image-vector/banana-vector-designs-cool-yellow-600nw-2586872651.jpg" data-ref="https://www.shutterstock.com/image-vector/banana-vector-designs-cool-yellow-600nw-2586872651.jpg">Banana</button>
    <button data-image="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR-N4iEENeuNcNWKtEOk87rs_9HiZ_o_agO0A&s" data-ref="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR-N4iEENeuNcNWKtEOk87rs_9HiZ_o_agO0A&s">Star</button>
    <button data-image="https://media.istockphoto.com/id/1303481342/vector/red-car-mascot-cartoon-isolated-on-white-bachground.jpg?s=612x612&w=0&k=20&c=918xI8VDhx1YQofBibvCpHua-rOY0fBuRS76dOuSrmQ=" data-ref="https://media.istockphoto.com/id/1303481342/vector/red-car-mascot-cartoon-isolated-on-white-bachground.jpg?s=612x612&w=0&k=20&c=918xI8VDhx1YQofBibvCpHua-rOY0fBuRS76dOuSrmQ=">Car</button>
    <button data-image="https://img.freepik.com/premium-vector/vector-cute-cat-cartoon-with-white-background_1026278-4645.jpg" data-ref="https://img.freepik.com/premium-vector/vector-cute-cat-cartoon-with-white-background_1026278-4645.jpg">Cat</button>
    <button data-image="https://img.freepik.com/free-vector/cute-smiling-moon-with-big-blue-eyes_1308-180727.jpg?semt=ais_hybrid&w=740&q=80" data-ref="https://img.freepik.com/free-vector/cute-smiling-moon-with-big-blue-eyes_1308-180727.jpg?semt=ais_hybrid&w=740&q=80">Moon</button>
</div>

<div id="puzzle-wrapper">
    <div id="puzzle-container"></div>
    <div id="reference-container">
        <h3>Reference</h3>
        <img id="reference-image" src="">
    </div>
</div>

<div id="message"></div>

<script>
const puzzleContainer = document.getElementById('puzzle-container');
const referenceImage = document.getElementById('reference-image');
const message = document.getElementById('message');
const puzzleButtons = document.querySelectorAll('.puzzle-buttons button');

const gridSize = 3;
let pieces = [];
let currentImage = '';

function createPuzzle(imageUrl){
    puzzleContainer.innerHTML = '';
    pieces = [];
    currentImage = imageUrl;

    for(let row=0; row<gridSize; row++){
        for(let col=0; col<gridSize; col++){
            const div = document.createElement('div');
            div.classList.add('piece');
            div.dataset.correct = row*gridSize + col;
            div.dataset.current = row*gridSize + col;
            div.draggable = true;
            div.style.backgroundImage = `url(${imageUrl})`;
            div.style.backgroundPosition = `-${col*100}px -${row*100}px`;

            div.addEventListener('dragstart', dragStart);
            div.addEventListener('dragover', dragOver);
            div.addEventListener('drop', drop);

            puzzleContainer.appendChild(div);
            pieces.push(div);
        }
    }
    shufflePieces();
}

function shufflePieces(){
    const order = pieces.map(p => p.dataset.correct).sort(() => Math.random() - 0.5);
    pieces.forEach((p, i)=>{
        p.dataset.current = order[i];
        const idx = parseInt(p.dataset.current);
        const row = Math.floor(idx/gridSize);
        const col = idx%gridSize;
        p.style.backgroundPosition = `-${col*100}px -${row*100}px`;
    });
}

let dragSrc = null;
function dragStart(e){ dragSrc = e.target; }
function dragOver(e){ e.preventDefault(); }
function drop(e){
    e.preventDefault();
    if(dragSrc === e.target) return;
    [dragSrc.dataset.current, e.target.dataset.current] = [e.target.dataset.current, dragSrc.dataset.current];
    const temp = dragSrc.style.backgroundPosition;
    dragSrc.style.backgroundPosition = e.target.style.backgroundPosition;
    e.target.style.backgroundPosition = temp;
    checkWin();
}

function checkWin(){
    let won = true;
    pieces.forEach(p => { if(p.dataset.current != p.dataset.correct) won=false; });
    if(won){ showCongrats(); } else message.textContent='';
}

function showCongrats(){
    message.textContent = '🎇 WOW! You Completed the Puzzle! 🎉';
    for(let i=0;i<150;i++){
        const confetti = document.createElement('div');
        confetti.classList.add('confetti-piece');
        confetti.style.left = Math.random()*window.innerWidth+'px';
        confetti.style.backgroundColor = `hsl(${Math.random()*360}, 80%, 60%)`;
        confetti.style.width = 6 + Math.random()*6 + 'px';
        confetti.style.height = 6 + Math.random()*6 + 'px';
        confetti.style.animationDuration = 1.5 + Math.random()*2 + 's';
        document.body.appendChild(confetti);
        setTimeout(()=> confetti.remove(), 4000);
    }
}

puzzleButtons.forEach(btn => {
    btn.addEventListener('click', () => {
        referenceImage.src = btn.dataset.ref;
        createPuzzle(btn.dataset.image);
        message.textContent='';
    });
});

// Initialize first puzzle
referenceImage.src = puzzleButtons[0].dataset.ref;
createPuzzle(puzzleButtons[0].dataset.image);
</script>

</body>
</html>
