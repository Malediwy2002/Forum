<?php 
session_start();
require_once 'scripts/config.php';

if (!isset($_SESSION['error'])) {
    $_SESSION['error'] = null;
}

if (!isset($_SESSION['connect_error'])) {
    $_SESSION['connect_error'] = null;
}


if (isset($_SESSION['sesja']) && !empty($_SESSION['sesja'])) {
    header('Location: main.php');
    exit();
} else {
    $_SESSION['sesja'] = FALSE; 
}

//$moj="MAFRJH129"; //dla bella
//$wys = password_hash($moj,PASSWORD_DEFAULT);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/main.css" type="text/css">
    <title>WebStron</title>
</head>
<body>

<?php 
        include 'main_header.php';
    ?>
    <main>
        <section class="center-container">
            <section class="Win log_form">
                <p><h2>zaloguj się do Forum !</h2></p>
                <section class="form_log">
                    <form action="scripts/zaloguj.php" method="post">
                        <input type="text" name="user" placeholder="login/username" /><br />
                        <input type="password" name="psw" placeholder="Haslo"/><br />
                        <input  type="submit" value="Wejdź" />
                    </form>
                    <p ><a class="blu_but" href="regi_form.php">Załóz darmowe konto!</a></p>
                        <?php
                            //echo "Takie daj! : ".$wys."<br /> Było takie: ".$moj;
                            if ($_SESSION['error'] == TRUE)
                            {
                                echo'<p class="error">Nie prawidłowe dane ,lub pola są puste</p>';
                            $_SESSION['error'] = FALSE;
                            }
                            
                            if ($_SESSION['connect_error'] == TRUE)
                            {
                                echo'<p class="error">Nie prawidłowe dane ,lub pola są puste</p>';
                            }
                            $_SESSION['connect_error'] = FALSE;
                            
                        ?>
                </section>
            </section>
        </section>
    </main>
    <?php
include 'footer.html';
?>

</body>
</html>

