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
        previousFocus: null,
        previousOverflow: '',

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
            this.previousFocus = document.activeElement;
            this.previousOverflow = document.body.style.overflow;
            this.mobileOpen = true;
            document.body.style.overflow = 'hidden';
            this.$nextTick(() => this.$root.querySelector('#nk-cabinet-sidebar a[href], #nk-cabinet-sidebar button:not([disabled])')?.focus());
        },

        /** Закрыть мобильное меню */
        closeMobile() {
            if (!this.mobileOpen) return;
            this.mobileOpen = false;
            document.body.style.overflow = this.previousOverflow;
            this.$nextTick(() => this.previousFocus?.focus());
        },

        /** Переключить мобильное меню */
        toggleMobile() {
            this.mobileOpen = !this.mobileOpen;
        },

        trapMobileFocus(event) {
            if (!this.mobileOpen || !window.matchMedia('(max-width: 1023px)').matches) return;
            const sidebar = this.$root.querySelector('#nk-cabinet-sidebar');
            const focusable = [...(sidebar?.querySelectorAll('a[href], button:not([disabled]), input:not([disabled])') ?? [])];
            if (focusable.length === 0) {
                event.preventDefault();
                return;
            }
            const first = focusable[0];
            const last = focusable[focusable.length - 1];
            if (event.shiftKey && (document.activeElement === first || !sidebar.contains(document.activeElement))) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && (document.activeElement === last || !sidebar.contains(document.activeElement))) {
                event.preventDefault();
                first.focus();
            }
        },
    }));
});
