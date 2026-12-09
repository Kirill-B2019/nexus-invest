/**
 * НЕКСУС ЛК 2026-12-07 Модальные окна и сайдшиты страниц ЛК.
 *
 * Подключение на корне страницы:
 *   <div x-data="nkModal()">
 *       <button x-on:click="open('withdraw')">Вывести</button>
 *       <div class="nk-modal" x-show="active === 'withdraw'" x-cloak
 *            x-on:keydown.escape.window="close()" x-on:click.self="close()">
 *           <div class="nk-modal-box">…</div>
 *       </div>
 *   </div>
 */
import Alpine from 'alpinejs';

document.addEventListener('alpine:init', () => {
    Alpine.data('nkModal', () => ({
        /** Идентификатор открытого окна (null — закрыто) */
        active: null,

        /** Открыть окно по идентификатору */
        open(id) {
            this.active = id;
            document.body.style.overflow = 'hidden';
        },

        /** Закрыть окно */
        close() {
            this.active = null;
            document.body.style.overflow = '';
        },

        /** Открыто ли окно с данным идентификатором */
        isOpen(id) {
            return this.active === id;
        },
    }));
});
