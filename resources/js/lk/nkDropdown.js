/**
 * НЕКСУС ЛК 2026-12-07 Универсальный дропдаун (уведомления, меню пользователя).
 *
 * Подключение:
 *   <div class="nk-drop" x-data="nkDropdown()" x-on:keydown.escape.window="close()">
 *       <button x-on:click="toggle()" x-on:click.away="close()">…</button>
 *       <div class="nk-drop-panel" x-show="open" x-cloak>…</div>
 *   </div>
 */
import Alpine from 'alpinejs';

document.addEventListener('alpine:init', () => {
    Alpine.data('nkDropdown', () => ({
        /** Панель открыта */
        open: false,

        toggle() {
            this.open = !this.open;
        },

        openPanel() {
            this.open = true;
        },

        close() {
            this.open = false;
        },
    }));
});
