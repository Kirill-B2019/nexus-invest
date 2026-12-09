{{--
|НЕКСУС ЛК 2026-12-07 Аналитика рынка (аналитик).
| Маршрут: lk.dashboard.analyst → App\Http\Controllers\App\AnalystController::dashboard
| Переменные: $kpis, $volumeByMonth (m/v), $segments (label/value/tone), $topProjects
| Подключение: IndicatorSource, CfaMarketRu, RwaGlobal, SmeFinance.
--}}
@extends('layouts.nexus.lk')

@section('nkTitle', 'Аналитика рынка')

@section('nkContent')
    <x-nexus-demo />

    <x-nexus-page-header
        title="{{ __('Аналитика рынка') }}"
        subtitle="{{ __('Макро-индикаторы платформы, структура по сегментам и лидеры каталога. Данные обновляются по расписанию indicators:refresh.') }}"
        :crumbs="[['Личный кабинет', route('lk')], ['Аналитик']]" />

    <div class="nk-grid cols-4 nk-mb-3">
        @foreach ($kpis as $kpi)
            <x-nexus-stat :label="$kpi['label']" :value="$kpi['value']" :suffix="$kpi['suffix'] ?? null" :delta="$kpi['delta'] ?? null" :trend="$kpi['trend'] ?? 'flat'" />
        @endforeach
    </div>

    <div class="nk-grid cols-2 nk-mb-3">
        <div class="nk-card">
            <div class="nk-card-title">{{ __('Объём рынка ЦФА, млрд ₽') }}</div>
            <div class="nk-bars" role="img" aria-label="{{ __('Объём рынка ЦФА по месяцам: :values млрд рублей', ['values' => implode(', ', array_column($volumeByMonth, 'v'))]) }}">
                @foreach ($volumeByMonth as $i => $row)
                    <div class="bar" title="{{ $row['m'] }}: {{ $row['v'] }} {{ __('млрд ₽') }}" aria-hidden="true" @if($i === count($volumeByMonth) - 1) data-tone="teal" @endif>
                        <i style="height: {{ round($row['v'] / max(...array_column($volumeByMonth, 'v')) * 100) }}%"></i>
                        <span class="cap">{{ $row['m'] }}</span>
                    </div>
                @endforeach
            </div>
            <p class="nk-card-note">{{ __('Рост +8,2% м/м. Источник: сводные данные платформы и публичные реестры.') }}</p>
        </div>
        <div class="nk-card">
            <div class="nk-card-title">{{ __('Структура по сегментам') }}</div>
            <div class="nk-scale">
                @foreach ($segments as $row)
                    <div class="nk-scale-row">
                        <span>{{ $row['label'] }}</span>
                        <span class="nk-progress" @if($row['tone'] !== 'muted') data-tone="{{ $row['tone'] }}" @endif><i style="width: {{ $row['value'] }}%"></i></span>
                        <span class="val">{{ $row['value'] }}%</span>
                    </div>
                @endforeach
            </div>
            <p class="nk-card-note">{{ __('Доли в общем объёме активных сделок за ноябрь 2026.') }}</p>
        </div>
    </div>

    <div class="nk-card">
        <div class="nk-card-title">{{ __('Лидеры каталога') }}
            <a href="{{ route('lk.projects.all') }}" class="link">{{ __('Каталог') }}</a>
        </div>
        <p class="nk-mobile-scroll-hint">{{ __('На узком экране таблицу можно прокручивать по горизонтали.') }}</p>
        <div class="nk-table-wrap" role="region" aria-label="{{ __('Лидеры каталога; прокручиваемая таблица') }}" tabindex="0" style="border:none">
            <table class="nk-table">
                <thead>
                    <tr>
                        <th>{{ __('Проект') }}</th>
                        <th>{{ __('Сегмент') }}</th>
                        <th class="nk-right">{{ __('Объём') }}</th>
                        <th class="nk-right">{{ __('Доходность') }}</th>
                        <th style="min-width:160px">{{ __('Сбор') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($topProjects as $project)
                        <tr>
                            <td class="strong">{{ $project['name'] }}</td>
                            <td>{{ $project['segment'] }}</td>
                            <td class="nk-right num">{{ $project['amount'] }}</td>
                            <td class="nk-right num" style="color:var(--lime)">{{ $project['yield'] }}</td>
                            <td><x-nexus-progress :value="$project['progress']" show-value="false" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
