document.addEventListener('DOMContentLoaded', () => {
    var dzisiaj = new Date();
    var dzien = dzisiaj.getDate(); 
    let monthIndex = dzisiaj.getMonth(); 

    function getMonthName(monthIndex) {
        const months = [ 
            "Styczeń", "Luty", "Marzec", "Kwiecień", "Maj", "Czerwiec",
            "Lipiec", "Sierpień", "Wrzesień", "Październik", "Listopad", "Grudzień"
        ];

        return months[monthIndex]; 
    }

    let monthName = getMonthName(monthIndex); 

    document.querySelectorAll('.wpis_data').forEach(element => {
        element.innerHTML = dzien + " " + monthName; 
    });
});
