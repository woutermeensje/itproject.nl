const header = document.querySelector('[data-header]');
const toggle = header?.querySelector('[aria-controls="mobiel-menu"]');
const menu = document.getElementById('mobiel-menu');

if (header && toggle && menu) {
    const updateHeader = () => header.classList.toggle('is-scrolled', window.scrollY > 8);
    updateHeader();
    window.addEventListener('scroll', updateHeader, { passive: true });

    toggle.addEventListener('click', () => {
        menu.showModal();
        toggle.setAttribute('aria-expanded', 'true');
    });

    menu.addEventListener('click', (event) => {
        if (event.target === menu || event.target.closest('.mobile-menu__close, a')) {
            menu.close();
        }
    });

    // Ook na Escape en het wisselen van schermformaat blijft de menuknop in de juiste staat.
    menu.addEventListener('close', () => {
        toggle.setAttribute('aria-expanded', 'false');
        menu.querySelectorAll('details[open]').forEach((section) => { section.open = false; });
        menu.querySelector('.mobile-menu__panel').scrollTop = 0;
    });
    window.matchMedia('(min-width: 1181px)').addEventListener('change', (event) => {
        if (event.matches && menu.open) menu.close();
    });
}

// Formulier maar één keer versturen: de knop gaat uit na de eerste klik (geen dubbele aanvragen).
document.querySelectorAll('form[data-submit-once]').forEach((form) => {
    form.addEventListener('submit', () => {
        form.querySelectorAll('button[type="submit"]').forEach((button) => {
            button.disabled = true;
        });
    });
});
// Via de terugknop toont de browser soms de oude pagina: dan de knop weer aanzetten.
window.addEventListener('pageshow', () => {
    document.querySelectorAll('form[data-submit-once] button[type="submit"]').forEach((button) => {
        button.disabled = false;
    });
});
