/**
 * НЕКСУС ЛК 2026-12-07 Многошаговая форма (мастер «Новый проект», KYC).
 *
 * Каждый шаг — <div class="nk-wizard-step" data-step="1" …>; внутри шага
 * обязательные поля помечаются required — переход вперёд проверяет их валидность.
 *
 * Подключение:
 *   <div x-data="nkWizard(5)">
 *       <div class="nk-steps"> <span class="nk-step" :class="stepClass(1)">…</span> … </div>
 *       <form x-on:submit.prevent="next()">
 *           <div class="nk-wizard-step" data-step="1">…поля шага…</div>
 *           …
 *           <button type="button" x-show="step > 1" x-on:click="back()">Назад</button>
 *           <button type="button" x-show="step < total" x-on:click="next()">Далее</button>
 *       </form>
 *   </div>
 */
import Alpine from 'alpinejs';

document.addEventListener('alpine:init', () => {
    Alpine.data('nkWizard', (total = 4) => ({
        /** Текущий шаг (с 1) */
        step: 1,
        /** Всего шагов */
        total,
        /** Ошибка валидации текущего шага (текст для inline-подсказки) */
        error: null,
        /** Черновик сохранён (флаг для UI) */
        draftSaved: false,

        /** Активен ли шаг с номером n */
        isActive(n) {
            return this.step === n;
        },

        /** Класс шага в индикаторе: пройден/активен/будущий */
        stepClass(n) {
            return n < this.step ? 'is-done' : (n === this.step ? 'is-active' : '');
        },

        /** Прогресс по шагам, % */
        progress() {
            return Math.round(((this.step - 1) / this.total) * 100);
        },

        /** Переход на шаг вперёд (с валидацией required-полей текущего шага) */
        next() {
            if (!this.validateCurrent()) return;
            if (this.step < this.total) {
                this.step++;
                this.error = null;
                this.scrollToForm();
            }
        },

        /** Переход на шаг назад */
        back() {
            if (this.step > 1) {
                this.step--;
                this.error = null;
                this.scrollToForm();
            }
        },

        /** Валидация обязательных полей активного шага */
        validateCurrent() {
            const pane = this.$root.querySelector(`[data-step="${this.step}"]`);
            if (!pane) return true;

            for (const field of pane.querySelectorAll('[required]')) {
                if (!field.checkValidity()) {
                    this.error = field.dataset.errorMsg || `Заполните: «${field.getAttribute('placeholder') || field.name || 'поле'}»`;
                    field.reportValidity?.();
                    field.focus();
                    return false;
                }
            }
            this.error = null;
            return true;
        },

        /** Индикация сохранения черновика (кнопка «Сохранить черновик») */
        saveDraft() {
            this.draftSaved = true;
            setTimeout(() => { this.draftSaved = false; }, 2500);
        },

        scrollToForm() {
            const form = this.$root.querySelector('form');
            form?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        },
    }));
});
