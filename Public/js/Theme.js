(() => {
    'use strict';

    const themeConfig = {
        dark: {
            default: ['bg-dark', 'text-white'],
            grey: ['bg-secondary', 'text-white'],
            special: {
                'list-group-item': ['bg-dark', 'text-white', 'border-start', 'border-end'],
            }
        },
        light: {
            default: ['bg-light', 'text-dark'],
            special: {
                'list-group-item': ['bg-light', 'text-dark', 'border-top', 'border-bottom'],
            }
        }
    };

    const getStoredTheme = () => localStorage.getItem('theme');
    const setStoredTheme = theme => localStorage.setItem('theme', theme);

    const removeAllThemeClasses = element => {
        const allThemeClasses = [
            ...Object.values(themeConfig.dark.default),
            ...Object.values(themeConfig.light.default),
            ...Object.values(themeConfig.dark.grey || []),
            'bg-white'
        ];
        element.classList.remove(...allThemeClasses);
    };

    const applyThemeToElement = (element, theme) => {
        removeAllThemeClasses(element);
        if (element.classList.contains('ChangeThemeToGrey') && theme === 'dark') {
            element.classList.add(...themeConfig.dark.grey);
        } else {
            const specialClasses = themeConfig[theme].special?.[Array.from(element.classList).find(cls => themeConfig[theme].special?.[cls])];
            element.classList.add(...(specialClasses || themeConfig[theme].default));
        }
    };

    const applyTheme = theme => {
        const selector = '.ChangeThemeToDark, .ChangeThemeToGrey, .card-body.p-0, .table-responsive.p-0.pe-3.m-0.bg-white.rounded-3, .title-width.fs-5, .hour-cell.fs-5, .btn.btn-white.fs-3.material-symbols-outlined.p-0, .list-group-item, .apexcharts-legend.apexcharts-align-center.apx-legend-position-left, .lesson-cell.p-1, .apexcharts-text.apexcharts-yaxis-label';
        document.querySelectorAll(selector).forEach(element => applyThemeToElement(element, theme));
    };

    const setTheme = theme => {
        const effectiveTheme = theme === 'auto'
            ? (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light')
            : theme;

        document.documentElement.setAttribute('data-bs-theme', effectiveTheme);
        applyTheme(effectiveTheme);
        setStoredTheme(theme);
    };

    const showActiveTheme = (theme, focus = false) => {
        const themeSwitcher = document.querySelector('#bd-theme');
        if (!themeSwitcher) return;

        const themeSwitcherText = document.querySelector('#bd-theme-text');
        const activeThemeIcon = document.querySelector('.theme-icon-active use');
        const btnToActive = document.querySelector(`[data-bs-theme-value="${theme}"]`);
        if (!btnToActive) return;

        const svgOfActiveBtn = btnToActive.querySelector('svg use').getAttribute('href');

        document.querySelectorAll('[data-bs-theme-value]').forEach(element => {
            element.classList.remove('active');
            element.setAttribute('aria-pressed', 'false');
        });

        btnToActive.classList.add('active');
        btnToActive.setAttribute('aria-pressed', 'true');
        activeThemeIcon.setAttribute('href', svgOfActiveBtn);
        themeSwitcher.setAttribute('aria-label', `${themeSwitcherText.textContent} (${btnToActive.dataset.bsThemeValue})`);

        if (focus) themeSwitcher.focus();
    };

    document.addEventListener('DOMContentLoaded', () => {
        const storedTheme = getStoredTheme();
        if (storedTheme) {
            setTheme(storedTheme);
            showActiveTheme(storedTheme);
        } else {
            const defaultTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            setTheme(defaultTheme);
            showActiveTheme(defaultTheme);
        }

        document.querySelectorAll('[data-bs-theme-value]').forEach(toggle => {
            toggle.addEventListener('click', () => {
                const theme = toggle.getAttribute('data-bs-theme-value');
                setTheme(theme);
                showActiveTheme(theme, true);
            });
        });
    });

    window.setTheme = setTheme;
})();