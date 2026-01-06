<?php
session_start();
if(!isset($_SESSION['child'])){
    header("Location: child_login.php");
    exit;
}

$child = $_SESSION['child'];

// Letters A-Z with example words, emojis, and sound (replace emojis with images if you want)
$letters = [
    "A" => ["Apple 🍎","audio/a.mp3"],
    "B" => ["Ball ⚽","audio/b.mp3"],
    "C" => ["Cat 🐱","audio/c.mp3"],
    "D" => ["Dog 🐶","audio/d.mp3"],
    "E" => ["Elephant 🐘","audio/e.mp3"],
    "F" => ["Fish 🐟","audio/f.mp3"],
    "G" => ["Grapes 🍇","audio/g.mp3"],
    "H" => ["Hat 🎩","audio/h.mp3"],
    "I" => ["Ice 🍦","audio/i.mp3"],
    "J" => ["Juice 🧃","audio/j.mp3"],
    "K" => ["Kite 🪁","audio/k.mp3"],
    "L" => ["Lion 🦁","audio/l.mp3"],
    "M" => ["Monkey 🐒","audio/m.mp3"],
    "N" => ["Nest 🪺","audio/n.mp3"],
    "O" => ["Orange 🍊","audio/o.mp3"],
    "P" => ["Penguin 🐧","audio/p.mp3"],
    "Q" => ["Queen 👸","audio/q.mp3"],
    "R" => ["Rainbow 🌈","audio/r.mp3"],
    "S" => ["Sun ☀️","audio/s.mp3"],
    "T" => ["Tiger 🐅","audio/t.mp3"],
    "U" => ["Umbrella ☂️","audio/u.mp3"],
    "V" => ["Violin 🎻","audio/v.mp3"],
    "W" => ["Whale 🐋","audio/w.mp3"],
    "X" => ["Xylophone 🎹","audio/x.mp3"],
    "Y" => ["Yogurt 🥣","audio/y.mp3"],
    "Z" => ["Zebra 🦓","audio/z.mp3"]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>ABC Learning - KidSmart</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:linear-gradient(to bottom,#fdf6ff,#f8f3ff);}
.header{width:100%;padding:20px 50px;display:flex;justify-content:space-between;align-items:center;background:white;box-shadow:0 3px 10px rgba(0,0,0,0.1);}
.logo{font-size:36px;font-weight:700;background:linear-gradient(90deg,#ff4d8a,#ffc34d,#4dd4ff,#7b4dff);-webkit-background-clip:text;color:transparent;animation:logoColor 6s linear infinite;}
@keyframes logoColor{0%{background-position:0%;}100%{background-position:300%;}}
.logout-btn{padding:10px 25px;background:#7D3CFF;color:white;border:none;border-radius:50px;font-size:16px;cursor:pointer;}
.logout-btn:hover{background:#5d25d5;}
.container{width:90%;margin:40px auto;text-align:center;}
.welcome{font-size:24px;color:#4C16DD;margin-bottom:30px;}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:20px;}
.card{background:linear-gradient(135deg,#ff9a9e,#fad0c4,#a18cd1,#fbc2eb);border-radius:25px;box-shadow:0 6px 20px rgba(0,0,0,0.2);padding:25px 10px;text-align:center;cursor:pointer;transition:transform 0.3s, box-shadow 0.3s;}
.card:hover{transform:scale(1.08);box-shadow:0 10px 30px rgba(0,0,0,0.25);}
.card span{font-size:50px;display:block;margin-bottom:10px;}
.card h3{font-size:18px;font-weight:600;color:white;}
</style>
</head>
<body>

<div class="header">
    <div class="logo">KidSmart</div>
    <form method="post" action="child_logout.php">
        <button type="submit" class="logout-btn">Logout</button>
    </form>
</div>

<div class="container">
    <div class="welcome">Hello <?php echo $child['name']; ?>! Learn Your ABCs 🎉</div>

    <div class="grid">
        <?php foreach($letters as $letter => $data): ?>
        <div class="card" onclick="playSound('<?php echo $data[1]; ?>')">
            <span><?php echo $letter; ?></span>
            <h3><?php echo $data[0]; ?></h3>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
function playSound(src){
    let audio = new Audio(src);
    audio.play();
}
</script>

</body>
</html>
