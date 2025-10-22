<?php
@session_start();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style/main.css">
    <title>WebStron</title>
    <style>
        .Win
        {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        .blu_but:active
        {
            background-color: rgb(3, 91, 224);
        }
    </style>
</head>
<body>
    <main>
        <section class="center-container">
            <section class="Win log_form">
            <?php if(isset($e)){
                $hed = "Ocho ,nieoczekiwany błąd";
                $mes = 'błąd numer : ' . $e->getCode();
            }else
            {
                if($sub == 'Prześlij zdjęcie')
                {
                    $hed = " Hura ,zdjęcie przesłąne pomyślnie !";
                    $mes = "Twoje nowe zdjęcie profilowe zostało zaktualizowane";
                }else
                if($sub == "Zmień")
                {
                    $hed = " Hura , hasło zaktualizowane !";
                    $mes = "Twoje nowe hasło zostało ustawione";
                };
            } ?> 
                
                <h2><?= htmlspecialchars($hed) ?></h2>
                <div><?= htmlspecialchars($mes) ?></div>
                <div><a href="../account.php" class="blu_but">Powrót</a></div>
            
            </section>
        </section>
    </main>
</body>
</html>
