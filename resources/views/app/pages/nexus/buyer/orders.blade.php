{{--
|НЕКСУС ЛК 2026-12-07 Мои заказы (покупатель).
| Маршрут: lk.orders → App\Http\Controllers\App\BuyerController::orders
| Переменные: $orders (id/item/seller/sum/status/date)
--}}
@extends('layouts.nexus.lk')

@section('nkTitle', 'Мои заказы')

@section('nkContent')
    <x-nexus-demo />

    <x-nexus-page-header
        title="{{ __('Мои заказы') }}"
        subtitle="{{ __('История закупок эффектов: статусы оплаты, отгрузки и документы сделок.') }}"
        :crumbs="[['Личный кабинет', route('lk')], ['Покупатель'], ['Мои заказы']]">
        <x-slot:actions>
            <a href="{{ route('lk.marketplace') }}" class="nk-btn primary">{{ __('Новый заказ') }}</a>
        </x-slot:actions>
    </x-nexus-page-header>

    <div class="nk-card" x-data="nkFilter()">
        <div class="nk-toolbar">
            <input type="search" class="nk-input" x-model.debounce.300ms="q" x-on:input="apply()" placeholder="{{ __('Поиск по заказу…') }}" aria-label="{{ __('Поиск по заказам') }}">
            <select class="nk-select" style="max-width:220px" x-model="status" x-on:change="apply()" aria-label="{{ __('Статус заказа') }}">
                <option value="all">{{ __('Все статусы') }}</option>
                <option value="pending">{{ __('Ожидает оплаты') }}</option>
                <option value="paid">{{ __('Оплачен') }}</option>
                <option value="completed">{{ __('Выполнен') }}</option>
            </select>
            <span class="spacer"></span>
            <span class="nk-muted" style="font-size:13px"><span x-text="found"></span> {{ __('из') }} <span x-text="total"></span></span>
        </div>
        <p class="nk-mobile-scroll-hint">{{ __('На узком экране таблицу можно прокручивать по горизонтали.') }}</p>
        <div class="nk-table-wrap" role="region" aria-label="{{ __('Заказы; прокручиваемая таблица') }}" tabindex="0" style="border:none">
            <table class="nk-table">
                <thead>
                    <tr>
                        <th>{{ __('№') }}</th>
                        <th>{{ __('Позиция') }}</th>
                        <th>{{ __('Продавец') }}</th>
                        <th class="nk-right">{{ __('Сумма') }}</th>
                        <th>{{ __('Статус') }}</th>
                        <th class="nk-right">{{ __('Дата') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr data-filter-item data-filter-text="{{ $order['id'] }} {{ $order['item'] }} {{ $order['seller'] }}" data-filter-status="{{ $order['status'] }}">
                            <td class="num">{{ $order['id'] }}</td>
                            <td class="strong">{{ $order['item'] }}</td>
                            <td>{{ $order['seller'] }}</td>
                            <td class="nk-right num">{{ $order['sum'] }}</td>
                            <td><x-nexus-badge :status="$order['status']" /></td>
                            <td class="nk-right num">{{ $order['date'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="nk-card-note" x-show="found === 0" x-cloak>{{ __('Заказов не найдено — измените фильтры.') }}</div>
    </div>
@endsection
