// Sprawdź, czy kod jest wykonywany, gdy strona jest załadowana
document.addEventListener("DOMContentLoaded", function() {
    // Odwołanie do elementu z id="myList"
    const list = document.getElementById('myList');
    
    // Sprawdzamy, czy element istnieje (może być null, jeśli id jest błędne)
    if (list) {
      // Tworzymy IntersectionObserver
      const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            // Dodajemy klasę "visible", co uruchamia animację
            entry.target.classList.add('visible');
            console.log("Dodaje");
            observer.unobserve(entry.target);  // Po dodaniu klasy przestajemy obserwować
          }else 
          {
              entry.target.classList.remove('visible');
              console.log("Usuwam");
          }
        });
      }, {
        threshold: 0.5  // 50% widoczności
      });
  
      // Rozpoczynamy obserwację
      observer.observe(list);
      console.error("Niby jest'");
    } else {
      entry.target.classList.remove('visible');
    }
  });
