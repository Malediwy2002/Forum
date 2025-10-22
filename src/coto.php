<?php
session_start();
{
    if(isset($_SESSION['sesja']) && !empty($_SESSION['sesja']))
    {
        if(isset($_SESSION['user']) && !empty($_SESSION['user']))
        $user = $_SESSION['user'];
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/main.css" type="text/css">
    <link rel="stylesheet" href="style/coto.css" type="text/css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="scripts/showup.js" type="text/javascript"></script>
    <script src="scripts/scroll.js" type="text/javascript"></script>
    <title>NaszeForum</title>
</head>
<body>
    <?php 
        include 'main_header.php';
    ?>
    <main>
        <div id="container">
        <div id="top_but">
                <button id="scroll-to-latest" onclick="ScrolUp('#container'))"><i class="icon-up"></i></button>
            </div>
            <section class="content" id="intr">
                <article id="intr_lew" class="gradient_text">
                <h3>Co to jest ta Yerba?</h3>
                <p>Weź siorba i poczuj przypływ energi</p>
                </article>
            </section>
            <section class="content" id="drugi">
                <article id="drugi_lew"></article>    
                <article id="drugi_pr">
                <h3>Czyli Ostrokrzew Paragwajski</h3>
                <p>Jedno zioło, wiele korzyści</p>
                </article>
            </section>
            <section class="content" id="trzeci">
                    <h3>Znana z :</h3>
                    <ul id="myList">
                        <li>ponudzenie</li>
                        <li>koncentracja</li>
                        <li>poprawa humoru</li>
                        <li>oczyszczenie z toksyn</li>
                        <li>Witaminy</li>
                    </ul>
            </section>
            <section class="content" id="czw">
              <h3>Yerba pochodzi z Ameryki Połudnowej z kilku krajów</h3>
              <ul>
                <li>Brazylia</li>
                <li>Argentyna</li>
                <li>Paragwaj</li>
                <li>Urugwaj</li>
              </ul>
            </section>
        </div>
    </main>
    <?php
    include 'footer.html';
    ?>
</body>
</html>
