document.addEventListener('click', (event) => {
    const menuToggle = event.target.closest('[data-menu-toggle]');
    if (menuToggle) {
        document.querySelector('[data-sidebar]')?.classList.toggle('is-open');
    }

    const fabButton = event.target.closest('[data-fab] > button');
    if (fabButton) {
        event.target.closest('[data-fab]')?.classList.toggle('is-open');
    }
});

document.querySelectorAll('[data-confirm]').forEach((button) => {
    button.addEventListener('click', (event) => {
        if (!confirm(button.dataset.confirm)) {
            event.preventDefault();
        }
    });
});
