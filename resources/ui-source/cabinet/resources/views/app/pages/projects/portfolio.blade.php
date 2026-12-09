{{--
|НЕКСУС ЛК 2026-12-07 Портфель инвестора (тёмная тема НЕКСУС).
| Маршрут: lk.portfolio → App\Http\Controllers\App\ProjectsController::portfolio
|          (view заменён с app.pages.projects.portfolio на эту версию)
| Данные: демо. Подключение: позиции инвестора (сумма, доля, статус, выплаты).
--}}
@extends('layouts.nexus.lk')

@section('nkTitle', 'Портфель')

@section('nkContent')
    <x-nexus-demo />

    <x-nexus-page-header
        title="{{ __('Портфель') }}"
        subtitle="{{ __('Все ваши позиции: суммы, доли, статусы проектов и график выплат.') }}"
        :crumbs="[['Личный кабинет', route('lk')], ['Инвестор'], ['Портфель']]">
        <x-slot:actions>
            <a href="{{ route('lk.reports') }}" class="nk-btn outline">{{ __('Отчётность') }}</a>
            <a href="{{ route('lk.projects.all') }}" class="nk-btn primary">{{ __('Инвестировать') }}</a>
        </x-slot:actions>
    </x-nexus-page-header>

    <div class="nk-grid cols-4 nk-mb-3">
        <x-nexus-stat label="Стоимость портфеля" value="2 480 000" suffix="₽" delta="+12,4% к уровню Q3" trend="up" />
        <x-nexus-stat label="Вложено всего" value="2 301 000" suffix="₽" />
        <x-nexus-stat label="Получено выплат" value="564 100" suffix="₽" delta="за 12 мес." trend="up" />
        <x-nexus-stat label="Позиций" value="4" note="3 в сборе / реализации, 1 завершена" />
    </div>

    <div class="nk-card nk-mb-3">
        <div class="nk-card-title">
            {{ __('Позиции портфеля') }}
            <span class="nk-chip">{{ __('Сортировка: по сумме') }}</span>
        </div>
        <div class="nk-toolbar" x-data="nkFilter()">
            <input type="search" class="nk-input" x-model.debounce.300ms="q" x-on:input="apply()" placeholder="{{ __('Поиск по проекту…') }}" aria-label="{{ __('Поиск по проекту') }}">
            <select class="nk-select" style="max-width:220px" x-model="status" x-on:change="apply()" aria-label="{{ __('Статус проекта') }}">
                <option value="all">{{ __('Все статусы') }}</option>
                <option value="funding">{{ __('Сбор средств') }}</option>
                <option value="active">{{ __('Реализация') }}</option>
                <option value="done">{{ __('Завершён') }}</option>
            </select>
            <span class="spacer"></span>
            <span class="nk-muted" style="font-size:13px"><span x-text="found"></span> {{ __('из') }} <span x-text="total"></span></span>
        </div>
        <div class="nk-table-wrap" style="border:none">
            <table class="nk-table">
                <thead>
                    <tr>
                        <th>{{ __('Проект') }}</th>
                        <th>{{ __('Отрасль') }}</th>
                        <th class="nk-right">{{ __('Вложено') }}</th>
                        <th class="nk-right">{{ __('Доля') }}</th>
                        <th style="min-width:150px">{{ __('Сбор') }}</th>
                        <th>{{ __('Статус') }}</th>
                        <th class="nk-right">{{ __('Выплаты') }}</th>
                    </tr>
                </thead>
                <tbody>
                    <tr data-filter-item data-filter-text="межпоселковый газопровод инфраструктура воронежская 850000" data-filter-status="active">
                        <td class="strong">{{ __('Межпоселковый газопровод (14 НП)') }}</td>
                        <td>{{ __('Инфраструктура') }}</td>
                        <td class="nk-right num">850 000 ₽</td>
                        <td class="nk-right num">1,2%</td>
                        <td><x-nexus-progress :value="54" show-value="false" /></td>
                        <td><x-nexus-badge status="active" /></td>
                        <td class="nk-right num">164 200 ₽</td>
                    </tr>
                    <tr data-filter-item data-filter-text="солнечная станция заря энергетика esg ростовская 620000" data-filter-status="funding">
                        <td class="strong">{{ __('Солнечная станция «Заря»') }}</td>
                        <td>{{ __('Энергетика / ESG') }}</td>
                        <td class="nk-right num">620 000 ₽</td>
                        <td class="nk-right num">0,8%</td>
                        <td><x-nexus-progress :value="72" tone="teal" show-value="false" /></td>
                        <td><x-nexus-badge status="funding" /></td>
                        <td class="nk-right num">146 900 ₽</td>
                    </tr>
                    <tr data-filter-item data-filter-text="логистический хаб м-4 цкад логистика московская 180000" data-filter-status="funding">
                        <td class="strong">{{ __('Логистический хаб М-4/ЦКАД') }}</td>
                        <td>{{ __('Логистика') }}</td>
                        <td class="nk-right num">180 000 ₽</td>
                        <td class="nk-right num">0,2%</td>
                        <td><x-nexus-progress :value="41" tone="purple" show-value="false" /></td>
                        <td><x-nexus-badge status="funding" /></td>
                        <td class="nk-right num">0 ₽</td>
                    </tr>
                    <tr data-filter-item data-filter-text="модернизация мельзавода колос апк 830000" data-filter-status="done">
                        <td class="strong">{{ __('Модернизация мельзавода «Колос»') }}</td>
                        <td>{{ __('АПК') }}</td>
                        <td class="nk-right num">830 000 ₽</td>
                        <td class="nk-right num">3,4%</td>
                        <td><x-nexus-progress :value="100" show-value="false" /></td>
                        <td><x-nexus-badge status="done" /></td>
                        <td class="nk-right num">253 000 ₽</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="nk-card-note" x-show="found === 0" x-cloak>{{ __('Позиций не найдено — измените фильтры.') }}</div>
    </div>

    <div class="nk-grid cols-2">
        <div class="nk-card">
            <div class="nk-card-title">{{ __('Выплаты по месяцам, ₽ тыс.') }}</div>
            <div class="nk-bars">
                <div class="bar"><i style="height:30%"></i><span class="cap">Июн</span></div>
                <div class="bar"><i style="height:44%"></i><span class="cap">Июл</span></div>
                <div class="bar"><i style="height:36%"></i><span class="cap">Авг</span></div>
                <div class="bar"><i style="height:52%"></i><span class="cap">Сен</span></div>
                <div class="bar"><i style="height:61%"></i><span class="cap">Окт</span></div>
                <div class="bar"><i style="height:74%"></i><span class="cap">Ноя</span></div>
                <div class="bar" data-tone="teal"><i style="height:58%"></i><span class="cap">Дек</span></div>
            </div>
            <p class="nk-card-note">{{ __('Столбцы — поступления на кошелёк (дивиденды, возврат тела).') }}</p>
        </div>
        <div class="nk-card">
            <div class="nk-card-title">{{ __('Доходность, % годовых') }}</div>
            <x-nexus-kpi :rows="[
                ['k' => __('Фактическая (IRR)'), 'v' => '14,2%'],
                ['k' => __('По стратегии'), 'v' => '13–15%'],
                ['k' => __('Средняя по платформе'), 'v' => '13,8%'],
                ['k' => __('Простроченных выплат'), 'v' => '0'],
            ]" />
            <p class="nk-card-note">{{ __('Портфель соответствует целевой доходности без превышения риска.') }}</p>
        </div>
    </div>
@endsection
