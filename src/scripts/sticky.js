document.addEventListener('DOMContentLoaded', () => {
    let hasScrolledDown = false;
    let nav = document.querySelector('.nav');
    let menu = document.querySelector('.menu');
  
    // Sprawdzenie, czy elementy nav i menu zostały znalezione
    if (!nav) {
        console.error('Nie znaleziono elementu .nav');
    }
  
    if (!menu) {
        console.error('Nie znaleziono elementu .menu');
    }
  
    if (!nav && !menu) {
        return; // Zatrzymaj dalsze wykonywanie skryptu, jeśli nie znaleziono ani nav, ani menu
    }
  
    window.addEventListener('scroll', () => {
        // Sprawdź pozycję przewinięcia
        if (!hasScrolledDown && window.scrollY > 1) {
            hasScrolledDown = true;
            
            // Dodaj klasę nav_sticky do nav, jeśli istnieje
            if (nav) nav.classList.add('nav_sticky');
            
            // Dodaj klasę nav_sticky do menu, jeśli istnieje
            if (menu) menu.classList.add('nav_sticky');
            
        } else if (hasScrolledDown && window.scrollY === 0) {
            hasScrolledDown = false;
            
            // Usuń klasę sticky z nav, jeśli istnieje
            if (nav) {
                nav.classList.remove('nav_sticky');
                console.log('Usunięto klasę nav_sticky z nav');
            }
            
            // Usuń klasę nav_sticky z menu, jeśli istnieje
            if (menu) {
                menu.classList.remove('nav_nav_sticky');
                console.log('Usunięto klasę nav_sticky z menu');
            }
        }
    });
  });
  