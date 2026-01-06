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
<title>Learn Options - KidSmart</title>
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;700&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Baloo 2', cursive;}

body{
  background: linear-gradient(180deg,#ccefff,#ffe0f0,#fff3c4);
  min-height:100vh;
  padding:20px;
  text-align:center;
}

h1{
  font-size:32px;
  color:#6a00ff;
  margin:20px 0 8px;
}

.subtitle{
  color:#555;
  font-size:16px;
  margin-bottom:30px;
}

/* GRID */
.options{
  max-width:1100px;
  margin:auto;
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(160px,1fr));
  gap:24px;
}

/* CARD */
.option{
  background:white;
  padding:22px 15px;
  border-radius:24px;
  font-size:16px;
  font-weight:700;
  box-shadow:0 10px 22px rgba(0,0,0,.1);
  cursor:pointer;
  transition:.3s;
}
.option:hover{
  transform:translateY(-10px) scale(1.08);
  background:#ffb703;
  color:white;
}

/* STICKER */
.sticker{
  width:90px;
  height:90px;
  margin:0 auto 12px;
  animation: floatSticker 3s ease-in-out infinite;
  transition:.3s;
}
.sticker img{
  width:100%;
  height:100%;
  object-fit:contain;
  border-radius:14px;
}

.option:hover .sticker{
  transform: scale(1.15);
}

/* ANIMATION */
@keyframes floatSticker{
  0%,100%{transform:translateY(0);}
  50%{transform:translateY(-12px);}
}

/* BACK */
.back{
  display:inline-block;
  margin:45px auto 20px;
  padding:12px 28px;
  background:#7d3cff;
  color:white;
  border-radius:30px;
  text-decoration:none;
  font-weight:700;
  transition:.3s;
}
.back:hover{
  transform:scale(1.12);
  background:#ff3c91;
}

.footer{
  margin-top:20px;
  color:#555;
  font-size:14px;
}
</style>
</head>

<body>

<h1>Choose what to learn 📚</h1>
<div class="subtitle">Fun learning activities for kids 🌈</div>

<div class="options">

  <!-- ALPHABETS -->
  <div class="option" onclick="location='learn_alphabets.php'">
    <div class="sticker">
      <img src="https://img.freepik.com/premium-vector/cartoon-children-with-abc-letters-school-kids-with-abc-child-with-abc-letters-isolated-vector_83111-3452.jpg">
    </div>
    Alphabets
  </div>

  <!-- NUMBERS -->
  <div class="option" onclick="location='learn_numbers.php'">
    <div class="sticker">
      <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSlQHeF0-XH_-o3E4FruxV70Ly9yN-e7bVwVQ&s">
    </div>
    Numbers
  </div>

  <div class="option" onclick="location='learn_colors.php'">
    <div class="sticker">
      <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQsKRrHURD4Jpi4jqQpZEkRLTU6jQGCDYXjEw&s">
    </div>
    Colors
  </div>

  <div class="option" onclick="location='learn_shapes.php'">
    <div class="sticker">
      <img src="https://thumbs.dreamstime.com/b/geometric-shapes-cartoon-faces-square-circle-triangle-rectangle-basic-expressing-emotions-like-surprise-hapiness-fear-176935082.jpg">
    </div>
    Shapes
  </div>

  <div class="option" onclick="location='learn_bodyparts.php'">
    <div class="sticker">
      <img src="https://img.myloview.com/stickers/happy-cute-kid-boy-body-part-anatomy-700-209242115.jpg">
    </div>
    Body Parts
  </div>

  <div class="option" onclick="location='learn_animals.php'">
    <div class="sticker">
      <img src="https://i.pinimg.com/736x/1f/16/f9/1f16f932ecca0df62cac42cd05c38e37.jpg">
    </div>
    Animals
  </div>

  <div class="option" onclick="location='learn_birds.php'">
    <div class="sticker">
      <img src="https://i.pinimg.com/736x/1f/bc/90/1fbc9028a88fb398a84620cbddaad9b2.jpg">
    </div>
    Birds
  </div>

  <div class="option" onclick="location='learn_vegetables.php'">
    <div class="sticker">
      <img src="https://static.vecteezy.com/system/resources/previews/004/693/842/non_2x/set-of-cute-kawaii-vegetables-collection-of-vegetables-stickers-and-emoji-flat-illustration-vector.jpg">
    </div>
    Vegetables
  </div>

  <div class="option" onclick="location='learn_fruits.php'">
    <div class="sticker">
      <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRnAiAM8fYi1ULI5uQdbVlQd0QpK4n6bO5cwg&s">
    </div>
    Fruits
  </div>

  <div class="option" onclick="location='learn_flowers.php'">
    <div class="sticker">
      <img src="https://m.media-amazon.com/images/I/71nlmurSqBL.jpg">
    </div>
    Flowers
  </div>

  <div class="option" onclick="location='learn_food.php'">
    <div class="sticker">
      <img src="https://journalchamps.com/wp-content/uploads/2022/12/cute-kawaii-food-stickers.webp">
    </div>
    Food
  </div>

  <div class="option" onclick="location='learn_insects.php'">
    <div class="sticker">
      <img src="https://img.freepik.com/premium-vector/cute-insect-sticker-set-from-nature_616819-4.jpg">
    </div>
    Insects
  </div>

  <div class="option" onclick="location='learn_sports.php'">
    <div class="sticker">
      <img src="https://i.pinimg.com/736x/02/1a/1a/021a1a79d647c00401395ff06c60b05f.jpg">
    </div>
    Sports
  </div>

</div>

<a href="dashboard.php" class="back">← Back to Dashboard</a>

<div class="footer">
  © 2025 KidSmart • Learn with Fun 💜
</div>

</body>
</html>
