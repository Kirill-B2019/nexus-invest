{{--
|НЕКСУС ЛК 2026-12-07 Кошелёк инвестора: баланс, операции, пополнение/вывод.
| Маршрут: lk.wallet → App\Http\Controllers\App\WalletController::wallet
| Переменные: $wallet (balance/frozen/income_month/requisites_ok),
|             $operations (date/type/project/sum/status/sum_class)
| Подключение моделей: Wallet/Balance, Transaction.
--}}
@extends('layouts.nexus.lk')

@section('nkTitle', 'Кошелёк')

@section('nkContent')
    @php
        $roleSwitch = app(\App\Services\LkRoleSwitchService::class);
        $effectiveRole = $roleSwitch->getEffectiveRole(auth()->user());
        $initiatorContext = $effectiveRole === 'initiator'
            || ($effectiveRole === null && auth()->user()->hasRole('initiator') && !auth()->user()->hasRole('investor'));
        $dashboardRoute = $initiatorContext ? 'lk.dashboard.initiator' : 'lk.dashboard.investor';
    @endphp

    <x-nexus-demo text="{{ __('Баланс и операции демонстрационные. Кнопки пополнения и вывода показывают макет, но не проводят платежи и не создают заявки.') }}" />

    <x-nexus-page-header
        title="{{ __('Кошелёк') }}"
        subtitle="{{ __('Пополнение, вывод и распределение средств по проектам.') }}"
        :crumbs="[['Личный кабинет', route('lk')], [__('Кабинет'), route($dashboardRoute)], ['Кошелёк']]">
        <x-slot:actions>
            <div x-data="nkModal()">
                <button class="nk-btn ghost" x-on:click="open('withdraw', $event)">{{ __('Вывести') }}</button>
                <button class="nk-btn primary" x-on:click="open('deposit', $event)">{{ __('Пополнить') }}</button>

                {{-- Модалка: пополнение --}}
                <div class="nk-modal" x-ref="depositModal" x-show="isOpen('deposit')" x-cloak x-on:keydown.escape.window="close()" x-on:click.self="close()" x-on:keydown.tab="trapFocus($event)">
                    <div class="nk-modal-box" role="dialog" aria-modal="true" aria-labelledby="nk-deposit-title" tabindex="-1" x-data="nkCalc(0, 0, 1000)">
                        <h3 id="nk-deposit-title" style="margin-bottom:14px">{{ __('Пополнение кошелька') }}</h3>
                        <div class="nk-field nk-mb-2">
                            <span class="nk-label">{{ __('Сумма, ₽') }}</span>
                            <input type="number" class="nk-input" x-model.number="amount" min="1000" placeholder="100 000" required>
                            <div class="nk-flex nk-mt-1">
                                <button type="button" class="nk-btn ghost sm" x-on:click="setAmount(50000)">50 000</button>
                                <button type="button" class="nk-btn ghost sm" x-on:click="setAmount(100000)">100 000</button>
                                <button type="button" class="nk-btn ghost sm" x-on:click="setAmount(500000)">500 000</button>
                            </div>
                        </div>
                        <x-nexus-kpi :rows="[
                            ['k' => __('Комиссия платформы'), 'v' => '0 ₽'],
                            ['k' => __('Способ'), 'v' => __('СБП / карта')],
                        ]" />
                        <div class="nk-kpi">
                            <span class="k">{{ __('К зачислению') }}</span>
                            <span class="v" x-text="totalFmt()">—</span>
                        </div>
                        <div class="nk-flex nk-mt-3">
                            <button type="button" class="nk-btn outline" x-on:click="close()">{{ __('Отмена') }}</button>
                            <button type="button" class="nk-btn primary nk-grow" disabled title="{{ __('Платежи не подключены в демо-режиме') }}">{{ __('Оплата недоступна в демо') }}</button>
                        </div>
                    </div>
                </div>

                {{-- Модалка: вывод --}}
                <div class="nk-modal" x-ref="withdrawModal" x-show="isOpen('withdraw')" x-cloak x-on:keydown.escape.window="close()" x-on:click.self="close()" x-on:keydown.tab="trapFocus($event)">
                    <div class="nk-modal-box" role="dialog" aria-modal="true" aria-labelledby="nk-withdraw-title" tabindex="-1" x-data="nkCalc(2.5, 1240500, 5000)">
                        <h3 id="nk-withdraw-title" style="margin-bottom:14px">{{ __('Вывод средств') }}</h3>
                        <p class="nk-muted nk-mb-2">{{ __('Доступно') }}: <strong style="color:#fff" x-text="balanceFmt()"></strong></p>
                        <div class="nk-field nk-mb-2">
                            <span class="nk-label">{{ __('Сумма, ₽') }}</span>
                            <input type="number" class="nk-input" x-model.number="amount" min="5000" placeholder="100 000" required>
                        </div>
                        <div class="nk-kpi">
                            <span class="k">{{ __('Комиссия 2,5%') }}</span>
                            <span class="v" x-text="feeFmt()">—</span>
                        </div>
                        <div class="nk-kpi">
                            <span class="k">{{ __('К получению') }}</span>
                            <span class="v" x-text="totalFmt()">—</span>
                        </div>
                        <div class="nk-flex nk-mt-3">
                            <button type="button" class="nk-btn outline" x-on:click="close()">{{ __('Отмена') }}</button>
                            <button type="button" class="nk-btn primary nk-grow" disabled title="{{ __('Вывод средств не подключён в демо-режиме') }}">{{ __('Заявка недоступна в демо') }}</button>
                        </div>
                    </div>
                </div>
            </div>
        </x-slot:actions>
    </x-nexus-page-header>

    {{-- Балансы --}}
    <div class="nk-grid cols-4 nk-mb-3">
        <x-nexus-stat label="Доступно" :value="$wallet['balance']" suffix="₽" />
        <x-nexus-stat label="В заморозке (сделки)" :value="$wallet['frozen']" suffix="₽" />
        <x-nexus-stat label="Поступления за месяц" :value="$wallet['income_month']" suffix="₽" delta="+12% к ноябрю" trend="up" />
        <x-nexus-stat label="Реквизиты для вывода" :value="$wallet['requisites_ok'] ? __('Подтверждены') : __('Не заданы')">
            <span class="nk-flex nk-mt-1">
                <x-nexus-badge :status="$wallet['requisites_ok'] ? 'approved' : 'moderation'" />
            </span>
        </x-nexus-stat>
    </div>

    {{-- Операции --}}
    <div class="nk-card" x-data="nkFilter()">
        <div class="nk-card-title">{{ __('Последние операции') }}
            <a href="{{ route('lk.reports') }}" class="link">{{ __('Отчётность') }}</a>
        </div>
        <div class="nk-toolbar">
            <input type="search" class="nk-input" x-model.debounce.300ms="q" x-on:input="apply()" placeholder="{{ __('Поиск по операциям…') }}" aria-label="{{ __('Поиск по операциям') }}">
            <select class="nk-select" style="max-width:220px" x-model="status" x-on:change="apply()" aria-label="{{ __('Статус операции') }}">
                <option value="all">{{ __('Все статусы') }}</option>
                <option value="completed">{{ __('Выполнено') }}</option>
                <option value="pending">{{ __('Ожидает') }}</option>
            </select>
            <span class="spacer"></span>
            <span class="nk-muted" style="font-size:13px"><span x-text="found"></span> {{ __('из') }} <span x-text="total"></span></span>
        </div>
        <p class="nk-mobile-scroll-hint">{{ __('На узком экране таблицу можно прокручивать по горизонтали.') }}</p>
        <div class="nk-table-wrap" role="region" aria-label="{{ __('История операций; прокручиваемая таблица') }}" tabindex="0" style="border:none">
            <table class="nk-table">
                <thead>
                    <tr>
                        <th>{{ __('Дата') }}</th>
                        <th>{{ __('Тип') }}</th>
                        <th>{{ __('Назначение') }}</th>
                        <th class="nk-right">{{ __('Сумма') }}</th>
                        <th class="nk-right">{{ __('Статус') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($operations as $op)
                        <tr data-filter-item
                            data-filter-text="{{ $op['date'] }} {{ $op['type'] }} {{ $op['project'] }} {{ $op['sum'] }}"
                            data-filter-status="{{ $op['status'] }}">
                            <td class="num">{{ $op['date'] }}</td>
                            <td>{{ $op['type'] }}</td>
                            <td class="strong">{{ $op['project'] }}</td>
                            <td class="nk-right num" style="color: {{ $op['sum_class'] === 'up' ? 'var(--lime)' : 'var(--mist)' }}">{{ $op['sum'] }}</td>
                            <td class="nk-right"><x-nexus-badge :status="$op['status']" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="nk-card-note" x-show="found === 0" x-cloak>{{ __('Операций не найдено — измените фильтры.') }}</div>
    </div>
@endsection
