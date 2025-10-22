<?php
session_start();
if( isset($_SESSION['sesja']) && !empty($_SESSION['sesja']))
           {
            $username = $_SESSION['username'];
            $psw = $_SESSION['psw'];
            $stars = str_repeat('*', strlen($psw));
           }

           $ilosc_wpisów = $_SESSION['ilość_Wpisów'];
?>
<section id="basicinfo" class="pola">
    <article>
        Twoja nazwa uytkownika : <strong><?= htmlspecialchars($username) ?></strong>
    </article>
     <article>
         Twój e-mail : <strong>admin@example.com</strong>
    </article>
    <article">
        Twoje hasło : <strong><?= htmlspecialchars($stars) ?></strong>
    </article>
</section>


<section id="secinfo" class="pola">
    <article>
        Twoje hasło :<strong> <?= htmlspecialchars($stars) ?></strong> <button onclick="polaup('#pswupdate')" class="panel_but">Zmień</button>
    </article>
    <article>
    <i class="icon-user"></i>Zdjęcie profilowe<button onclick="polaup('#fotoupdate')" class="panel_but">Zmień</button>
    </article>
</section>


<section id="postyinfo" class="pola">
    <article>
        <h4>Aktualnie twoja liczba wpisów wynosi : <?php echo htmlspecialchars((string) $ilosc_wpisów);?></h4> 
        <p><a class="blu_but" href="wpisy.php">Zobacz twoja wpisy</a></p>
    </article>
</section>

