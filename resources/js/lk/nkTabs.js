/**
 * НЕКСУС ЛК 2026-12-07 Вкладки страниц ЛК (портфель, отчётность, админ-разделы).
 *
 * Подключение:
 *   <div x-data="nkTabs(2)">                       — 2 = активная вкладка по умолчанию
 *       <div class="nk-tabs" role="tablist" x-on:keydown="onKeydown($event)">
 *           <button role="tab" class="nk-tab">…</button>
 *       </div>
 *       <div role="tabpanel" class="nk-tabpanel">…</div>
 *   </div>
 *
 * Клавиатурная навигация: ←/→/Home/End (см. audiences.js — паттерн репо).
 */
import Alpine from 'alpinejs';

document.addEventListener('alpine:init', () => {
    Alpine.data('nkTabs', (initial = 0) => ({
        /** Индекс активной вкладки */
        active: initial,

        /** Переключить вкладку (и передать фокус при навигации с клавиатуры) */
        select(index, focus = false) {
            this.active = index;

            const tabs  = [...this.$root.querySelectorAll('[role="tab"]')];
            const panes = [...this.$root.querySelectorAll('[role="tabpanel"]')];

            tabs.forEach((tab, i) => {
                const on = i === index;
                tab.classList.toggle('is-active', on);
                tab.setAttribute('aria-selected', String(on));
                tab.setAttribute('tabindex', on ? '0' : '-1');
            });

            panes.forEach((pane, i) => {
                pane.hidden = i !== index;
            });

            if (focus) tabs[index]?.focus();
        },

        /** Клавиатурная навигация по tablist */
        onKeydown(event) {
            const tabs = [...this.$root.querySelectorAll('[role="tab"]')];
            const current = tabs.indexOf(document.activeElement);
            if (current === -1) return;

            let next = null;
            switch (event.key) {
                case 'ArrowRight': next = (current + 1) % tabs.length; break;
                case 'ArrowLeft':  next = (current - 1 + tabs.length) % tabs.length; break;
                case 'Home':       next = 0; break;
                case 'End':        next = tabs.length - 1; break;
            }

            if (next !== null) {
                event.preventDefault();
                this.select(next, true);
            }
        },

        init() {
            // Синхронизация DOM с начальным состоянием
            this.$nextTick(() => this.select(this.active));
        },
    }));
});
