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
        previousFocus: null,
        previousOverflow: '',

        /** Открыть окно по идентификатору */
        open(id, event = null) {
            this.previousFocus = event?.currentTarget ?? document.activeElement;
            this.previousOverflow = document.body.style.overflow;
            this.active = id;
            document.body.style.overflow = 'hidden';
            this.$nextTick(() => {
                const dialog = this.$refs[`${id}Modal`]?.querySelector('[role="dialog"]');
                const firstControl = dialog?.querySelector('input:not([disabled]), button:not([disabled]), select:not([disabled]), textarea:not([disabled])');
                (firstControl ?? dialog)?.focus();
            });
        },

        /** Закрыть окно */
        close() {
            if (this.active === null) return;

            this.active = null;
            document.body.style.overflow = this.previousOverflow;
            this.$nextTick(() => this.previousFocus?.focus());
        },

        /** Keep keyboard focus inside the active dialog. */
        trapFocus(event) {
            const dialog = event.currentTarget.querySelector('[role="dialog"]');
            const controls = [...(dialog?.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])') ?? [])]
                .filter((element) => !element.hasAttribute('hidden'));
            if (controls.length === 0) {
                event.preventDefault();
                dialog?.focus();
                return;
            }

            const first = controls[0];
            const last = controls[controls.length - 1];
            if (event.shiftKey && (document.activeElement === first || document.activeElement === dialog)) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        },

        /** Открыто ли окно с данным идентификатором */
        isOpen(id) {
            return this.active === id;
        },
    }));
});
