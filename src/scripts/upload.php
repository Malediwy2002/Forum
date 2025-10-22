<?php
session_start();

if ($_POST['submit'] === 'Prześlij zdjęcie') {
    if (isset($_FILES['file']) && $_FILES['file']['error'] == UPLOAD_ERR_OK) {
        $file = $_FILES['file'];

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
        $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (in_array($fileExtension, $allowedExtensions)) {
            $fileContent = @file_get_contents($file['tmp_name']); // Wyciszenie błędów

            try {
                $connect = @new PDO('mysql:host=db;dbname=forum', 'root', 'root'); // Wyciszenie błędów
                $connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                $stmt = $connect->prepare("UPDATE uzytkownicy SET userfoto = :userfoto WHERE id = :id");
                $stmt->bindParam(':userfoto', $fileContent);
                $stmt->bindParam(':id', $_SESSION['user_id']);
                $stmt->execute();

                if (isset($_SESSION['user_id'])) {
                    $user_id = $_SESSION['user_id'];
                    $stmt = $connect->prepare("SELECT userfoto FROM uzytkownicy WHERE id = :id");
                    $stmt->bindParam(':id', $user_id);
                    $stmt->execute();
                    $userfoto = $stmt->fetchColumn();
                    $_SESSION['userfoto'] = $userfoto;
                }
            } catch (PDOException $e) {
                // Obsługuje błędy połączenia
            }
        } else {
            echo "Nieobsługiwany typ pliku. Proszę przesłać plik JPEG, PNG lub GIF.";
        }
    } else {
        echo "Wystąpił błąd podczas przesyłania pliku.";
    }
} elseif ($_POST['submit'] === 'Zmień') {
    $psw1 = @$_POST['psw1']; // Wyciszenie błędów
    $psw2 = @$_POST['psw2']; // Wyciszenie błędów

    if ($psw1 == $psw2) {
        $psw_hash = password_hash($psw1, PASSWORD_DEFAULT);
        try {
            $connect = @new PDO('mysql:host=db;dbname=forum', 'root', 'root'); 
            $connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $connect->prepare("UPDATE uzytkownicy SET pass = :pass WHERE id = :id");
            $stmt->bindParam(':pass', $psw_hash);
            $stmt->bindParam(':id', $_SESSION['user_id']);
            $stmt->execute();
        } catch (PDOException $e) {
            // Obsługuje błędy połączenia
        }
    } else {
        echo 'Idiota error 2174 noIdenticalPasswords';
    }
} else 
if($_POST['submit'] === 'Opublikuj'){

}else{
    echo 'Nie ma nic';
}

if (isset($e)) {
    $_SESSION['e'] = $e;
}
if(($_POST['submit'] === 'Zmień') || ($_POST['submit'] === 'Prześlij zdjęcie'))
{$sub = $_POST['submit'];
include_once("../rezoult.php");}
else{
    
        $tytul = $_POST['tytul'];
        $tresc = $_POST['tresc'];
    try{
        $connect = @new PDO('mysql:host=db;dbname=forum', 'root', 'root'); 
        $connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $connect->prepare("INSERT INTO Posty (`user_id`,`tytul`,`tresc`) VALUE(:id,:tytul,:tresc) ");
            $stmt->bindParam(':tytul', $tytul);
            $stmt->bindParam(':tresc', $tresc);
            $stmt->bindParam(':id', $_SESSION['user_id']);
            $stmt->execute();

    }catch (PDOException $e)
        {
            echo 'coś tam chyba'.$e->getCode;
        }
    
    header("Location: ../main.php");
    exit;}
?>
