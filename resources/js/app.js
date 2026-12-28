// ========================================
// Application Bootstrap
// ========================================

import './bootstrap';


// ========================================
// Shared Modules
// ========================================

import { initIcons } from './modules/icons';
import { initModal } from './modules/modal';


// ========================================
// Date Picker
// ========================================

import flatpickr from 'flatpickr';
import { Arabic } from 'flatpickr/dist/l10n/ar.js';
import 'flatpickr/dist/flatpickr.min.css';


// ========================================
// Dashboard Modules
// ========================================

import { initDashboard } from './modules/dashboard';

import {
    initDashboardCharts,
    updateDashboardChartTheme
} from './modules/dashboard-charts';


// ========================================
// Portfolio Modules
// ========================================

import { initPortfolio } from './modules/portfolio';
import { initProjectFilters } from './modules/projects';
import { initProjectGallery } from './modules/project-gallery';


// ========================================
// Application Theme
// ========================================

function initTheme() {

    const root = document.documentElement;

    const controls = document.querySelectorAll(
        '[data-theme-control]'
    );

    const systemTheme = window.matchMedia(
        '(prefers-color-scheme: dark)'
    );

    const validThemes = [
        'light',
        'dark',
        'system'
    ];

    function applyTheme(preference, persist = true) {

        if (!validThemes.includes(preference)) {
            preference = 'dark';
        }

        const previousTheme = root.dataset.theme;

        const resolvedTheme = preference === 'system'
            ? (systemTheme.matches ? 'dark' : 'light')
            : preference;

        // Update application theme.

        root.dataset.theme = resolvedTheme;
        root.dataset.themePreference = preference;

        // Synchronize dashboard theme.

        const dashboard = document.getElementById(
            'dashboard-shell'
        );

        if (dashboard) {

            dashboard.dataset.dashboardTheme =
                resolvedTheme;

        }

        // Synchronize theme controls.

        controls.forEach((control) => {

            control.value = preference;

        });

        // Save user preference.

        if (persist) {

            try {

                localStorage.setItem(
                    'portfolio-theme',
                    preference
                );

            } catch (error) {

                // Theme still works without local storage.

            }

        }

        // Notify other modules about theme changes.

        if (previousTheme !== resolvedTheme) {

            window.dispatchEvent(
                new CustomEvent('app:theme-changed', {
                    detail: {
                        theme: resolvedTheme,
                        preference: preference,
                    },
                })
            );

        }

    }

    // Listen to theme controls.

    controls.forEach((control) => {

        control.addEventListener('change', () => {

            applyTheme(control.value);

        });

    });

    // Follow the operating system theme.

    systemTheme.addEventListener('change', () => {

        if (root.dataset.themePreference === 'system') {

            applyTheme('system', false);

        }

    });

    // Synchronize open browser tabs.

    window.addEventListener('storage', (event) => {

        if (event.key === 'portfolio-theme') {

            applyTheme(
                event.newValue ?? 'dark',
                false
            );

        }

    });

    // Apply initial theme preference.

    applyTheme(
        root.dataset.themePreference ?? 'dark',
        false
    );

}


// ========================================
// Localized Date Pickers
// ========================================

function initDatePickers() {

    const root = document.documentElement;

    const language = (
        root.lang || 'en'
    ).toLowerCase().split('-')[0];

    const isArabic = language === 'ar';

    const dateInputs = document.querySelectorAll(
        'input[type="date"]'
    );

    dateInputs.forEach((input) => {

        if (
            input._flatpickr ||
            input.disabled ||
            input.readOnly
        ) {
            return;
        }

        flatpickr(input, {

            locale: isArabic ? Arabic : 'default',

            dateFormat: 'Y-m-d',

            disableMobile: true,

            enableTime: false,

            allowInput: true,

            clickOpens: true,

            minDate: input.min || undefined,

            maxDate: input.max || undefined,

            ariaDateFormat: 'l, F j, Y',

            onReady: function (
                selectedDates,
                dateStr,
                instance
            ) {

                input.lang = isArabic ? 'ar' : 'en';

                input.dir = 'ltr';

                input.placeholder = isArabic
                    ? 'سنة-شهر-يوم'
                    : 'YYYY-MM-DD';

                input.autocomplete = 'off';

                input.pattern =
                    '[0-9]{4}-[0-9]{2}-[0-9]{2}';

                input.classList.add(
                    'app-date-input'
                );

                instance.calendarContainer.lang =
                    isArabic ? 'ar' : 'en';

                instance.calendarContainer.dir = 'ltr';

            },

        });

    });

}


// ========================================
// Application Initialization
// ========================================

function initApplication() {

    // Shared

    initTheme();

    initIcons();

    initModal();

    initDatePickers();

    // Dashboard

    initDashboard();

    initDashboardCharts();

    window.addEventListener(
        'app:theme-changed',
        updateDashboardChartTheme
    );

    // Portfolio

    initPortfolio();

    initProjectFilters();

    initProjectGallery();

}


// ========================================
// DOM Ready
// ========================================

if (document.readyState === 'loading') {

    document.addEventListener(
        'DOMContentLoaded',
        initApplication,
        { once: true }
    );

} else {

    initApplication();

}
