{{--
|НЕКСУС ЛК 2026-12-07 Маркетплейс эффектов (покупатель).
| Маршрут: lk.marketplace → App\Http\Controllers\App\BuyerController::marketplace
| Переменные: $items (name/org/unit/price/volume/meta/status)
| Заказ — POST-маршрут API (добавить после валидации UX).
--}}
@extends('layouts.nexus.lk')

@section('nkTitle', 'Маркетплейс')

@section('nkContent')
    <x-nexus-demo />

    <x-nexus-page-header
        title="{{ __('Маркетплейс эффектов') }}"
        subtitle="{{ __('Верифицированные эффекты проектов платформы: энергия, углеродные кредиты, замещение ресурсов и сырьё.') }}"
        :crumbs="[['Личный кабинет', route('lk')], ['Покупатель'], ['Маркетплейс']]">
        <x-slot:actions>
            <a href="{{ route('lk.orders') }}" class="nk-btn ghost">{{ __('Мои заказы') }}</a>
        </x-slot:actions>
    </x-nexus-page-header>

    <div x-data="nkFilter()">
        <div class="nk-toolbar">
            <input type="search" class="nk-input" x-model.debounce.300ms="q" x-on:input="apply()" placeholder="{{ __('Поиск по позиции или продавцу…') }}" aria-label="{{ __('Поиск по маркетплейсу') }}">
            <select class="nk-select" style="max-width:210px" x-model="status" x-on:change="apply()" aria-label="{{ __('Статус позиции') }}">
                <option value="all">{{ __('Все статусы') }}</option>
                <option value="approved">{{ __('Доступно') }}</option>
                <option value="funding">{{ __('Проект в сборе') }}</option>
                <option value="active">{{ __('Реализация') }}</option>
            </select>
            <span class="spacer"></span>
            <span class="nk-muted" style="font-size:13px"><span x-text="found"></span> {{ __('из') }} <span x-text="total"></span></span>
        </div>

        <div class="nk-grid cols-2">
            @foreach ($items as $item)
                <div class="nk-card" data-filter-item data-filter-text="{{ $item['name'] }} {{ $item['org'] }} {{ $item['meta'] }}" data-filter-status="{{ $item['status'] }}">
                    <div class="nk-flex nk-wrap" style="align-items:flex-start">
                        <x-nexus-ico-tile tone="teal" icon="leaf" />
                        <div class="nk-grow">
                            <h3 style="font-size:15.5px">{{ $item['name'] }}</h3>
                            <div class="nk-row-meta">{{ $item['org'] }} · {{ $item['meta'] }}</div>
                        </div>
                        <x-nexus-badge :status="$item['status']" />
                    </div>
                    <div class="nk-grid nk-marketplace-offer-meta nk-mt-2" style="grid-template-columns:repeat(3,1fr);gap:10px">
                        <div>
                            <div class="nk-stat-label">{{ __('Цена') }}</div>
                            <div style="color:#fff;font-weight:800">{{ $item['price'] }} / {{ $item['unit'] }}</div>
                        </div>
                        <div>
                            <div class="nk-stat-label">{{ __('Объём') }}</div>
                            <div style="color:#fff;font-weight:700">{{ $item['volume'] }}</div>
                        </div>
                        <div class="nk-right nk-marketplace-order">
                            <button type="button" class="nk-btn primary sm" disabled title="{{ __('Оформление заказов не подключено в демо-режиме') }}">{{ __('Заказ недоступен в демо') }}</button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="nk-card-note" x-show="found === 0" x-cloak>{{ __('Позиций не найдено — измените фильтры.') }}</div>
    </div>
@endsection
