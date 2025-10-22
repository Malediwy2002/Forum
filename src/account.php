<?php
session_start();
{
    if(isset($_SESSION['sesja']) && !empty($_SESSION['sesja']))
    {
        if(isset($_SESSION['user']) && !empty($_SESSION['user']))
        $user = $_SESSION['user'];
        $userfoto = $_SESSION['userfoto'];
        $psw = $_SESSION['psw'];
        $stars = str_repeat('*', strlen($psw));
    }
    else
    {
        header('Location: index.php');
    }
}
        if(isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) 
        {   $host = 'db'; 
            $dbname = 'forum'; 
            $user = 'root'; 
            $password = 'root';
            $connect = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);
            $connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

           $user_id = $_SESSION['user_id'];
           $stmt = $connect->prepare("SELECT COUNT(*) AS liczba_wpisow FROM Posty WHERE user_id = :user_id");
           $stmt->bindParam(':user_id', $user_id);
           $stmt->execute();
           $ilosc_wpisów = $stmt->fetch(PDO::FETCH_ASSOC)['liczba_wpisow'];
           $_SESSION['ilość_Wpisów'] = $ilosc_wpisów;
            }else
            {
                $ilosc_wpisów = "Nie ma nic";
            }
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/main.css" type="text/css">
    <link rel="stylesheet" href="style/acount_panel.css" type="text/css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="scripts/reload.js"></script>
    <script src="scripts/showup.js" type="text/javascript"></script>
    <script src="scripts/scroll.js" type="text/javascript"></script>
    <title>NaszeForum</title>
</head>
<body>
    <div class="loading_screen"></div>
    <?php 
        include 'main_header.php';


    ?>
    <main>
        <div id="container">
        <div id="top_but">
                <button id="scroll-to-latest" onclick="ScrolUp('#container')"><i class="icon-up"></i></button>
            </div>
            <div id="fotoupdate" class="absolute">
                <div class="header">
                    <div class="x-left" ><button onclick="poladown('#fotoupdate')">X</button></div><div class="head-cont"><h5> Aktualizacja zdjęcia porfiowego</h5></div> 
                    </div>
                
                    <div class="absolute_content">
                        <section class="Horyzontal">
                            <h4>Twoje aktulane zdjęcie</h4>
                            <?php echo '<img src="data:image/jpeg;base64,' . base64_encode($_SESSION['userfoto']) . '" class="foto_user">';?>
                        </section>
                        <section class="Horyzontal">
                            <form action="scripts/upload.php" method="post" enctype="multipart/form-data">
                                <label for="file">Wybierz zdjęcie:</label>
                                <input type="file" name="file" id="file" accept="image/*" required>
                                <input type="submit" name="submit" value="Prześlij zdjęcie">
                            </form>
                    </section>
                </div>
            </div>
            <div id="pswupdate" class="absolute">
                <div class="header">
                    <div class="x-left" ><button onclick="poladown('#pswupdate')">X</button></div><div class="head-cont"><h5>Zmien swoje hasło</h5></div> 
                    </div>
                
                    <div class="absolute_content">
                        <section class="Horyzontal">
                            <form action="scripts/upload.php" method="post">
                                <div>Podaj hasło<input type="password" name="psw1" id=""></div>
                                <div>Powtórz hasło<input type="password" name="psw2" id=""></div>
                                <input type="submit" name="submit" value="Zmień">
                            </form>
                        </section>
                    </div>
            </div>
            <div class="center-container">
                <div class="Win log_form">
                    <section id="acopanl_hed">
                        <h3>Witaj ponownie <?= htmlspecialchars($username) ?> , oto twój panel</h3>
                    </section>
                    <section id="acopanl_content">
                       <section class="panel_l">
                       <ul id="ulscoptions">
                            <li id="infbut"><i class="icon-user op-icon"></i>Informacje podstawowe</li>
                            <li id="secbut" ><i class="icon-lock op-icon"></i>prywatność  zabezpieczenia</li>
                            <li id="postybut"><i class="icon-newspaper op-icon"></i>posty</li>
                        </ul>
                       </section>
                       <section class="panel_p">
                       <section id="basicinfo" class="pola">
    <article>
        Twoja nazwa uytkownika : <strong><?= htmlspecialchars($username) ?></strong>
    </article>
     <article>
         Twój e-mail : <strong>admin@example.com</strong>
    </article>
    <article">
        Twoje hasło : <strong>*****</strong>
    </article>
</section>
                        </section>
                    </section>
                </div>
            </div>
        </div>

    </main>
    <?php
    include 'footer.html';
    ?>
    <script type="text/javascript">
        reload('#infbut','.panel_p','infopods.php #basicinfo');
        reload('#secbut','.panel_p','infopods.php #secinfo');
        reload('#postybut','.panel_p','infopods.php #postyinfo');

        function poladown(sel) {
            document.querySelector(sel).style.display = 'none';
            document.querySelector('.loading_screen').style.display = 'none';
        }
        function polaup(sel) {
            document.querySelector(sel).style.display = 'block';
            document.querySelector('.loading_screen').style.display = 'flex';
        }
    </script>
</body>
</html>
