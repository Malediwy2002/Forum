<?php
session_start();
unset($_SESSION['userfoto']);
require_once 'config.php';

if (isset($_POST['user']) && !empty($_POST['user']) && isset($_POST['psw']) && !empty($_POST['psw'])) {
    try {
        
        $connect = new PDO('mysql:host=db;dbname=forum', 'root', 'root');
        $connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $connect->prepare("SELECT * FROM uzytkownicy WHERE user = :user");
        $stmt->bindParam(':user', $_POST['user']);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($_POST['psw'], $user['pass'])) {
            $_SESSION['sesja'] = TRUE;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['user'];
            $_SESSION['email'] = $user['email'];
            $_SESSION["psw"] = $_POST['psw'];
            $_SESSION['userfoto'] = $user['userfoto']; 

            header('Location: ' . BASE_URL . 'main.php');
            exit();
        } else {
            $_SESSION['error'] = TRUE;
            header('Location: ' . BASE_URL . 'index.php');
            exit();
        }
    } catch (PDOException $e) {
        $_SESSION['error'] = TRUE;
        echo 'Błąd z połączeniem, błąd numer: ' . $e->getCode();
        echo '<p><a href="index.php">Powrót na Stronę główną</a></p>';
        session_destroy();
        exit();
    }
} else {
    $_SESSION['error'] = TRUE;
    header('Location: ' . BASE_URL . 'index.php');
    exit();
}
?>
