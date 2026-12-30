import './bootstrap';

// Newsbrige front-end behaviour: mobile navigation, search panel,
// and progressive client-side form validation (server validation is authoritative).
document.addEventListener('DOMContentLoaded', () => {
    const menuBtn = document.getElementById('nb-menu-btn');
    const nav = document.getElementById('nb-nav');
    if (menuBtn && nav) {
        menuBtn.addEventListener('click', () => nav.classList.toggle('open'));
    }

    const searchBtn = document.getElementById('nb-search-btn');
    const panel = document.getElementById('nb-search-panel');
    if (searchBtn && panel) {
        searchBtn.addEventListener('click', () => {
            panel.classList.toggle('open');
            if (panel.classList.contains('open')) {
                const input = panel.querySelector('input[name="q"]');
                if (input) input.focus();
            }
        });
    }

    const path = window.location.pathname;
    document.querySelectorAll('.nb-nav a').forEach((link) => {
        const href = link.getAttribute('href');
        if (href && href !== '/' && path.startsWith(href)) link.classList.add('active');
    });

    document.querySelectorAll('form[data-validate]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            let ok = true;
            form.querySelectorAll('[required]').forEach((field) => {
                const value = (field.value || '').trim();
                const bad = !value || (field.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value));
                if (bad) ok = false;
                field.style.borderColor = bad ? '#b42318' : '';
            });
            if (!ok) {
                event.preventDefault();
                const note = form.querySelector('.nb-form-note');
                if (note) note.textContent = 'Please complete the required fields with valid values.';
            }
        });
    });
});
