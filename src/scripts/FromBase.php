 <?php
 try {
        
        $connect = new PDO('mysql:host=db;dbname=forum', 'root', 'root');
        $connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $connect->prepare("SELECT * FROM uzytkownicy");
        $stmt->execute();
        $user = $stmt->fetchAll(PDO::FETCH_ASSOC);

        
    } catch (PDOException $e) {
        echo 'Błąd z połączeniem, błąd numer: ' . $e->getCode();
        exit();
    }

    echo "<h2>Wszystkie wartośći z Tabeli uzytkownicy</h2>";

    foreach($user as $u) {
       echo htmlspecialchars($u['id']) . ";" . htmlspecialchars($u['user']) . ";" . htmlspecialchars($u['email']) . ";" . htmlspecialchars($u['pass']) ;
    } 


    try {
        
        $connect = new PDO('mysql:host=db;dbname=forum', 'root', 'root');
        $connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $connect->prepare("SELECT * FROM Posty");
        $stmt->execute();
        $post = $stmt->fetchAll(PDO::FETCH_ASSOC);

        
    } catch (PDOException $e) {
        echo 'Błąd z połączeniem, błąd numer: ' . $e->getCode();
        exit();
    }
    echo "<h2>Wszystkie wartośći z Tabeli posty</h2>";

    foreach($post as $p) {
       echo htmlspecialchars($p['id']) . ";" . htmlspecialchars($p['user_id']) . ";" . htmlspecialchars($p['create_time']) . ";" . htmlspecialchars($p['tytul']) . ";" . htmlspecialchars($p['tresc']);
    } 
?>
