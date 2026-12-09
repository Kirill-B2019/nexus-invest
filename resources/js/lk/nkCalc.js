/**
 * НЕКСУС ЛК 2026-12-07 Калькулятор кошелька (пополнение/вывод/покупка).
 *
 * Считает комиссию и итоговую сумму онлайн; числа форматируются ru-RU.
 *
 * Подключение:
 *   <div x-data="nkCalc(2.5, 1000000, 1000)">
 *       <input type="number" x-model.number="amount">
 *       <span x-text="feeFmt()">комиссия</span>
 *       <span x-text="totalFmt()">итого</span>
 *   </div>
 */
import Alpine from 'alpinejs';

const fmt = (n) => new Intl.NumberFormat('ru-RU', { maximumFractionDigits: 2 }).format(n);

document.addEventListener('alpine:init', () => {
    Alpine.data('nkCalc', (feePercent = 0, balance = 0, min = 0) => ({
        /** Сумма операции */
        amount: 0,
        /** Комиссия, % */
        feePercent,
        /** Баланс кошелька (для проверки на вывод) */
        balance,
        /** Минимальная сумма операции */
        min,
        /** Режим: deposit | withdraw */
        mode: 'deposit',

        /** Комиссия деньгами */
        fee() {
            return Math.round(this.amount * this.feePercent) / 100;
        },

        /** Итог к списанию/зачисллению */
        total() {
            return Math.max(0, this.amount - (this.mode === 'withdraw' ? this.fee() : 0));
        },

        /** Сумма введена корректно */
        isValid() {
            if (this.amount < this.min) return false;
            if (this.mode === 'withdraw' && this.amount > this.balance) return false;
            return this.amount > 0;
        },

        /** Быстрые суммы (кнопки под полем) */
        setAmount(v) {
            this.amount = v;
        },

        /* Форматированные значения для x-text */
        amountFmt() { return fmt(this.amount); },
        feeFmt()    { return `${fmt(this.fee())} ₽ (${this.feePercent}%)`; },
        totalFmt()  { return `${fmt(this.total())} ₽`; },
        balanceFmt(){ return `${fmt(this.balance)} ₽`; },
    }));
});
