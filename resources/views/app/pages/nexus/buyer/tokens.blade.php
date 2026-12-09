{{--
|НЕКСУС ЛК 2026-12-07 Токены эффекта (покупатель): реестр холдинга.
| Маршрут: lk.tokens → App\Http\Controllers\App\BuyerController::tokens
| Переменные: $total (count/co2/energy), $tokens (id/project/type/volume/issued/expires/status)
--}}
@extends('layouts.nexus.lk')

@section('nkTitle', 'Токены эффекта')

@section('nkContent')
    <x-nexus-demo />

    <x-nexus-page-header
        title="{{ __('Токены эффекта') }}"
        subtitle="{{ __('Реестр эффектов вашей организации: объёмы, проекты-источники и сроки действия.') }}"
        :crumbs="[['Личный кабинет', route('lk')], ['Покупатель'], ['Токены эффекта']]" />

    <div class="nk-grid cols-3 nk-mb-3">
        <x-nexus-stat label="Всего токенов" :value="$total['count']" note="по всем проектам" />
        <x-nexus-stat label="Углеродные эффекты" :value="$total['co2']" />
        <x-nexus-stat label="Энергетические эффекты" :value="$total['energy']" />
    </div>

    <div class="nk-card" x-data="nkFilter()">
        <div class="nk-toolbar">
            <input type="search" class="nk-input" x-model.debounce.300ms="q" x-on:input="apply()" placeholder="{{ __('Поиск по ID или проекту…') }}" aria-label="{{ __('Поиск по токенам') }}">
            <select class="nk-select" style="max-width:220px" x-model="status" x-on:change="apply()" aria-label="{{ __('Статус токена') }}">
                <option value="all">{{ __('Все статусы') }}</option>
                <option value="active">{{ __('Активен') }}</option>
                <option value="completed">{{ __('Погашен') }}</option>
            </select>
            <span class="spacer"></span>
            <span class="nk-muted" style="font-size:13px"><span x-text="found"></span> {{ __('из') }} <span x-text="total"></span></span>
        </div>
        <p class="nk-mobile-scroll-hint">{{ __('На узком экране таблицу можно прокручивать по горизонтали.') }}</p>
        <div class="nk-table-wrap" role="region" aria-label="{{ __('Токены эффекта; прокручиваемая таблица') }}" tabindex="0" style="border:none">
            <table class="nk-table">
                <thead>
                    <tr>
                        <th>{{ __('ID') }}</th>
                        <th>{{ __('Проект-источник') }}</th>
                        <th>{{ __('Тип эффекта') }}</th>
                        <th class="nk-right">{{ __('Объём') }}</th>
                        <th>{{ __('Выпущен') }}</th>
                        <th>{{ __('Действует до') }}</th>
                        <th>{{ __('Статус') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tokens as $token)
                        <tr data-filter-item data-filter-text="{{ $token['id'] }} {{ $token['project'] }} {{ $token['type'] }}" data-filter-status="{{ $token['status'] }}">
                            <td class="nk-mono">{{ $token['id'] }}</td>
                            <td class="strong">{{ $token['project'] }}</td>
                            <td>{{ $token['type'] }}</td>
                            <td class="nk-right num">{{ $token['volume'] }}</td>
                            <td class="num">{{ $token['issued'] }}</td>
                            <td class="num">{{ $token['expires'] }}</td>
                            <td><x-nexus-badge :status="$token['status']" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="nk-card-note" x-show="found === 0" x-cloak>{{ __('Токенов не найдено — измените фильтры.') }}</div>
    </div>
@endsection
