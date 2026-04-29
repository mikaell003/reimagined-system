<?php
include 'db.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM graves WHERE id=$id");
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $row['title']; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=UnifrakturCook:wght@700&display=swap" rel="stylesheet">
    <style>
        body {
    margin: 0;
    background: url('graveyard-bg.jpg') no-repeat center center fixed;
    background-size: cover;
    color: #e0e0e0;
    font-family: 'Cinzel', serif;
    text-align: center;
}

.overlay {
    background: rgba(0,0,0,0.75);
    min-height: 100vh;
    padding: 20px;
}

h1 {
    font-family: 'UnifrakturCook', cursive;
    font-size: 50px;
    color: #cfcfcf;
    text-shadow: 0 0 10px #000;
}
.stone {
    background: linear-gradient(#2b2b2b, #111);
    border: 2px solid #555;
    width: 320px;
    margin: 40px auto;
    padding: 30px;
    border-radius: 50% 50% 10% 10%;
    box-shadow: 0 0 25px rgba(0,0,0,0.8);
}

.stone h2 {
    font-size: 26px;
    margin-bottom: 10px;
}

.stone p {
    font-size: 14px;
    color: #ccc;
}
    </style>
</head>
<body>

<div class="stone">
    <h1>🪦 RIP</h1>
    <h2><?php echo $row['title']; ?></h2>
    <p><?php echo $row['birth_year']; ?> - <?php echo $row['death_year']; ?></p>

    <h3>Cause of Death</h3>
    <p><?php echo $row['cause']; ?></p>

    <h3>Message</h3>
    <p><?php echo $row['message']; ?></p>
</div>
<div style="margin-top:20px;">
    <button onclick="react('dead')">💀 <?php echo $row['dead']; ?></button>
    <button onclick="react('funny')">😂 <?php echo $row['funny']; ?></button>
    <button onclick="react('pain')">😭 <?php echo $row['pain']; ?></button>
</div>
<br>

<button onclick="share()">Share on WhatsApp</button>

<script>
function share() {
    let url = window.location.href;
    let text = "💀 RIP: <?php echo $row['title']; ?>\n" + url;
    window.open("https://wa.me/?text=" + encodeURIComponent(text));
}

function react(type) {
    fetch("react.php?id=<?php echo $id; ?>&type=" + type)
    .then(() => location.reload());
}

</script>

</body>
</html>