<?php
session_start();
{
    if(isset($_SESSION['sesja']) && !empty($_SESSION['sesja']))
    {
        if(isset($_SESSION['user']) && !empty($_SESSION['user']))
        $user = $_SESSION['user'];
        $userfoto = $_SESSION['userfoto'];
        $psw = $_SESSION['psw'];
        $user_id = $_SESSION['user_id'];
    }
    else
    {
        header('Location: index.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/main.css" >
    <link rel="stylesheet" href="style/wpisy_uzy.css">
    <link rel="stylesheet" href="style/css/animation.css" type="text/css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="scripts/scroll.js" type="text/javascript"></script>
    <title>Webstron</title>
</head>
<body>
<script>
        document.querySelector('.loading_screen').style.display = 'flex';
    </script>
    <div class="loading_screen"><div>Ładowanie...<i class="icon-spin5 icon animate-spin"></i></div></div>
    <?php include('main_header.php') ?>
    <main>
        <section class="center-container">
        <div id="top_but"><button id="scroll-to-latest" onclick="ScrolUp('#container')"><i class="icon-up"></i></button></div>
            <div id="container">
                
                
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


    public function getUser() {
        return $this->username;
    }

    public function getFoto() {
        return $this->userfoto;
    }

    public function getTytul() {
        return $this->tytul;
    }

    public function getTresc() {
        return $this->tresc;
    }

    public function getDate() {
        $dateTime = new DateTime($this->create_time);
        return $dateTime->format('j F');
    }
    public function getId() {
        return $this->id;
    }

    public static function pobierzWpisy($connect,$username,$user_id) {
        if($username == 'admin')
        {$query = "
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
        ";}else
        {
            $query = "
            SELECT 
                p.id, 
                p.user_id, 
                p.tytul, 
                p.tresc, 
                p.create_time,
                u.userfoto,
                u.user,
                u.user AS username  
            FROM 
                Posty p
            LEFT JOIN 
                uzytkownicy u ON p.user_id = u.id
            WHERE p.user_id = $user_id
            ORDER BY 
                p.create_time DESC
        ";
        }
        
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
        include 'usun_wpis_tmp.php';
    }
}

$host = 'db'; 
$dbname = 'forum'; 
$user = 'root'; 
$password = 'root'; 

try {
    // Utworzenie połączenia
    $connect = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);
    $connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Pobierz wpisy
    $wpisy = Wpis::pobierzWpisy($connect,$username,$user_id);

    // Wyświetl posty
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
    <?php include('footer.html') ?>
    <script>
        document.querySelector('.loading_screen').style.display = 'none';
    </script>
</body>
</html>
