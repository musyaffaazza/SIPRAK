import './bootstrap';
import { initCustomSelects } from './custom-select';

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initCustomSelects);
} else {
    initCustomSelects();
}

const themeKey = 'siprak-theme';

function applyTheme(theme) {
    document.documentElement.dataset.theme = theme;
    document.documentElement.style.colorScheme = theme;
    document.querySelectorAll('.theme-toggle span').forEach((icon) => {
        icon.textContent = theme === 'dark' ? '☀' : '☾';
    });
}

const savedTheme = localStorage.getItem(themeKey);
applyTheme(savedTheme || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'));

window.toggleTheme = () => {
    const nextTheme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
    localStorage.setItem(themeKey, nextTheme);
    applyTheme(nextTheme);
};

const languageKey = 'siprak-language';
const savedLanguage = localStorage.getItem(languageKey) || 'id';
document.documentElement.lang = savedLanguage;

function updateLanguage(language) {
    localStorage.setItem(languageKey, language);
    document.documentElement.lang = language;
    document.querySelectorAll('[data-language-current]').forEach((label) => {
        label.textContent = language.toUpperCase();
    });
    document.querySelectorAll('[data-language-option]').forEach((option) => {
        option.setAttribute('aria-checked', option.dataset.languageOption === language ? 'true' : 'false');
    });
}

window.toggleLanguageMenu = (event) => {
    event.stopPropagation();
    const menu = event.currentTarget.nextElementSibling;
    document.querySelectorAll('[data-language-menu]').forEach((item) => {
        if (item !== menu) item.hidden = true;
    });
    menu.hidden = !menu.hidden;
};

window.setLanguage = (language) => {
    updateLanguage(language);
    document.querySelectorAll('[data-language-menu]').forEach((menu) => { menu.hidden = true; });
};

document.addEventListener('click', () => {
    document.querySelectorAll('[data-language-menu]').forEach((menu) => { menu.hidden = true; });
});

updateLanguage(savedLanguage);
