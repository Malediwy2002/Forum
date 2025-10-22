$(document).ready(function() {
    function updatePostCount() {
        let count = $('.wpis').length; 
        $('#post-counter').text(count); 
        return count; // Zwracamy liczbę postów
    }

    //Podświetlanie n-tego posta

    function highlightRandomPost(postCount) {
       let randc = Math.floor(Math.random() * (postCount+1)); 
       let postNumber = randc + 1;
        console.log(postNumber);

        let count = 0;
        let maxCount = 5;

        let interval = setInterval(function() {
            if (count < maxCount) {
                $('.wpis:nth-child(' + postNumber + ')').css({
                    'background-color': '#fffae6',
                    'box-shadow': '0 4px 40px 28px rgba(149, 78, 175, 0.5)',
                    'transition': 'background-color 1s ease, box-shadow 1s ease'
                }).delay(2000).queue(function(next) {
                    $(this).css({
                        'background-color': '',
                        'box-shadow': ''
                    });
                    console.log("Mamy to!");
                    count++;
                    next();
                });
            } else {
                clearInterval(interval);
            }
        }, 4000); 
    }

    let postCount = updatePostCount(); // Aktualizacja liczby postów
    highlightRandomPost(postCount); // Wywołanie funkcji podświetlającej z losowym numerem postu
});
