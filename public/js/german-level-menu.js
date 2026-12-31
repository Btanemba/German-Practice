document.addEventListener('click', function (event) {
    document.querySelectorAll('.german-level-menu[open]').forEach(function (menu) {
        if (!menu.contains(event.target)) {
            menu.open = false;
        }
    });
});

document.addEventListener('keydown', function (event) {
    if (event.key !== 'Escape') {
        return;
    }

    document.querySelectorAll('.german-level-menu[open]').forEach(function (menu) {
        menu.open = false;
        menu.querySelector('summary').focus();
    });
});
