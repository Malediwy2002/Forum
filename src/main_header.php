
<head>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="scripts/scroll.js" type="text/javascript"></script>
    <script src="scripts/header_size.js"></script>
    <link rel="stylesheet" href="style/header_main.css" type="text/css">
    <link rel="stylesheet" href="style/header_main.css" type="text/css">
    <link rel="stylesheet" href="style/css/fontello.css" type="text/css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<Header class="nav">
    <section class="header_section"></section>
    <section class="header_section"> 
        <ul class="main_header_ul top">
        <li><a href="/"><p class="logo"></p></a></li>
        <li><a class="nav_but" href="/">Główna</a></li>
        <li id="li_serch"> Szukaj</li>
        <li><a class="nav_but" href="kontakt.php">Kontakt</a></li>
        <li><a class="nav_but" href="about.php">O nas...</a></li>
        </ul>   
    </section>
    <section class="menu header_section">
        <ul class="main_header_ul">
            <li><a href="coto.php">co to?</a></li>
            <li><a>Gatunki</a></li>
            <li><a>Akcesiria</a></li>
            <li><a href="wpisy.php">Moje Wpisy</a></li>
        </ul>
    </section>  
     
    
    <section class="header_section right">
            <?php
              
            if( isset($_SESSION['sesja']) && !empty($_SESSION['sesja']))
           {$username = $_SESSION['username']; 
            echo '<p><a href="account.php"><i class="icon-user"></i>' . $username . '</a></p>
           <p><a class="but_logout " href="scripts/logout.php">Wyloguj</a></p>';
            }else
            ?>
        </section>
</Header>

