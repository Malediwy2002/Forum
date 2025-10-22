<?php session_start(); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/error.css" type="text/css">
    <link rel="stylesheet" href="style/main.css" type="text/css">
    <title>WebStron</title>
</head>
<body>
    <?php include 'main_header.php'; ?>
    <main>
    <section class="center-container">
        <section class="Win">
            <section class="column">
            <p><h1>Niestety taka strona nie istnieje</h1></p>
            <p class="er">Sprawdź poprawnośc adresu, lub skontaktuj się z obsługą</p>
            <p><a class="blu_but" href="index.php">Powrót na Strone główną</a></p>
            </section>
        </section>
    </section>
    </main>
    <?php
include 'footer.html';
?>
</body>
</html>
