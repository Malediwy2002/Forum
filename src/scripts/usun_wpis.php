<?php
session_start();
if ($_POST['submit'] === 'usuń')
{
    $post_id = $_POST['post_id'];
    
    $host = 'db'; 
    $dbname = 'forum'; 
    $user = 'root'; 
    $password = 'root';
    
    try {
       
        $connect = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);
        $connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
        $stmt = $connect->prepare("DELETE FROM Posty WHERE id = :post_id");
        $stmt->bindParam(':post_id', $post_id);
        $stmt->execute();
        if ($stmt->rowCount() > 0) {
            $mes_hed = "Udało się wpis został usunięty !";
        } else {
            $mes_hed = "Nie dało się usunąc wpisu!";
        }
    } catch (PDOException $e) {
        echo 'Błąd z połączeniem: ' . $e->getMessage();
    }
    
}else echo 'Nie działa';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NaszeForum</title>
    <link rel="stylesheet" href="../style/main.css" >
    <link rel="stylesheet" href="../style/css/fontello.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../scripts/scroll.js" type="text/javascript"></script>
</head>
<body>
    <main>
        <section class="center-container">
            <section class="Win log_form">
            <h2><?php echo htmlspecialchars((string) $mes_hed)?></h2>
            <a href="../wpisy.php" class="blu_but"><i class="icon-undo"></i>Powrót</a>
            </section>
        </section>
    </main>
</body>
</html>
