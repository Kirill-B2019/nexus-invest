{{-- Дашборд инвестора по прототипу #inv-dash. Показатели демонстрационные. --}}
@extends('layouts.nexus.lk')

@section('nkTitle', 'Дашборд инвестора')

@section('nkContent')
    <x-nexus-demo />

    <x-nexus-page-header
        title="{{ __('Дашборд инвестора') }}"
        subtitle="{{ __('Портфель, события ваших проектов и задачи. Полная карта кабинета — в меню слева.') }}"
        :crumbs="[['Личный кабинет', route('lk')], ['Инвестор']]">
        <x-slot:actions>
            <a href="{{ route('lk.projects.all') }}" class="nk-btn outline">
                <x-nexus-icon name="search" :size="15" />
                {{ __('Найти проект') }}
            </a>
            <a href="{{ route('lk.portfolio') }}" class="nk-btn primary">{{ __('Сформировать портфель') }}</a>
        </x-slot:actions>
    </x-nexus-page-header>

    <div class="nk-grid cols-4 nk-mb-3">
        <div class="nk-investor-stat">
            <x-nexus-stat label="{{ __('Оценка портфеля') }}" value="4 216 800" suffix="₽" delta="{{ __('+2,4% за квартал') }}" trend="up" />
            <span class="nk-investor-stat-icon" aria-hidden="true"><x-nexus-icon name="layers" /></span>
        </div>
        <div class="nk-investor-stat">
            <x-nexus-stat label="{{ __('Доход начислен (12 мес)') }}" value="212 400" suffix="₽" delta="{{ __('14,2% годовых') }}" trend="up" />
            <span class="nk-investor-stat-icon" data-tone="teal" aria-hidden="true"><x-nexus-icon name="coin" /></span>
        </div>
        <div class="nk-investor-stat">
            <x-nexus-stat label="{{ __('Свободные средства') }}" value="1 284 500" suffix="₽" delta="{{ __('доступно к размещению') }}" trend="flat" />
            <span class="nk-investor-stat-icon" data-tone="amber" aria-hidden="true"><x-nexus-icon name="wallet" /></span>
        </div>
        <div class="nk-investor-stat">
            <x-nexus-stat label="{{ __('Активные позиции') }}" value="4" delta="{{ __('концентрация 31%') }}" trend="flat" />
            <span class="nk-investor-stat-icon" data-tone="purple" aria-hidden="true"><x-nexus-icon name="doc" /></span>
        </div>
    </div>

    <div class="nk-grid cols-2 nk-mb-3">
        <section class="nk-card" x-data="{ period: 'year' }">
            <div class="nk-card-title">
                <span id="nk-portfolio-chart-title">{{ __('Динамика портфеля') }}</span>
                <div class="nk-flex" role="group" aria-label="{{ __('Период графика портфеля') }}" style="margin-left:auto">
                    <button type="button" class="nk-btn sm" :class="period === 'year' ? 'primary' : 'ghost'" :aria-pressed="period === 'year'" x-on:click="period = 'year'">{{ __('12 мес.') }}</button>
                    <button type="button" class="nk-btn sm" :class="period === 'quarter' ? 'primary' : 'ghost'" :aria-pressed="period === 'quarter'" x-on:click="period = 'quarter'">{{ __('Квартал') }}</button>
                </div>
            </div>
            <p class="nk-investor-chart-subtitle">{{ __('Январь — декабрь 2026, оценка с учётом начисленных купонов') }}</p>
            <svg class="nk-portfolio-chart" viewBox="0 0 560 190" role="img" aria-labelledby="nk-portfolio-chart-title nk-portfolio-chart-desc">
                <desc id="nk-portfolio-chart-desc" x-text="period === 'year' ? '{{ __('Динамика портфеля за 12 месяцев') }}' : '{{ __('Динамика портфеля за квартал') }}'"></desc>
                <defs>
                    <linearGradient id="nk-investor-chart-fill" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0" stop-color="#c5ff41" stop-opacity=".28" />
                        <stop offset="1" stop-color="#c5ff41" stop-opacity="0" />
                    </linearGradient>
                </defs>
                <g stroke="rgba(255,255,255,.07)" aria-hidden="true">
                    <line x1="0" y1="40" x2="560" y2="40" />
                    <line x1="0" y1="90" x2="560" y2="90" />
                    <line x1="0" y1="140" x2="560" y2="140" />
                </g>
                <g fill="#858791" font-size="10" aria-hidden="true">
                    <text x="2" y="30">4,4 млн ₽</text>
                    <text x="2" y="86">3,8 млн ₽</text>
                    <text x="2" y="136">3,2 млн ₽</text>
                </g>
                <g x-show="period === 'year'">
                    <path d="M0,150 40,142 80,146 120,132 160,120 200,124 240,110 280,98 320,104 360,86 400,78 440,64 480,70 520,52 560,44 L560,185 0,185 Z" fill="url(#nk-investor-chart-fill)" />
                    <path d="M0,150 40,142 80,146 120,132 160,120 200,124 240,110 280,98 320,104 360,86 400,78 440,64 480,70 520,52 560,44" fill="none" stroke="#c5ff41" stroke-width="2.6" stroke-linejoin="round" />
                    <circle cx="560" cy="44" r="4.5" fill="#c5ff41" />
                    <text x="2" y="184" fill="#858791" font-size="10">{{ __('Январь — декабрь 2026') }}</text>
                </g>
                <g x-show="period === 'quarter'" x-cloak>
                    <path d="M0,148 70,140 140,132 210,136 280,112 350,96 420,82 490,62 560,44 L560,185 0,185 Z" fill="url(#nk-investor-chart-fill)" />
                    <path d="M0,148 70,140 140,132 210,136 280,112 350,96 420,82 490,62 560,44" fill="none" stroke="#c5ff41" stroke-width="2.6" stroke-linejoin="round" />
                    <circle cx="560" cy="44" r="4.5" fill="#c5ff41" />
                    <text x="2" y="184" fill="#858791" font-size="10">{{ __('Октябрь — декабрь 2026') }}</text>
                </g>
            </svg>
        </section>

        <section class="nk-card">
            <div class="nk-card-title">{{ __('Распределение по отраслям') }}</div>
            <div class="nk-investor-allocation">
                <svg class="nk-investor-allocation-chart" viewBox="0 0 120 120" role="img" aria-label="{{ __('Распределение портфеля: недвижимость 42%, инфраструктура 26%, энергетика 18%, агропромышленность 14%') }}">
                    <g transform="rotate(-90 60 60)">
                        <circle cx="60" cy="60" r="40" fill="none" stroke="rgba(255,255,255,.07)" stroke-width="13" />
                        <circle cx="60" cy="60" r="40" fill="none" stroke="#c5ff41" stroke-width="13" stroke-dasharray="105.5 145.7" />
                        <circle cx="60" cy="60" r="40" fill="none" stroke="#52b8aa" stroke-width="13" stroke-dasharray="65.3 185.9" stroke-dashoffset="-105.5" />
                        <circle cx="60" cy="60" r="40" fill="none" stroke="#967dff" stroke-width="13" stroke-dasharray="45.2 206" stroke-dashoffset="-170.8" />
                        <circle cx="60" cy="60" r="40" fill="none" stroke="#e8b640" stroke-width="13" stroke-dasharray="35.2 216" stroke-dashoffset="-216" />
                    </g>
                    <text x="60" y="57" text-anchor="middle" fill="#eceef2" font-size="13" font-weight="800">4,2</text>
                    <text x="60" y="71" text-anchor="middle" fill="#858791" font-size="8.5">млн ₽</text>
                </svg>
                <div class="nk-investor-legend" aria-hidden="true">
                    <div class="nk-investor-legend-row"><span class="nk-investor-swatch" style="background:#c5ff41"></span><span class="nk-investor-legend-name">{{ __('Недвижимость') }}</span><span class="nk-investor-legend-value">42%</span></div>
                    <div class="nk-investor-legend-row"><span class="nk-investor-swatch" style="background:#52b8aa"></span><span class="nk-investor-legend-name">{{ __('Инфраструктура') }}</span><span class="nk-investor-legend-value">26%</span></div>
                    <div class="nk-investor-legend-row"><span class="nk-investor-swatch" style="background:#967dff"></span><span class="nk-investor-legend-name">{{ __('Энергетика') }}</span><span class="nk-investor-legend-value">18%</span></div>
                    <div class="nk-investor-legend-row"><span class="nk-investor-swatch" style="background:#e8b640"></span><span class="nk-investor-legend-name">{{ __('Агропром') }}</span><span class="nk-investor-legend-value">14%</span></div>
                </div>
            </div>
        </section>
    </div>

    <div class="nk-grid cols-2 nk-mb-3">
        <section class="nk-card">
            <div class="nk-card-title">
                {{ __('Ближайшие выплаты и действия') }}
                <x-nexus-badge tone="lime" label="{{ __('3 события') }}" />
            </div>
            <table class="nk-investor-event-table">
                <tbody>
                    <tr>
                        <td>
                            <div class="nk-investor-event-title">{{ __('Купон по ЗК «Северная гряда»') }}</div>
                            <div class="nk-investor-event-meta">{{ __('ожидается 12.12.2026 · 36 100 ₽') }}</div>
                        </td>
                        <td><x-nexus-badge tone="lime" label="{{ __('Выплата') }}" :dot="false" /></td>
                    </tr>
                    <tr>
                        <td>
                            <div class="nk-investor-event-title">{{ __('Подписать допсоглашение') }}</div>
                            <div class="nk-investor-event-meta">{{ __('«Южный порт» · изменение графика этапа 4') }}</div>
                        </td>
                        <td>
                            <button type="button" class="nk-btn outline sm nk-investor-disabled-action" disabled title="{{ __('Действие недоступно в демо') }}">
                                {{ __('Подписать') }}
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="nk-investor-event-title">{{ __('Отчёт «Ставрополь-2» за Q4') }}</div>
                            <div class="nk-investor-event-meta">{{ __('ожидается до 15.12 · верификация экспертом') }}</div>
                        </td>
                        <td><x-nexus-badge tone="muted" label="{{ __('Ожидание') }}" :dot="false" /></td>
                    </tr>
                </tbody>
            </table>
        </section>

        <section class="nk-card">
            <div class="nk-card-title">
                {{ __('Мои позиции') }}
                <a href="{{ route('lk.portfolio') }}" class="link">{{ __('Весь портфель') }}</a>
            </div>
            <p class="nk-mobile-scroll-hint">{{ __('На узком экране таблицу можно прокручивать по горизонтали.') }}</p>
            <div class="nk-table-wrap" role="region" aria-label="{{ __('Мои позиции; прокручиваемая таблица') }}" tabindex="0" style="border:none">
                <table class="nk-table">
                    <thead>
                        <tr>
                            <th>{{ __('Проект') }}</th>
                            <th>{{ __('Объём') }}</th>
                            <th>{{ __('Ставка') }}</th>
                            <th>{{ __('Статус') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <a class="nk-investor-position-link" href="{{ route('lk.projects.demo', 'logistics-hub') }}">
                                    <div class="strong">{{ __('Логистический хаб «Южный порт»') }}</div>
                                    <div class="nk-investor-event-meta">{{ __('ЦФА · этап 4 из 6') }}</div>
                                </a>
                            </td>
                            <td class="num">1 450 000 ₽</td>
                            <td class="num" style="color:var(--lime)">16,0%</td>
                            <td><x-nexus-badge tone="teal" label="{{ __('Реализация') }}" :dot="false" /></td>
                        </tr>
                        <tr>
                            <td><div class="strong">{{ __('ЖК «Северная гряда»') }}</div><div class="nk-investor-event-meta">{{ __('ЗК · купонные выплаты') }}</div></td>
                            <td class="num">1 200 000 ₽</td>
                            <td class="num" style="color:var(--lime)">14,5%</td>
                            <td><x-nexus-badge tone="teal" label="{{ __('Реализация') }}" :dot="false" /></td>
                        </tr>
                        <tr>
                            <td><div class="strong">{{ __('Солнечная генерация «Ставрополь-2»') }}</div><div class="nk-investor-event-meta">{{ __('ЦФА · этап 2 из 5') }}</div></td>
                            <td class="num">900 000 ₽</td>
                            <td class="num" style="color:var(--lime)">16,0%</td>
                            <td><x-nexus-badge tone="lime" label="{{ __('Привлечение') }}" :dot="false" /></td>
                        </tr>
                        <tr>
                            <td><div class="strong">{{ __('Технопарк «Воронеж-ИТ»') }}</div><div class="nk-investor-event-meta">{{ __('RWA · доля 0,8%') }}</div></td>
                            <td class="num">666 800 ₽</td>
                            <td class="num" style="color:var(--lime)">11,8%</td>
                            <td><x-nexus-badge tone="purple" label="{{ __('Верификация') }}" :dot="false" /></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
