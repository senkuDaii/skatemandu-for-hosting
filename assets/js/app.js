// Core frontend interactions for Skatemandu

const LANG_KEY = 'skatemandu_lang';

function setLanguage(lang) {
    document.documentElement.setAttribute('data-lang', lang);
    localStorage.setItem(LANG_KEY, lang);

    document.querySelectorAll('[data-i18n]').forEach((el) => {
        const key = el.getAttribute('data-i18n');
        const text = translations[lang]?.[key];
        if (text) el.textContent = text;
    });

    document.querySelectorAll('[data-i18n-html]').forEach((el) => {
        const key = el.getAttribute('data-i18n-html');
        const html = translations[lang]?.[key];
        if (html) el.innerHTML = html;
    });

    document.querySelectorAll('[data-lang-toggle]').forEach((btn) => {
        btn.classList.toggle('is-active', btn.dataset.langToggle === lang);
    });
}

const translations = {
    en: {
        'hero.title': 'Skatemandu – Kathmandu on Wheels',
        'hero.subtitle': 'Curated skateboards, decks, trucks and streetwear, delivered across Nepal with NPR pricing and local support.',
    },
    ne: {
        'hero.title': 'Skatemandu – स्केटबोर्डिङ काठमाडौं',
        'hero.subtitle': 'नेपालभर डेलिभरी सहित स्केटबोर्ड, डेक, ट्रक र स्ट्रीटवेयर, सबै नेपाली मूल्य (रु) मा।',
    },
};

function formatNpr(amount) {
    return `रु ${amount.toLocaleString('en-NP')}`;
}

window.addEventListener('DOMContentLoaded', () => {
    const stored = localStorage.getItem(LANG_KEY) || 'en';
    setLanguage(stored);

    document.querySelectorAll('[data-lang-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => setLanguage(btn.dataset.langToggle));
    });

    document.querySelectorAll('[data-npr]').forEach((el) => {
        const raw = Number(el.dataset.npr || '0');
        if (!Number.isNaN(raw)) {
            el.textContent = formatNpr(raw);
        }
    });

    // Cart drawer functionality
    const cartDrawerToggle = document.getElementById('cart-drawer-toggle');
    const cartDrawer = document.getElementById('cart-drawer');
    const cartDrawerClose = document.getElementById('cart-drawer-close');
    const cartDrawerOverlay = document.getElementById('cart-drawer-overlay');

    function openCartDrawer() {
        cartDrawer.classList.add('open');
        cartDrawerOverlay.classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function closeCartDrawer() {
        cartDrawer.classList.remove('open');
        cartDrawerOverlay.classList.remove('open');
        document.body.style.overflow = '';
    }

    if (cartDrawerToggle) {
        cartDrawerToggle.addEventListener('click', (e) => {
            e.preventDefault();
            openCartDrawer();
        });
    }

    if (cartDrawerClose) {
        cartDrawerClose.addEventListener('click', closeCartDrawer);
    }

    if (cartDrawerOverlay) {
        cartDrawerOverlay.addEventListener('click', closeCartDrawer);
    }

    // Close drawer on Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && cartDrawer.classList.contains('open')) {
            closeCartDrawer();
        }
    });
});
