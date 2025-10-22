document.addEventListener("DOMContentLoaded", () => {
    if (window.innerWidth <= 500) {
console.log("To jest wersja mobilna");
} else {
console.log("To jest wersja desktopowa");
}
// Wybieramy wszystkie elementy <li> z listy
const listaItems = document.querySelectorAll(".animowana-lista li");

// Funkcja do obsługi wykrycia, kiedy element jest widoczny
const observer = new IntersectionObserver((entries, observer) => {
entries.forEach(entry => {
if (entry.isIntersecting) {  // Jeśli element jest widoczny
entry.target.classList.add("active");  // Dodajemy klasę aktywną
observer.unobserve(entry.target);  // Przestajemy obserwować ten element, gdy jest widoczny
}
});
}, {
threshold: 0.8 // Element musi być w co najmniej 50% widoczny, aby uruchomić animację
});

// Obserwujemy każdy element <li>
listaItems.forEach(item => {
observer.observe(item);
});
});
