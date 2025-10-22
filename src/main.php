<?php
session_start();

// Sprawdź, czy użytkownik jest zalogowany
if ( !isset($_SESSION['sesja']) || empty($_SESSION['sesja'])) {
    // Wyloguj użytkownika
    session_destroy();
    //ob_end_clean(); // Wyłącz buforowanie wyjścia
    header('Location: index.php');
    exit();
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="scripts/scroll.js" type="text/javascript"></script>
    <script src="/scripts/serchshow.js" type="text/javascript"></script>
    <script src="scripts/glove.js" type="text/javascript"></script>
    
    <link rel="stylesheet" href="style/main.css" type="text/css">
    <link rel="stylesheet" href="style/css/fontello.css" type="text/css">
    <link rel="stylesheet" href="style/css/animation.css" type="text/css">

    <link rel="stylesheet" href="style/coments.css"/>

    <title>NaszeForum</title>
    
</head>
<body>
    <script>
        document.querySelector('.loading_screen').style.display = 'flex';
    </script>
    <div class="loading_screen"><div>Ładowanie...<i class="icon-spin5 icon animate-spin"></i></div></div>
    <?php 
        include 'main_header.php';
    ?>
    <main>
    <div id="div_serch">
        <button id="hide_serch"><i class="icon-up"></i></button>
        <input type="text" id="input_serch" placeholder="Wpisz, aby filtrować wpisy...">
     </div>
        <section class="center-container">
        <div id="top_but">
                <button id="scroll-to-latest" onclick="ScrolUp('.center-container'))"><i class="icon-up"></i></button>
            </div>
           <!-- <div id="clock"><h3>Tu będzie zegar</h3></div> -->
            <div id="conatainer">
                <div id="tool">
                <div id="counter-container">
                Liczba nowych wpisów na stronie: <span id="post-counter">0</span>
            </div>
                
                </div>
                    <form action="scripts/upload.php" method="post">
                        <section class="wpis_new">
                        <div class="wpis_nagłówek">
                        <p class="foto_user"><?php echo '<img src="data:image/jpeg;base64,' . base64_encode($_SESSION['userfoto']) . '" class="foto_user">';?></p>
                            <div class="wpis_user"><?php echo htmlspecialchars($_SESSION['username']); ?></div>
                            <div class="wpis_data"></div>
                        </div>
                        <div class="wpis_tresc">
                            <h4 class="hed"><input type="text" name="tytul" placeholder="Tutuł ,który odwzoruje myśli" required></h4>
                            <p class="tresc"><textarea name="tresc" placeholder="Co dzisiaj słychać..." required></textarea></p>
                            <div><button type="submit" name="submit" value="Opublikuj" class="blu_but"><i class="icon-paper-plane"></i>Opublikuj</button></div>
                        </div>
                        
                        </section>
                    </form>
                <?php 
class Wpis {
    private $id;
    private $user_id;
    private $tytul;
    private $tresc;
    private $create_time;
    private $userfoto;
    private $username; 

    public function __construct($id, $user_id, $tytul, $tresc, $create_time, $userfoto, $username) {
        $this->id = $id;
        $this->user_id = $user_id;
        $this->tytul = $tytul;
        $this->tresc = $tresc;
        $this->create_time = $create_time;
        $this->userfoto = $userfoto;
        $this->username = $username; 
    }

    public function getID() {
        return $this->id;
    }

    public function getUser() {
        return $this->username;
    }

    public function getFoto() {
        return $this->userfoto;
    }

    public function getEncodeFoto() {
        $foto_en = base64_encode($this->userfoto);
        return  $foto_en;
    }

    public function getTytul() {
        return $this->tytul;
    }

    public function getTresc() {
        return $this->tresc;
    }

    public function getCreateDate() {
        $dateTime = new DateTime($this->create_time);
        return $dateTime->format('j F');
    }

    public static function pobierzWpisy($connect) {
        $query = "
            SELECT 
                p.id, 
                p.user_id, 
                p.tytul, 
                p.tresc, 
                p.create_time, 
                u.userfoto,
                u.user AS username  -- Pobierz nazwę użytkownika
            FROM 
                Posty p
            LEFT JOIN 
                uzytkownicy u ON p.user_id = u.id
            ORDER BY 
                p.create_time DESC
        ";
        
        $stmt = $connect->prepare($query);
        $stmt->execute();
        $wpisy = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $wpisy[] = new self(
                $row['id'], 
                $row['user_id'], 
                $row['tytul'], 
                $row['tresc'], 
                $row['create_time'], 
                $row['userfoto'],
                $row['username'] 
            );
        }
        
        return $wpisy;
    }

    public function wyswietl() {
        include 'post_tmp.php';
    }
}

$host = 'db'; 
$dbname = 'forum'; 
$user = 'root'; 
$password = 'root'; 

try {
    
    $connect = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);
    $connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    
    $wpisy = Wpis::pobierzWpisy($connect);

   
    foreach ($wpisy as $wpis) {
        $wpis->wyswietl();
    }
} catch (PDOException $e) {
    echo 'Błąd z połączeniem: ' . $e->getMessage();
}
?>



               

        </div>

        </section>
    </main>
    <?php
    include 'footer.html';
    ?>
    <script>
        $(document).ready(function() {
    $('#input_serch').on('input', function() {
        // Pobieramy tekst z input
        var searchTerm = $(this).val().toLowerCase();

        // Przechodzimy przez wszystkie wpisy
        $('.wpis').each(function() {
            var content = $(this).text().toLowerCase();

            // Sprawdzamy, czy tekst z input jest w treści wpisu
            if (content.includes(searchTerm)) {
                $(this).show(); // Wyświetlamy wpis
            } else {
                $(this).hide(); // Ukrywamy wpis
            }
        });
    });
});
    function Show()
    {
        document.addEventListener("DOMContentLoaded", function() {
    document.querySelector(".toggle-button").addEventListener("click", function() {
        let element = document.querySelector(".coment_container");

        if (window.getComputedStyle(element).display === "none") {
            element.style.display = "flex";
        } else {
            element.style.display = "none";
        }
    });
});
    }


        document.querySelector('.loading_screen').style.display = 'none';
    </script>
</body>
</html>
