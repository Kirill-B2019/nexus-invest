{{--
|НЕКСУС ЛК 2026-12-07 Дашборд платформы (администратор).
| Маршрут: lk.dashboard.admin → App\Http\Controllers\App\DashboardController::admin
| Переменные: $kpis, $queues (name/count/sla/route), $health (k/v)
--}}
@extends('layouts.nexus.lk')

@section('nkTitle', 'Дашборд платформы')

@section('nkContent')
    <x-nexus-demo />

    <x-nexus-page-header
        title="{{ __('Дашборд платформы') }}"
        subtitle="Операционное состояние: очереди обработки, здоровье систем и ключевые метрики."
        :crumbs="[['Личный кабинет', route('lk')], ['Администратор']]">
        <x-slot:actions>
            <a href="{{ route('lk.admin.projects.moderation.index') }}" class="nk-btn primary">{{ __('Очередь модерации') }}</a>
        </x-slot:actions>
    </x-nexus-page-header>

    <div class="nk-grid cols-4 nk-mb-3">
        @foreach ($kpis as $kpi)
            <x-nexus-stat :label="$kpi['label']" :value="$kpi['value']" :suffix="$kpi['suffix'] ?? null" :delta="$kpi['delta'] ?? null" :trend="$kpi['trend'] ?? 'flat'" />
        @endforeach
    </div>

    <div class="nk-grid sidebar-2">
        <div class="nk-card">
            <div class="nk-card-title">{{ __('Очереди обработки') }}</div>
            <div class="nk-list">
                @foreach ($queues as $queue)
                    <div class="nk-row">
                        <x-nexus-ico-tile tone="purple" icon="clock" />
                        <div class="nk-row-main">
                            <div class="nk-row-title">{{ $queue['name'] }}</div>
                            <div class="nk-row-meta">{{ __('SLA:') }} {{ $queue['sla'] }}</div>
                        </div>
                        <div class="nk-row-side">
                            <span class="nk-nav-badge" style="position:static">{{ $queue['count'] }}</span>
                            @if ($queue['route'])
                                <a href="{{ route($queue['route']) }}" class="nk-btn ghost sm">{{ __('Открыть') }}</a>
                            @else
                                <span class="nk-badge" data-tone="amber">{{ __('Заглушка') }}</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="nk-card-title nk-mt-3">{{ __('Новая регистрация (30 дней)') }}</div>
            <div class="nk-bars" style="height:110px" role="img" aria-label="{{ __('Новая регистрация за 30 дней; значения графика демонстрационные') }}">
                <div class="bar"><i style="height:42%"></i><span class="cap">Н1</span></div>
                <div class="bar"><i style="height:55%"></i><span class="cap">Н2</span></div>
                <div class="bar"><i style="height:38%"></i><span class="cap">Н3</span></div>
                <div class="bar"><i style="height:64%"></i><span class="cap">Н4</span></div>
                <div class="bar"><i style="height:70%"></i><span class="cap">Н5</span></div>
                <div class="bar" data-tone="teal"><i style="height:82%"></i><span class="cap">Н6</span></div>
            </div>
        </div>

        <div style="display:flex;flex-direction:column;gap:14px">
            <div class="nk-card">
                <div class="nk-card-title">{{ __('Здоровье систем') }}</div>
                <x-nexus-kpi :rows="$health" />
            </div>
            <div class="nk-card">
                <div class="nk-card-title">{{ __('Роли платформы') }}</div>
                <div class="nk-scale">
                    <div class="nk-scale-row"><span>{{ __('Инвесторы') }}</span><span class="nk-progress" data-tone><i style="width:53%"></i></span><span class="val">218</span></div>
                    <div class="nk-scale-row"><span>{{ __('Покупатели') }}</span><span class="nk-progress" data-tone="teal"><i style="width:23%"></i></span><span class="val">96</span></div>
                    <div class="nk-scale-row"><span>{{ __('Инициаторы') }}</span><span class="nk-progress" data-tone="purple"><i style="width:16%"></i></span><span class="val">64</span></div>
                    <div class="nk-scale-row"><span>{{ __('Прочие') }}</span><span class="nk-progress"><i style="width:6%"></i></span><span class="val">25</span></div>
                </div>
                <a href="{{ route('lk.admin.roles.users') }}" class="nk-link nk-mt-2" style="display:inline-block;font-size:13px">{{ __('Пользователи и роли') }}</a>
            </div>
        </div>
    </div>
@endsection
