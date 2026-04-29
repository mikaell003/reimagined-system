<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Digital Graveyard</title>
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
    </style>
</head>
<body>

<h1>🪦 Digital Graveyard</h1>

<a href="create.php"><button>+ Bury Something</button></a>

<h2>Recent Deaths 💀</h2>

<?php
$result = $conn->query("SELECT * FROM graves ORDER BY id DESC");

while($row = $result->fetch_assoc()) {
   echo "<div class='grave'>
    <h3>🪦 ".$row['title']."</h3>
    <p>💀 ".$row['dead']." 😂 ".$row['funny']." 😭 ".$row['pain']."</p>
    <a href='view.php?id=".$row['id']."'>Enter Grave</a>
</div>";
}
?>

</body>
</html>