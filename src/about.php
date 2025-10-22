<?php
session_start();
{
    if(isset($_SESSION['sesja']) && !empty($_SESSION['sesja']))
    {
        if(isset($_SESSION['user']) && !empty($_SESSION['user']))
        $user = $_SESSION['user'];
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/main.css" type="text/css">
    <script src="scripts/showab.js"></script>
    <link rel="stylesheet" href="style/about.css" type="text/css">
    <title>NaszeForum</title>
</head>
<body>
    <?php 
        include 'main_header.php';
    ?>
    
    <main>
        <div id="conatainer-abt">
        <div id="top_but">
                <button id="scroll-to-latest" onclick="ScrolUp('#conatainer-abt'))"><i class="icon-up"></i></button>
            </div>
            <section id="frst">
                <article class="frst_art">
                <div class="header">KIM JESTEŚMY ?</div>
                <div id="frst_content">
                    <p id="frst_p">Jesteśmy ekipą pasjonatów, dla których yerba mate to coś więcej niż napój – to rytuał, źródło energii i pretekst do długich rozmów przy stole z kartami Magic: The Gathering. Łączymy miłość do yerby z pasją do gier, fantastyki i nerdowskiej kultury.

                    Na naszej stronie znajdziesz nie tylko najlepsze yerby, akcesoria i porady dla początkujących, ale także przestrzeń dla ludzi, którzy tak jak my, cenią sobie kreatywność, strategię i odrobinę magii – zarówno w kubku, jak i w talii kart.

                    Zaparz ulubioną yerbę, złap swoją bąbile i dołącz do naszego świata, gdzie energia płynąca z liści ostrokrzewu inspiruje do niezapomnianych rozgrywek.</p>
                </div>
                </article>
                <article class="frst_art">
                <div class="header">DLECZGO MY ?</div>
                <div id="frst_conlist">
                    <ul class="animowana-lista">
                    <li><p><strong>Miłość do - </strong> Testujemy, wybieramy i polecamy tylko to, co sami uwielbiamy pić.</p></li>
                    <li><p><strong>Nerdowskie klimaty:</strong> MTG, RPG, planszówki – to nasza strefa komfortu. Zupełnie tak jak piwnica, w której gramy, dyskutujemy, żyjemy tym!</p></li>
                    <li><p><strong>Wiedza w kubku:</strong> Podpowiemy, jak wybrać pierwszą yerbę, jak ją parzyć i jak nie zatkać bombili.</p></li>
                    <li><p><strong>Społeczność pasjonatów:</strong> Łączymy ludzi, którzy uwielbiają yerbę i dobrą rozgrywkę.</p></li>
                    </ul>
                </div>
                </article>
            </section>
            <section id="sec">
            <article class="frst_art">
        <div class="header">NASZA SPOŁECZNOŚĆ</div>
        <div id="second_content">
            <p id="second_p">
                Forum o Yerba to więcej niż strona – to społeczność pełna inspiracji i wymiany doświadczeń. 
                Tutaj każdy znajdzie coś dla siebie: od dyskusji o najlepszych smakach yerby, przez poradniki dla początkujących, 
                po zaawansowane kwestie.
            </p>
            <p id="second_p2">
                Wpadnij na nasze forum, dołącz do rozmów, podziel się swoim  przepisem na nietypowe połączenie yerby z dodatkami. 
                Twórz z nami miejsce, gdzie pasje łączą ludzi, a każda sesja przy yerbie staje się początkiem nowej przygody.
            </p>
        </div>
    </article>
    <article class="second_art">
        <div class="header">CO OFERUJEMY?</div>
        <div id="second_conlist">
            <ul class="animowana-lista">
                <li><p><strong>Forum pełne inspiracji:</strong> Dyskusje, porady, recenzje – to tu bije serce naszej społeczności.</p></li>
                <li><p><strong>Odkrywaj świat yerby:</strong> Poznaj zarówno klasyczne marki, jak i mniej znane mieszanki – pełne unikalnych smaków i aromatów.</p></li>
                <li><p><strong>Dla nowicjuszy i ekspertów:</strong> Bez względu na to, czy dopiero zaczynasz przygodę z yerbą, czy szukasz zaawansowanych porad – znajdziesz tu swoje miejsce.</p></li>
                <li><p><strong>Strefa kreatywności:</strong> Od nietypowych mieszanek yerby po własnoręcznie robione akcesoria – pochwal się swoim talentem!</p></li>
            </ul>
        </div>
    </article>
            </section>
            
        </div>
    </main>
    <?php 
        include 'footer.html';
    ?>
</body>
</html>
