/**
 * НЕКСУС ЛК 2026-12-07 Клиентские фильтры таблиц и списков.
 *
 * Работает без перезагрузки и без запросов: фильтрует DOM-строки.
 * Разметка строк (tr/div/карточки) помечается атрибутами:
 *   data-filter-item
 *   data-filter-text="толкатель межпоселковый газопровод м-4"
 *   data-filter-status="approved"          (необязательно)
 *
 * Подключение:
 *   <div x-data="nkFilter()">
 *       <input class="nk-input" x-model.debounce.300ms="q" x-on:input="apply()" placeholder="Поиск…">
 *       <select class="nk-select" x-model="status" x-on:change="apply()">
 *           <option value="all">Все статусы</option>
 *           <option value="approved">Одобрен</option>
 *       </select>
 *       …
 *       <span x-show="found === 0">Ничего не найдено</span>
 *   </div>
 */
import Alpine from 'alpinejs';

document.addEventListener('alpine:init', () => {
    Alpine.data('nkFilter', () => ({
        /** Поисковая строка */
        q: '',
        /** Выбранный статус (data-filter-status) */
        status: 'all',
        /** Сколько строк видно после фильтра */
        found: 0,
        /** Всего строк под фильтром */
        total: 0,

        init() {
            this.total = this.items().length;
            this.found = this.total;
        },

        /** Все фильтруемые элементы текущего блока */
        items() {
            return [...this.$root.querySelectorAll('[data-filter-item]')];
        },

        /** Применить фильтры к DOM */
        apply() {
            const query = (this.$root.querySelector('input[type="search"]')?.value ?? this.q)
                .trim()
                .toLowerCase();
            const selectedStatus = this.$root.querySelector('select')?.value ?? this.status;
            let visible = 0;

            for (const el of this.items()) {
                const text = (el.dataset.filterText || '').toLowerCase();
                const status = el.dataset.filterStatus || '';

                const byQuery = !query || text.includes(query);
                const byStatus = selectedStatus === 'all' || status === selectedStatus;

                const show = byQuery && byStatus;
                el.hidden = !show;
                if (show) visible++;
            }

            this.found = visible;
        },

        /** Сброс фильтров */
        reset() {
            this.q = '';
            this.status = 'all';
            this.apply();
        },
    }));
});
