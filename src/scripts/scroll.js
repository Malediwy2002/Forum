function ScrolUp(selector) {
    // Przewijanie do podanego selektora
    $('html, body').animate({
        scrollTop: $(selector).offset().top
    }, 1000); 
}

// Nasłuchiwanie do chowania przycisku 
$(window).on('scroll', function() {
    if ($(this).scrollTop() > 100) {
        $('#top_but').fadeIn(); 
    } else {
        $('#top_but').fadeOut(); 
    }
});

// Funkcja do przewijania na górę
function scrollToTop() {
    $('html, body').animate({
        scrollTop: 0 // Przewijanie na górę
    }, 1000);
}

// Inicjalizacja przycisku "Na górę" - dodanie event listenera
$(document).ready(function() {
    $('#top_but button').on('click', function() {
        scrollToTop();
    });
});
