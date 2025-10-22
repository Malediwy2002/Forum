function reload(but, con, fileWithSelector) {
    $(but).click(function() {
        if (fileWithSelector.includes(' ')) {
            // Jeśli jest selektor, załaduj określony fragment
            const [file, selector] = fileWithSelector.split(' ');
            $(con).load(file + ' ' + selector);
        } else {
            // Jeśli brak selektora, załaduj cały plik
            $(con).load(fileWithSelector);
        }
    });
}
