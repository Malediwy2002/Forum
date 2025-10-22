<?php
session_start();
require_once 'config.php';

if (isset($_POST['user']) && !empty($_POST['user']) && 
    isset($_POST['mail']) && !empty($_POST['mail']) && 
    isset($_POST['psw']) && !empty($_POST['psw'])) 
{
    $user = $_POST['user'];
    $mail = $_POST['mail'];
    $psw = $_POST['psw'];

    // Połączenie z bazą danych
    $connect = new PDO('mysql:host=db;dbname=forum', 'root', 'root');
    
    // Sprawdzanie duplikatów użytkownika i emaila
    $query_check = "SELECT user,email FROM uzytkownicy WHERE user = :user OR email = :email";
    $stmt_check = $connect->prepare($query_check);
    $stmt_check->execute([':user' => $user, ':email' => $mail]);

    if ($stmt_check->rowCount() > 0) {
        $_SESSION['error_dup'] = TRUE;
        header('Location: ' . BASE_URL . 'regi_form.php');
        exit(); // Dodaj exit po header, aby zatrzymać dalsze wykonywanie skryptu
    } else {
        if (strlen($psw) >= 8 && strlen($psw) <= 20) {
            $psw_hash = password_hash($psw, PASSWORD_DEFAULT);
            
            // Wczytanie domyślnego zdjęcia
            $defaultImagePath = __DIR__ . '/../userfoto/default.jpg';
            $defaultImage = file_get_contents($defaultImagePath);
            
            // Przygotowanie zapytania do wstawienia danych
            $stmt = $connect->prepare("INSERT INTO uzytkownicy (user, email, pass, userfoto) VALUES (?, ?, ?, ?)");
            $stmt->execute([$user, $mail, $psw_hash, $defaultImage]);

            header('Location: ' . BASE_URL . 'index.php');
            exit(); // Dodaj exit po header, aby zatrzymać dalsze wykonywanie skryptu
        } else {
            $_SESSION['psw_leng'] = TRUE;
            header('Location: ' . BASE_URL . 'regi_form.php');
            exit(); // Dodaj exit po header, aby zatrzymać dalsze wykonywanie skryptu
        }
    }
} else {
    $_SESSION['error'] = TRUE;
    header('Location: ' . BASE_URL . 'regi_form.php');
    exit(); // Dodaj exit po header, aby zatrzymać dalsze wykonywanie skryptu
}
