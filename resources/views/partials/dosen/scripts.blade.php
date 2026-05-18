<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ===============================
       DARK MODE TOGGLE
    =============================== */
    window.toggleTheme = function () {
        const html = document.documentElement;

        html.classList.toggle('dark');

        localStorage.setItem(
            'theme',
            html.classList.contains('dark') ? 'dark' : 'light'
        );
    };


    /* ===============================
       AUTO CLOSE ALERT
    =============================== */
    const alerts = document.querySelectorAll('.auto-close-alert');

    alerts.forEach(function(alert) {
        setTimeout(() => {
            alert.classList.add('opacity-0', 'translate-y-2');

            setTimeout(() => {
                alert.remove();
            }, 500);
        }, 3000);
    });


    /* ===============================
       ACTIVE MENU HOVER SOUNDLESS MAGIC
    =============================== */
    const menus = document.querySelectorAll('[data-menu]');

    menus.forEach(function(menu) {
        menu.addEventListener('mouseenter', function () {
            menu.classList.add('scale-[1.02]');
        });

        menu.addEventListener('mouseleave', function () {
            menu.classList.remove('scale-[1.02]');
        });
    });


    /* ===============================
       TOOLTIP SIMPLE
    =============================== */
    const tooltips = document.querySelectorAll('[data-tooltip]');

    tooltips.forEach(function(item) {
        item.addEventListener('mouseenter', function () {
            item.setAttribute('title', item.dataset.tooltip);
        });
    });


    /* ===============================
       CONSOLE BRANDING
    =============================== */
    console.log('%cSIAKAD DOSEN PANEL READY',
        'color:#10b981;font-weight:bold;font-size:14px;'
    );

});
</script>