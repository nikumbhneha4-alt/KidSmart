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
<title>Maths Learning - KidSmart</title>

<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;700&display=swap" rel="stylesheet">

<style>
*{box-sizing:border-box;margin:0;padding:0;font-family:'Baloo 2', cursive;}

body{
    min-height:100vh;
    background: linear-gradient(135deg,#ffd6f0,#d2e7ff,#ffecd2);
    background-size:400% 400%;
    animation:bg 10s ease infinite;
    display:flex;
    flex-direction:column;
    align-items:center;
    padding:20px;
}
@keyframes bg{
    0%{background-position:0% 50%}
    50%{background-position:100% 50%}
    100%{background-position:0% 50%}
}

h1{color:#6a00ff;}
h2{color:#ff3c91;margin-bottom:15px;}

.menu{
    display:flex;
    gap:15px;
    flex-wrap:wrap;
    justify-content:center;
    margin:20px 0;
}
.menu button{
    padding:12px 25px;
    border:none;
    border-radius:30px;
    background:#6a00ff;
    color:white;
    font-size:18px;
    font-weight:700;
    cursor:pointer;
}
.menu button:hover{background:#ff3c91;}

.card{
    background:#fff;
    border-radius:30px;
    padding:25px;
    width:100%;
    max-width:550px;
    box-shadow:0 12px 25px rgba(0,0,0,.2);
    text-align:center;
}

.visual{font-size:40px;margin:15px 0;}
.question{font-size:32px;color:#6a00ff;font-weight:700;}

.options{
    display:flex;
    gap:15px;
    justify-content:center;
    flex-wrap:wrap;
    margin-top:15px;
}
.options button{
    padding:12px 20px;
    border:none;
    border-radius:20px;
    background:#00c2ff;
    color:white;
    font-size:18px;
    font-weight:700;
    cursor:pointer;
}
.options button:hover{background:#ffb703;}

.feedback{
    font-size:22px;
    font-weight:700;
    margin-top:15px;
    color:#ff3c91;
}

select{
    padding:10px 20px;
    border-radius:20px;
    font-size:18px;
}

.table-box{
    margin-top:15px;
    font-size:22px;
    color:#6a00ff;
    line-height:1.7;
}

.back{
    margin-top:25px;
    padding:10px 30px;
    background:#6a00ff;
    color:white;
    text-decoration:none;
    border-radius:30px;
    font-weight:700;
}
.back:hover{background:#ff3c91;}
</style>
</head>

<body>

<h1>Hello <?php echo $childName; ?> 👋</h1>
<h2>Maths Learning 🧮</h2>

<div class="menu">
    <button onclick="showAddition()">Addition</button>
    <button onclick="showSubtraction()">Subtraction</button>
    <button onclick="showTables()">Tables (1–20)</button>
</div>

<div class="card" id="content"></div>

<a href="dashboard.php" class="back">← Back</a>

<script>
const content = document.getElementById('content');
let correctAnswer = 0;

/* SPEAK */
function speak(text){
    speechSynthesis.cancel();
    const u = new SpeechSynthesisUtterance(text);
    u.rate = 0.8;
    u.pitch = 1.1;
    speechSynthesis.speak(u);
}

/* OPTIONS */
function makeOptions(correct){
    let arr = [correct];
    while(arr.length < 4){
        let r = Math.floor(Math.random()*10)+1;
        if(!arr.includes(r)) arr.push(r);
    }
    arr.sort(()=>Math.random()-0.5);
    return arr.map(v=>`<button onclick="check(${v})">${v}</button>`).join('');
}

/* CHECK */
function check(val){
    const fb = document.getElementById('fb');
    if(val === correctAnswer){
        fb.innerHTML = "🎉 Correct!";
        speak("Correct");
        setTimeout(loadAgain,1000);
    }else{
        fb.innerHTML = "❌ Try again";
        speak("Try again");
    }
}

/* ADDITION */
function showAddition(){
    let a = Math.floor(Math.random()*5)+1;
    let b = Math.floor(Math.random()*5)+1;
    correctAnswer = a+b;

    content.innerHTML = `
        <h2>Addition ➕</h2>
        <div class="visual">${"🍎 ".repeat(a)} + ${"🍎 ".repeat(b)}</div>
        <div class="question">${a} + ${b} = ?</div>
        <div class="options">${makeOptions(correctAnswer)}</div>
        <div class="feedback" id="fb"></div>
    `;
    speak(`${a} plus ${b}`);
}

/* SUBTRACTION */
function showSubtraction(){
    let a = Math.floor(Math.random()*10)+5;
    let b = Math.floor(Math.random()*5)+1;
    correctAnswer = a-b;

    content.innerHTML = `
        <h2>Subtraction ➖</h2>
        <div class="visual">${"🍎 ".repeat(a)}</div>
        <div class="question">${a} - ${b} = ?</div>
        <div class="options">${makeOptions(correctAnswer)}</div>
        <div class="feedback" id="fb"></div>
    `;
    speak(`${a} minus ${b}`);
}

/* TABLES */
function showTables(){
    let opts='';
    for(let i=1;i<=20;i++){
        opts+=`<option value="${i}">${i}</option>`;
    }
    content.innerHTML = `
        <h2>Tables ✖️</h2>
        <select onchange="loadTable(this.value)">
            <option value="">Choose table</option>
            ${opts}
        </select>
        <div class="table-box" id="tableBox"></div>
    `;
}

function loadTable(n){
    if(!n) return;
    let t='';
    for(let i=1;i<=10;i++){
        t+=`${n} × ${i} = ${n*i}<br>`;
        speak(`${n} times ${i} equals ${n*i}`);
    }
    document.getElementById('tableBox').innerHTML = t;
}

function loadAgain(){
    if(content.innerHTML.includes('Addition')) showAddition();
    else if(content.innerHTML.includes('Subtraction')) showSubtraction();
}

/* DEFAULT */
showAddition();
</script>

</body>
</html>
