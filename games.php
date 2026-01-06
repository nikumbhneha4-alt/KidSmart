<?php
session_start();
if(!isset($_SESSION['parent'])){
    header("Location: parent_login.php");
    exit;
}
$parent = $_SESSION['parent'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>KidSmart Games</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
body{margin:0;padding:0;font-family:'Poppins',sans-serif;background:linear-gradient(to bottom,#fdf6ff,#f8f3ff);text-align:center;}
.header{width:100%;padding:20px 40px;display:flex;justify-content:space-between;align-items:center;background:white;box-shadow:0 3px 12px rgba(0,0,0,0.08);}
.logo{font-size:36px;font-weight:700;background:linear-gradient(90deg,#ff4d8a,#ffc34d,#4dd4ff,#7b4dff);-webkit-background-clip:text;color:transparent;}
.logout-btn{padding:10px 25px;background:#7D3CFF;color:white;border:none;border-radius:50px;font-size:16px;cursor:pointer;}
.logout-btn:hover{background:#5d25d5;}
.container{width:90%;margin:40px auto;}
.game-selector{margin:20px 0;display:flex;justify-content:center;gap:20px;}
.game-btn{padding:12px 25px;border:none;border-radius:50px;font-size:16px;font-weight:600;background:#7D3CFF;color:white;cursor:pointer;transition:.3s;}
.game-btn:hover{background:#5d25d5;}
.game-area{margin-top:30px;min-height:400px;}
.hidden{display:none;}
.balloon, .alphabet, .shape{width:80px;height:100px;border-radius:50%;background:#FF4D4D;color:white;font-size:28px;font-weight:700;display:flex;justify-content:center;align-items:center;cursor:pointer;margin:5px;transition:.3s;}
.balloon:hover,.alphabet:hover,.shape:hover{transform:scale(1.2);}
.color-palette{display:flex;justify-content:center;gap:10px;margin-top:20px;}
.color-block{width:50px;height:50px;border-radius:20px;cursor:pointer;border:2px solid #333;}
.red{background:#FF4D4D;}
.green{background:#4DFF4D;}
.blue{background:#4D4DFF;}
.yellow{background:#FFFF66;color:#333;}
.orange{background:#FF9933;}
.purple{background:#800080;}
.shape.selected{box-shadow:0 0 15px gold;transform:scale(1.2);}
</style>
</head>
<body>

<div class="header">
    <div class="logo">KidSmart</div>
    <form method="post" action="logout.php">
        <button type="submit" class="logout-btn">Logout</button>
    </form>
</div>

<div class="container">
    <div class="game-selector">
        <button class="game-btn" onclick="showGame('numbers')">Numbers Game</button>
        <button class="game-btn" onclick="showGame('shapes')">Shapes & Colors</button>
        <button class="game-btn" onclick="showGame('alphabet')">Alphabet Game</button>
    </div>

    <div class="game-area">
        <!-- Numbers Game -->
        <div id="numbers" class="numbers-game">
            <?php for($i=1;$i<=20;$i++): ?>
            <div class="balloon" onclick="popBalloon(this)" style="background:hsl(<?php echo rand(0,360); ?>,70%,60%)"><?php echo $i; ?></div>
            <?php endfor; ?>
        </div>

        <!-- Shapes Game -->
        <div id="shapes" class="shapes-game hidden">
            <div class="shape" onclick="selectShape(this)">⭕</div>
            <div class="shape" onclick="selectShape(this)">⬛</div>
            <div class="shape" onclick="selectShape(this)">▲</div>
            <div class="shape" onclick="selectShape(this)">★</div>
            <div class="shape" onclick="selectShape(this)">❤️</div>
            <div class="color-palette">
                <div class="color-block red" onclick="applyColor(this,'Red')"></div>
                <div class="color-block green" onclick="applyColor(this,'Green')"></div>
                <div class="color-block blue" onclick="applyColor(this,'Blue')"></div>
                <div class="color-block yellow" onclick="applyColor(this,'Yellow')"></div>
                <div class="color-block orange" onclick="applyColor(this,'Orange')"></div>
                <div class="color-block purple" onclick="applyColor(this,'Purple')"></div>
            </div>
        </div>

        <!-- Alphabet Game -->
        <div id="alphabet" class="alphabet-game hidden">
            <?php foreach(range('A','Z') as $l): ?>
            <div class="alphabet" onclick="popAlphabet(this)"><?php echo $l; ?></div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
let selectedShape = null;

function showGame(id){
    document.getElementById('numbers').classList.add('hidden');
    document.getElementById('shapes').classList.add('hidden');
    document.getElementById('alphabet').classList.add('hidden');
    document.getElementById(id).classList.remove('hidden');
}

// Numbers
function popBalloon(b){
    let msg=new SpeechSynthesisUtterance(b.textContent);
    msg.rate=0.9; msg.pitch=1.2; window.speechSynthesis.speak(msg);
    let conf=document.createElement('div'); conf.textContent='✨';
    conf.style.position='absolute'; conf.style.left=b.offsetLeft+'px'; conf.style.top=b.offsetTop+'px';
    conf.style.fontSize='32px'; conf.style.animation='fall 1s forwards'; document.body.appendChild(conf);
    setTimeout(()=>{conf.remove()},1000);
    b.style.transform='scale(0)'; setTimeout(()=>{b.remove()},300);
}

// Shapes
function selectShape(sh){
    if(selectedShape) selectedShape.classList.remove('selected');
    selectedShape=sh;
    sh.classList.add('selected');
    let msg=new SpeechSynthesisUtterance(sh.textContent);
    msg.rate=0.9; msg.pitch=1.2; window.speechSynthesis.speak(msg);
}
function applyColor(col,name){
    if(!selectedShape){ alert("Select a shape first!"); return; }
    selectedShape.style.background=window.getComputedStyle(col).backgroundColor;
    let msg=new SpeechSynthesisUtterance(name); msg.rate=0.9; msg.pitch=1.2; window.speechSynthesis.speak(msg);
    let conf=document.createElement('div'); conf.textContent='✨';
    conf.style.position='absolute'; conf.style.left=selectedShape.offsetLeft+'px'; conf.style.top=selectedShape.offsetTop+'px';
    conf.style.fontSize='32px'; conf.style.animation='fall 1s forwards'; document.body.appendChild(conf);
    setTimeout(()=>{conf.remove()},1000);
    selectedShape.classList.remove('selected'); selectedShape=null;
}

// Alphabet
function popAlphabet(a){
    let msg=new SpeechSynthesisUtterance(a.textContent);
    msg.rate=0.9; msg.pitch=1.2; window.speechSynthesis.speak(msg);
    let conf=document.createElement('div'); conf.textContent='✨';
    conf.style.position='absolute'; conf.style.left=a.offsetLeft+'px'; conf.style.top=a.offsetTop+'px';
    conf.style.fontSize='32px'; conf.style.animation='fall 1s forwards'; document.body.appendChild(conf);
    setTimeout(()=>{conf.remove()},1000);
    a.style.transform='scale(0)'; setTimeout(()=>{a.remove()},300);
}

// Default game
showGame('numbers');
</script>

<style>
@keyframes fall{0%{transform:translateY(0) rotate(0deg);}100%{transform:translateY(150px) rotate(360deg);opacity:0;}}
</style>

</body>
</html>
