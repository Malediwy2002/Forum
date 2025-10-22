window.addEventListener('load', function() {
    // Pobranie ul z środkowej sekcji nagłówka
    const centerUl = document.querySelector('.top');

    // Pobranie elementu menu
    const menu = document.querySelector('.menu');

    // Ustawienie szerokości menu na szerokość ul w środkowej sekcji
    if (centerUl && menu) {
        const ulWidth = centerUl.offsetWidth;
        menu.style.width = `${ulWidth}px`;
    }
});

window.addEventListener('resize', function() {
    // Pobranie ul z środkowej sekcji nagłówka
    const centerUl = document.querySelector('.top');

    // Pobranie elementu menu
    const menu = document.querySelector('.menu');

    // Ustawienie szerokości menu na szerokość ul w środkowej sekcji
    if (centerUl && menu) {
        const ulWidth = centerUl.offsetWidth;
        menu.style.width = `${ulWidth}px`;
    }
});
