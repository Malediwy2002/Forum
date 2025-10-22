<?php
session_start();
{
    if(isset($_SESSION['user']) && !empty($_SESSION['user']))
    {
        $user = $_SESSION['user'];
    }
}

// Sprawdź, czy użytkownik jest zalogowany


?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/main.css" type="text/css">
    <script src="scripts/Showpopup.js"></script>
    <link rel="stylesheet" href="style/contact.css" type="text/css">
    <title>NaszeForum</title>
</head>
<body>
    <?php 
        include 'main_header.php';
    ?>
    <main>
        <section class="center-container">
        <div id="top_but">
                <button id="scroll-to-latest" onclick="ScrolUp('.center-container'))"><i class="icon-up"></i></button>
            </div>
        <section class="Win log_form">
                <h2>Siema tutaj będzie kontakt</h2>
                <p>Jeli chcesz się skontatować to napisz albo co</p>
                <section class="row">
                <section class="form_log">
                    <form action="#" class="contact_form"  onsubmit="return conf_on();">
                        <textarea placeholder="Nakreśl problem, opisz o co chodzi" wrap="hard"></textarea>
                        <input type="text" placeholder="twoja nazwa">
                        <input class="blu_but" type="submit" id="con-but" value="Wyślij"  >
                </form>
                <div id="conf_win"><h1>Dzięki na wysłanie i tak trafi do SPAM , gdzie powędruje prosto do kosza</h1>
                <button class="blu_but" onclick="conf_off()">Rozumeim</button>
            </div>
                <p><a class="blu_but" href="index.php">Powrót na Strone główną</a></p>
                </section>
                </section>
             </section>
        </section>  
    </main>
    <?php
    include 'footer.html';
    ?>
    <script>
        
</script>

</body>
</html>
