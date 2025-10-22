document.addEventListener('DOMContentLoaded', function () {
    function showPopup() {
        alert("Dziękujemy za przesłanie formularza! Oczywiście i tak nie przeczytamy");
        return true; 
    }

    const images = [
        '../img/backgorund1.JPG',
        '../img/backgorund2.JPG',
        '../img/backgorund3.JPG',
        '../img/backgorund4.JPG',
        '../img/backgorund5.JPG'
    ];

    let currentImageIndex = 0;
    const mainElement = document.querySelector('main');

    function changeBackground() {
        if (mainElement) {
            mainElement.style.backgroundImage = `url('${images[currentImageIndex]}')`;
            currentImageIndex = (currentImageIndex + 1) % images.length;
        } else {
            console.error("Element <main> nie został znaleziony.");
        }
    }

    setInterval(changeBackground, 5000);
    changeBackground();

    function conf_on() {
        const confWin = document.querySelector('#conf_win');
        if (confWin) confWin.style.display = "flex";
    }

    function conf_off() {
        const confWin = document.querySelector('#conf_win');
        if (confWin) confWin.style.display = "none";
    }

    console.log(images);
    images.forEach(image => {
        console.log(`Sprawdzam obraz: ${image}`);
        let img = new Image();
        img.src = image;
        img.onload = () => console.log(`Załadowano obraz: ${image}`);
        img.onerror = () => console.error(`Błąd ładowania obrazu: ${image}`);
    });
});
