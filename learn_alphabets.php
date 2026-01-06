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
<title>Learn Alphabets - KidSmart</title>

<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;}

body{
  min-height:100vh;
  background: linear-gradient(180deg,#ccefff,#ffe0f0,#fff3c4);
  text-align:center;
  padding:25px;
  font-family:'Fredoka', cursive;
}

h1{
  font-size:34px;
  color:#6a00ff;
  margin-bottom:30px;
}

/* ✅ FULL WIDTH GRID */
.grid{
  width:100%;
  max-width:1400px;
  margin:auto;
  display:grid;
  grid-template-columns:repeat(auto-fill,minmax(130px,1fr));
  gap:30px;
}

/* ✅ BIG LETTER CARD */
.letter-card{
  background:white;
  border-radius:30px;
  padding:28px 0;
  font-size:64px;
  font-weight:600;
  color:#ff3c91;
  box-shadow:0 12px 25px rgba(0,0,0,.15);
  cursor:pointer;
  transition:.25s;
}

.letter-card:hover{
  transform:scale(1.15);
  background:#ffb703;
  color:white;
}

.letter-card:active{
  transform:scale(1.25);
}

/* POPUP */
.popup{
  position:fixed;
  inset:0;
  background:rgba(0,0,0,.45);
  display:none;
  align-items:center;
  justify-content:center;
  z-index:999;
}

.popup-box{
  background:white;
  padding:45px;
  border-radius:40px;
  animation:pop .4s ease;
}

.big-letter{
  font-size:160px;
  color:#ff3c91;
  font-weight:600;
  animation:jiggle .8s infinite;
}

.word{
  font-size:34px;
  margin-top:5px;
}

.popup img{
  width:230px;
  margin-top:18px;
  animation:bounce 1.2s infinite;
}

/* ANIMATIONS */
@keyframes pop{
  from{transform:scale(.5);opacity:0;}
  to{transform:scale(1);opacity:1;}
}

@keyframes bounce{
  0%,100%{transform:translateY(0);}
  50%{transform:translateY(-18px);}
}

@keyframes jiggle{
  0%{transform:rotate(0);}
  25%{transform:rotate(4deg);}
  50%{transform:rotate(0);}
  75%{transform:rotate(-4deg);}
  100%{transform:rotate(0);}
}

/* BACK BUTTON */
.back{
  display:inline-block;
  margin:40px auto 10px;
  padding:14px 34px;
  background:#7d3cff;
  color:white;
  border-radius:35px;
  text-decoration:none;
  font-weight:600;
  font-size:18px;
}
.back:hover{background:#ff3c91;}
</style>
</head>

<body>

<h1>Tap an Alphabet 👆</h1>

<div class="grid" id="grid"></div>

<a href="dashboard.php" class="back">← Back to Dashboard</a>

<!-- POPUP -->
<div class="popup" id="popup">
  <div class="popup-box">
    <div class="big-letter" id="bigLetter"></div>
    <div class="word" id="word"></div>
    <img id="img">
  </div>
</div>

<script>
const data = {
  A:{word:"Apple", img:"https://ih1.redbubble.net/image.1275099224.7997/st,small,507x507-pad,600x600,f8f8f8.jpg"},
  B:{word:"Ball", img:"https://media.magipik.com/sample/data/preview/cute-kawaii-style-beach-ball-illustration-sticker-936347.png?w=1024&q=100"},
  C:{word:"Cat", img:"https://ih1.redbubble.net/image.5242300593.6041/st,small,507x507-pad,600x600,f8f8f8.u1.jpg"},
  D:{word:"Dog", img:"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQB2-PWx1nwfpfGjg3Y90f-RmkbLHAd0BeN_A&s"},
  E:{word:"Elephant", img:"https://m.media-amazon.com/images/I/51TqfGGhHvL.jpg"},
  F:{word:"Fish", img:"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRZDwPubWUwhnc34WVEOamagK7ZyY1vF1I9Zw&s"},
  G:{word:"Grapes", img:"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTidukfPjxArVSwgU8tFn3DuSyIpvdOqGGPVw&s"},
  H:{word:"Hen", img:"https://thumbs.dreamstime.com/b/cute-cartoon-character-lovely-hen-sticker-contour-colorful-vector-illustration-isolated-transparent-background-design-174174773.jpg"},
  I:{word:"Ice Cream", img:"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ1Qqlrri7rYRbxcQH7vkeLsx3rQyjssxmB6g&s"},
  J:{word:"Jug", img:"https://png.pngtree.com/png-vector/20240129/ourmid/pngtree-milk-jug-cartoon-sticker-png-image_11524329.png"},
  K:{word:"Kite", img:"https://static.vecteezy.com/system/resources/thumbnails/068/615/838/small/a-cartoon-kite-flying-in-the-sky-with-clouds-vector.jpg"},
  L:{word:"Lion", img:"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQnoS05Z69HcMCDIC5Wx5bWecTqj0Z9J6jqtg&s"},
  M:{word:"Mango", img:"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRczr-WMhGNt5dppE-V_opm_V7i1o8ly2TQjw&s"},
  N:{word:"Nest", img:"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR28KCFHsjuBP-JoLO2KN8qwGf58oZR2DqCWA&s"},
  O:{word:"Orange", img:"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRb9NluJgcbl3ILN2tnhHNnH21XW_lRlimfRg&s"},
  P:{word:"Parrot", img:"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSdi386JNr5UY7fAH42khmDV2cBhNcEYrPpjQ&s"},
  Q:{word:"Queen", img:"https://png.pngtree.com/png-vector/20230814/ourmid/pngtree-sticker-that-shows-a-little-girl-with-a-golden-crown-clipart-vector-png-image_6895041.png"},
  R:{word:"Rabbit", img:"https://gimgs2.nohat.cc/thumb/f/640/cute-rabbit-sticker--m2i8H7i8N4Z5A0H7.jpg"},
  S:{word:"Sun", img:"https://thumbs.dreamstime.com/b/adorable-sun-sticker-kawaii-contour-vector-white-background-introducing-our-delightful-perfectly-designed-creation-352076942.jpg"},
  T:{word:"Tiger",img:"https://i.pinimg.com/736x/f7/3d/a6/f73da6309f7fd4923141dc68cc5b7edd.jpg"},
  U:{word:"Umbrella",img:"https://img.myloview.com/stickers/cute-open-umbrella-with-rain-drops-cartoon-character-emoji-icon-funny-green-parasol-mascot-emoticon-with-happy-face-happy-umbrellas-flat-kawaii-clip-art-vector-illustration-700-306086076.jpg"},
  V:{word:"Van",img:"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQE8pjeLpIzCPEBQIKulMUZH0DhB5IMktmPcw&s"},
  W:{word:"Watch",img:"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQIhSolmctYKfdzC1bS0WC2IFCgp_dDO4Nnmw&s"},
  X:{word:"Xylophone",img:"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTWEyOHg0hJU-sH98Bq6JXf5c_KkufX64F6ZQ&s"},
  Y:{word:"Yak",img:"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR4Dh1Fp1VQkumRBl_88Ft-jQ9tZzk3OfYuBw&s"},
  Z:{word:"Zebra",img:"https://png.pngtree.com/png-vector/20250609/ourlarge/pngtree-cute-zebra-cartoon-stickers-png-image_16500371.png"}
};

const grid=document.getElementById("grid");

Object.keys(data).forEach(letter=>{
  const card=document.createElement("div");
  card.className="letter-card";
  card.innerText=letter;
  card.onclick=()=>openPopup(letter);
  grid.appendChild(card);
});

function openPopup(letter){
  const info=data[letter];
  bigLetter.innerText=letter;
  word.innerText=info.word;
  img.src=info.img;
  popup.style.display="flex";

  const msg=new SpeechSynthesisUtterance(letter+" for "+info.word);
  msg.rate=0.8;
  msg.pitch=1.3;
  speechSynthesis.speak(msg);

  setTimeout(()=>popup.style.display="none",3000);
}
</script>

</body>
</html>
