<?php session_start();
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
include('main_header.php');
?>
<main>
    <section class="center-container">
<section class="Win log_form">
    <p><h2>Załóż <em>( zawsze darmowe)<em> konto!</h2></p>
    <section class="form_log">
        <form action="scripts/regi_scr.php" method="post">
            <input type="text" name="user" placeholder="nazwa" id=""><br />
            <input type="text" name="mail" placeholder="e-mail" id=""><br />
            <input type="password" name="psw" placeholder="haslo 8-20 znaków" id=""><br />
            <input type="submit" value="Zarejestruj się!">
        </form>
        <p><a href="index.php">Powrót na Strone główną</a></p>
        <?php
                        if (isset($_SESSION['error']))
                        {
                            if($_SESSION['error']==TRUE)
                            {echo'<p class="error">Nie prawidłowe dane ,lub pola są puste</p>';
                           $_SESSION['error'] = FALSE;}
                        }
                        if(isset($_SESSION['error_dup']))
                        {
                            if($_SESSION['error_dup']==TRUE){
                            echo'<p class="error">Dane znajdują się juz, czy posiadasz juz konto? </p>';
                            $_SESSION['error_dup']=FALSE;}
                        }
                        if(isset($_SESSION['psw_leng']))
                        {    
                                if($_SESSION['psw_leng']==TRUE){
                            echo'<p class="error">Hasło nie spełnia standardu długości </p>';
                            $_SESSION['psw_leng']=FALSE;}
                        }

                        
        ?>
    </section>
</section>
</section>
</main>
</body>
<?php
include 'footer.html';
?>
</html>
