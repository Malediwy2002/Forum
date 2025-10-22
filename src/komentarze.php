<?php
    session_start();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="scripts/scroll.js" type="text/javascript"></script>
    <script src="/scripts/serchshow.js" type="text/javascript"></script>
    
    <link rel="stylesheet" href="style/main.css" type="text/css">
    <link rel="stylesheet" href="style/css/fontello.css" type="text/css">
    <link rel="stylesheet" href="style/css/animation.css" type="text/css">
    <link rel="stylesheet" href="style/coments.css"/>
    <title>NaszeForum</title>
</head>
<body>
<script>
        document.querySelector('.loading_screen').style.display = 'none';
    </script>
    <div class="loading_screen"><div>Ładowanie...<i class="icon-spin5 icon animate-spin"></i></div></div>
    <?php include('main_header.php') ?>
    <main>
    <section class="center-container"> 
    <div id="container">
<?php

$host = 'db'; 
$dbname = 'forum'; 
$user = 'root'; 
$password = 'root'; 

         try {
            $connect = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);
            $connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
            
            $komentarze = Komentarz::PobierzKomentarze($connect);
        
           
            
            $komentarze = Komentarz::PobierzKomentarze($connect);
    
    
    $komentarz = new Komentarz(0, '', '', ''); 
    
    $komentarz->Wyświetl($komentarze);
            
        } catch (PDOException $e) {
            echo 'Błąd z połączeniem: ' . $e->getMessage();
        }
        ?>
        </div>
        </section>
    </main>
    <?php include('footer.html') ?>
    
    <script> document.querySelector('.loading_screen').style.display = 'none';</script>
    <?php
    class Komentarz
    {
        private $id;
        private $autor;
        private $date;
        private $tresc;

        public function __construct($id, $autor, $date, $tresc) {
            $this->id = $id;
            $this->autor = $autor;
            $this->date = $date;
            $this->tresc = $tresc;
        }

        public function getID() {
            return $this->id;
        }

        public function getAutor() {
            return $this->autor;
        }

        public function getData() {
            return $this->date;
        }

        public function getTresc() {
            return $this->tresc;
        }

        public static function PobierzKomentarze($connect)
        {
            $query = "
            SELECT 
            k.id,
            k.autor_id,
            k.post_id,
            k.create_time,
            k.tresc
            FROM `Komentarze` k
            LEFT JOIN `Posty` p ON k.post_id = p.id 
            WHERE k.post_id = :post_id ";

            $stmt = $connect->prepare($query);
            $stmt->bindParam(':post_id', $_POST['post_id']);
            $stmt->execute();
            $komentarze = [];


            while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

                $komentarze[] = new self (
                $row['id'], 
                $row['autor_id'],  
                $row['create_time'], 
                $row['tresc'], 
                );
                
            }

            return $komentarze;
        }

        public static function Wyświetl(array $komentarze) {
            if (isset($_POST['foto_user']) && 
                isset($_POST['username']) && 
                isset($_POST['data']) && 
                isset($_POST['tytul']) && 
                isset($_POST['tresc'])
                ) {
                    $foto_user = $_POST['foto_user'];
                    $username = $_POST['username'];
                    $data = $_POST['data'];
                    $tytul = $_POST['tytul'];
                    $tresc = $_POST['tresc'];
                }
            
            ?>
            <article class="wpis">
                <div class="wpis_nagłówek">
                <p class="foto_user"><?php echo '<img src="data:image/jpeg;base64,' . $foto_user. '" class="foto_user">';?></p>
                    <div class="wpis_user"><?php echo  $_POST['username'] ?></div>
                    <div class="wpis_data"><?php echo $_POST['data'] ?></div>
                </div>
                <div class="wpis_tresc">
                    <h4 class="hed"><?php echo $tytul ?></h4>
                    <p class="tresc"><?php echo $tresc ?></p>
                    <div class="inlne">
                        <p><i class="icon-comment icon"></i>1</p>
                        <section class="coment_container">
                        <article class="coment">
                                <div class="com_l"><?php echo '<img src="data:image/jpeg;base64,' . base64_encode($_SESSION['userfoto']). '" class="foto_user">';?></div>
                                <div class="com_p" style="width: 100%;">
                                    <div><p><?php echo $username; ?></p><p>dziśaj</p></div>
                                    <div><form action="#" method="post">
                                        <textarea name="text" id="" placeholder="Napisz komentarz..."></textarea>
                                        <button type="submit" ><i class="icon-paper-plane "></i></button>
                                    </form></div>
                                </div>
                            </article>
                        <?php foreach($komentarze as $com) { ?>
                            <article class="coment">
                                <div class="com_l"><img class="foto_user" src="userfoto/default.jpg" alt=""></div>
                                <div class="com_p">
                                    <div><p><?php echo htmlspecialchars($com->getAutor()); ?></p><p><?php echo htmlspecialchars($com->getData()); ?></p></div>
                                    <div><?php echo htmlspecialchars($com->getTresc())?></div>
                                </div>
                            </article>
                            <?php } ?>
                        </section>
                    </div>
                </div>
            </article>
            <?php

            if(isset($_POST['test']))
            {
                header('Location:main.php');
            }

        }
    }
?>
</body>
</html>
