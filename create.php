<!DOCTYPE html>
<html>
<head>
    <title>Bury Something</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=UnifrakturCook:wght@700&display=swap" rel="stylesheet">
</head>
<body style="background:#111; color:white; text-align:center;">

<h1>🪦 Bury Something</h1>

<form action="save.php" method="POST">
    <input name="title" placeholder="Name (e.g My GPA)" required><br><br>
    <input name="birth_year" placeholder="Born"><br><br>
    <input name="death_year" placeholder="Died"><br><br>
    <textarea name="cause" placeholder="Cause of death" required></textarea><br><br>
    <textarea name="message" placeholder="Message"></textarea><br><br>
    <button type="submit">Bury 💀</button>
    <button type="button" onclick="generateCause()">💀 Generate Cause</button><br><br>
</form>

</body>

<script>
function generateCause() {
    const causes = [
        "Overthinking everything",
        "Seen-zoned too many times",
        "Broke after weekend plans",
        "Trusted the wrong person",
        "Procrastinated until death",
        "Group work betrayal",
        "Fell in love with potential",
        "Too many 'I will start tomorrow'",
        "Burnt by Nairobi life",
        "Netflix instead of responsibilities"
    ];

    let random = causes[Math.floor(Math.random() * causes.length)];
    document.querySelector("textarea[name='cause']").value = random;
}
</script>
</html>