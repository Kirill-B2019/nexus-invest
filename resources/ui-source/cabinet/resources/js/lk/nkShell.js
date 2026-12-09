/**
 * НЕКСУС ЛК 2026-12-07 Оболочка: сайдбар (схлопывание) и мобильное меню.
 *
 * Подключение: <body x-data="nkShell()" :class="{ 'is-collapsed': collapsed }">
 * Состояние схлопнутого сайдбара сохраняется в localStorage.
 */
import Alpine from 'alpinejs';

const STORAGE_KEY = 'nk.lk.sidebar';

document.addEventListener('alpine:init', () => {
    Alpine.data('nkShell', () => ({
        /** Сайдбар схлопнут (только иконки) */
        collapsed: false,
        /** Мобильный drawer открыт (<1024px) */
        mobileOpen: false,

        init() {
            try {
                this.collapsed = localStorage.getItem(STORAGE_KEY) === 'collapsed';
            } catch (e) {
                this.collapsed = false;
            }
        },

        /** Переключить схлопывание сайдбара */
        toggleCollapsed() {
            this.collapsed = !this.collapsed;
            try {
                localStorage.setItem(STORAGE_KEY, this.collapsed ? 'collapsed' : 'full');
            } catch (e) {
                /* приватный режим — состояние не сохраняется */
            }
        },

        /** Открыть мобильное меню */
        openMobile() {
            this.mobileOpen = true;
        },

        /** Закрыть мобильное меню */
        closeMobile() {
            this.mobileOpen = false;
        },

        /** Переключить мобильное меню */
        toggleMobile() {
            this.mobileOpen = !this.mobileOpen;
        },
    }));
});
