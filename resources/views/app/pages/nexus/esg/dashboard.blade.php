{{--
|НЕКСУС ЛК 2026-12-07 Дашборд ESG-участника.
| Маршрут: lk.dashboard.esg → App\Http\Controllers\App\DashboardController::esg
| Переменные: $stats (assessed_month/pending/avg_rating/green_share), $ratingTrend (m/v)
--}}
@extends('layouts.nexus.lk')

@section('nkTitle', 'Дашборд ESG')

@section('nkContent')
    <x-nexus-demo />

    <x-nexus-page-header
        title="Добрый день, {{ auth()->user()?->name ?? __('ESG-участник') }}"
        subtitle="Оценки инициатив, доля «зелёных» активов платформы и методика ESG."
        :crumbs="[['Личный кабинет', route('lk')], ['ESG-участник']]">
        <x-slot:actions>
            <a href="{{ route('lk.esg.registry') }}" class="nk-btn outline">{{ __('Реестр инициатив') }}</a>
            <a href="{{ route('lk.esg.assessment') }}" class="nk-btn primary">{{ __('Новая оценка') }}</a>
        </x-slot:actions>
    </x-nexus-page-header>

    <div class="nk-grid cols-4 nk-mb-3">
        <x-nexus-stat label="Оценок за месяц" :value="$stats['assessed_month']" delta="+3 к октябрю" trend="up" />
        <x-nexus-stat label="Ожидают оценки" :value="$stats['pending']" note="SLA — 5 рабочих дней" />
        <x-nexus-stat label="Средний рейтинг" :value="$stats['avg_rating']" delta="шкала A–E" trend="flat" />
        <x-nexus-stat label="Доля «зелёных» активов" :value="$stats['green_share']" suffix="%" delta="+4 п.п. за квартал" trend="up" />
    </div>

    <div class="nk-grid sidebar-2">
        <div class="nk-card">
            <div class="nk-card-title">
                {{ __('Динамика «зелёной» доли, %') }}
                <a href="{{ route('lk.esg.registry') }}" class="link">{{ __('Реестр') }}</a>
            </div>
            <div class="nk-bars" role="img" aria-label="{{ __('Динамика зелёной доли с июня по ноябрь: :values процентов', ['values' => implode(', ', array_column($ratingTrend, 'v'))]) }}">
                @foreach ($ratingTrend as $i => $row)
                    <div class="bar" aria-hidden="true" @if($i === count($ratingTrend) - 1) data-tone="teal" @endif>
                        <i style="height: {{ $row['v'] }}%"></i>
                        <span class="cap">{{ $row['m'] }}</span>
                    </div>
                @endforeach
            </div>
            <p class="nk-card-note">{{ __('Доля проектов с ESG-рейтингом B+ и выше в общем объёме платформы.') }}</p>
        </div>

        <div style="display:flex;flex-direction:column;gap:14px">
            <div class="nk-card is-elevated">
                <div class="nk-card-title">{{ __('Методика оценки') }}</div>
                <div class="nk-scale">
                    <div class="nk-scale-row"><span>E — Экология</span><span class="nk-progress" data-tone="teal"><i style="width:40%"></i></span><span class="val">40%</span></div>
                    <div class="nk-scale-row"><span>S — Социальная сфера</span><span class="nk-progress" data-tone><i style="width:35%"></i></span><span class="val">35%</span></div>
                    <div class="nk-scale-row"><span>G — Управление</span><span class="nk-progress" data-tone="purple"><i style="width:25%"></i></span><span class="val">25%</span></div>
                </div>
                <a href="{{ route('lk.esg.assessment') }}" class="nk-link nk-mt-2" style="display:inline-block;font-size:13px">{{ __('Критерии оценки') }}</a>
            </div>
            <div class="nk-card">
                <div class="nk-card-title">{{ __('Последние оценки') }}</div>
                <div class="nk-list">
                    <div class="nk-row">
                        <div class="nk-row-main">
                            <div class="nk-row-title">{{ __('Солнечная станция «Заря»') }}</div>
                            <div class="nk-row-meta">28.11.2026</div>
                        </div>
                        <x-nexus-badge tone="lime" label="A" />
                    </div>
                    <div class="nk-row">
                        <div class="nk-row-main">
                            <div class="nk-row-title">{{ __('Межпоселковый газопровод') }}</div>
                            <div class="nk-row-meta">02.12.2026</div>
                        </div>
                        <x-nexus-badge tone="teal" label="B+" />
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
