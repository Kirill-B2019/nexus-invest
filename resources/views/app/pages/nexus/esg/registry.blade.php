{{--
|НЕКСУС ЛК 2026-12-07 Реестр инициатив (ESG-участник).
| Маршрут: lk.esg.registry → App\Http\Controllers\App\EsgController::registry
| Переменные: $initiatives (name/org/category/rating/status/date)
| Подключение: инициативы/проекты со статусом ESG-оценки.
--}}
@extends('layouts.nexus.lk')

@section('nkTitle', 'Реестр инициатив')

@section('nkContent')
    <x-nexus-demo />

    <x-nexus-page-header
        title="{{ __('Реестр инициатив') }}"
        subtitle="{{ __('Проекты платформы, ожидающие ESG-оценки, и уже оценённые инициативы.') }}"
        :crumbs="[['Личный кабинет', route('lk')], ['ESG-участник'], ['Реестр инициатив']]">
        <x-slot:actions>
            <a href="{{ route('lk.esg.assessment') }}" class="nk-btn primary">{{ __('Начать оценку') }}</a>
        </x-slot:actions>
    </x-nexus-page-header>

    <div class="nk-card" x-data="nkFilter()">
        <div class="nk-toolbar">
            <input type="search" class="nk-input" x-model.debounce.300ms="q" x-on:input="apply()" placeholder="{{ __('Поиск по инициативе или организации…') }}" aria-label="{{ __('Поиск по реестру') }}">
            <select class="nk-select" style="max-width:230px" x-model="status" x-on:change="apply()" aria-label="{{ __('Статус оценки') }}">
                <option value="all">{{ __('Все статусы') }}</option>
                <option value="new">{{ __('Новое') }}</option>
                <option value="pending">{{ __('В очереди') }}</option>
                <option value="in_progress">{{ __('В работе') }}</option>
                <option value="completed">{{ __('Оценено') }}</option>
            </select>
            <span class="spacer"></span>
            <span class="nk-muted" style="font-size:13px"><span x-text="found"></span> {{ __('из') }} <span x-text="total"></span></span>
        </div>
        <p class="nk-mobile-scroll-hint">{{ __('На узком экране таблицу можно прокручивать по горизонтали.') }}</p>
        <div class="nk-table-wrap" role="region" aria-label="{{ __('Реестр инициатив; прокручиваемая таблица') }}" tabindex="0" style="border:none">
            <table class="nk-table">
                <thead>
                    <tr>
                        <th>{{ __('Инициатива') }}</th>
                        <th>{{ __('Организация') }}</th>
                        <th>{{ __('Категория') }}</th>
                        <th>{{ __('Рейтинг') }}</th>
                        <th>{{ __('Статус') }}</th>
                        <th class="nk-right">{{ __('Дата') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($initiatives as $initiative)
                        <tr data-filter-item data-filter-text="{{ $initiative['name'] }} {{ $initiative['org'] }} {{ $initiative['category'] }}" data-filter-status="{{ $initiative['status'] }}">
                            <td class="strong">{{ $initiative['name'] }}</td>
                            <td>{{ $initiative['org'] }}</td>
                            <td>{{ $initiative['category'] }}</td>
                            <td>
                                @if ($initiative['rating'] !== '—')
                                    <x-nexus-badge tone="{{ $initiative['rating'] === 'A' ? 'lime' : 'teal' }}" :label="$initiative['rating']" />
                                @else
                                    <span class="nk-muted">—</span>
                                @endif
                            </td>
                            <td><x-nexus-badge :status="$initiative['status']" /></td>
                            <td class="nk-right num">{{ $initiative['date'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="nk-card-note" x-show="found === 0" x-cloak>{{ __('Инициатив не найдено — измените фильтры.') }}</div>
    </div>
@endsection
