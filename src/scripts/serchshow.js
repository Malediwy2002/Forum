document.addEventListener('DOMContentLoaded', () => {
    const searchDiv = document.getElementById('div_serch');
    const toggleButton = document.getElementById('hide_serch');
    const searchTrigger = document.getElementById('li_serch'); // Przycisk wywołujący

    // Upewnij się, że searchDiv nie jest null
    if (searchDiv) {
        // Dodaj nasłuchiwacz zdarzeń do przycisku wywołującego
        searchTrigger.addEventListener('click', () => {
            console.log('Szukaj kliknięty'); // Loguj kliknięcie
            toggleSearchDiv(); // Wywołaj funkcję pokazującą/ukrywającą
        });

        // Dodaj nasłuchiwacz zdarzeń do przycisku chowania
        toggleButton.addEventListener('click', () => {
            console.log('Ukryj przycisk kliknięty'); // Loguj kliknięcie
            toggleSearchDiv(); // Wywołaj tę samą funkcję
        });
    } else {
        console.error('Nie znaleziono elementu searchDiv');
    }

    // Funkcja do pokazania lub ukrycia div_serch
    function toggleSearchDiv() {
        console.log('toggleSearchDiv() wywołana'); // Loguj wywołanie funkcji

        if (searchDiv.classList.contains('show')) {
            console.log('Usuwam klasę show'); // Loguj, gdy usuwasz klasę
            searchDiv.classList.remove('show');
            setTimeout(() => {
                searchDiv.style.display = 'none'; // Ukryj element
                console.log('Ustawiam display na none'); // Loguj zmiany w stylu
            }, 300); // Czas, który odpowiada czasowi animacji
        } else {
            console.log('Dodaję klasę show'); // Loguj, gdy dodajesz klasę
            searchDiv.style.display = 'grid'; // Ustawia na grid przed dodaniem klasy
            setTimeout(() => {
                searchDiv.classList.add('show');
                console.log('Element wjeżdża do widoku'); // Loguj, gdy element wjeżdża
            }, 10); // Krótki timeout, aby umożliwić przejście
        }
    }
});
