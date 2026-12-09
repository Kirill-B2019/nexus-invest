{{--
|НЕКСУС ЛК 2026-12-07 Дашборд эксперта.
| Маршрут: lk.dashboard.expert → App\Http\Controllers\App\DashboardController::expert
| Переменные: $stats (in_work/new/done_month/sla), $tasks (задания)
| Подключение: заявки на экспертизу, SLA-агрегаты.
--}}
@extends('layouts.nexus.lk')

@section('nkTitle', 'Дашборд эксперта')

@section('nkContent')
    <x-nexus-demo />

    <x-nexus-page-header
        title="Добрый день, {{ auth()->user()?->name ?? __('эксперт') }}"
        subtitle="Очередь заданий на оценку, сроки (SLA) и качество экспертизы."
        :crumbs="[['Личный кабинет', route('lk')], ['Эксперт']]">
        <x-slot:actions>
            <a href="{{ route('lk.expert.queue') }}" class="nk-btn primary">{{ __('К заданиям') }}</a>
        </x-slot:actions>
    </x-nexus-page-header>

    <div class="nk-grid cols-4 nk-mb-3">
        <x-nexus-stat label="Заданий в работе" :value="$stats['in_work']" note="срок — 7 рабочих дней" />
        <x-nexus-stat label="Новых назначений" :value="$stats['new']" delta="за последнюю неделю" trend="flat" />
        <x-nexus-stat label="Завершено за месяц" :value="$stats['done_month']" delta="+2 к октябрю" trend="up" />
        <x-nexus-stat label="Соблюдение SLA" :value="$stats['sla']" suffix="%" delta="цель ≥ 90%" trend="up" />
    </div>

    <div class="nk-grid sidebar-2">
        <div class="nk-card">
            <div class="nk-card-title">
                {{ __('Актуальные задания') }}
                <a href="{{ route('lk.expert.queue') }}" class="link">{{ __('Вся очередь') }}</a>
            </div>
            <p class="nk-mobile-scroll-hint">{{ __('На узком экране таблицу можно прокручивать по горизонтали.') }}</p>
            <div class="nk-table-wrap" role="region" aria-label="{{ __('Актуальные задания; прокручиваемая таблица') }}" tabindex="0" style="border:none">
                <table class="nk-table">
                    <thead>
                        <tr>
                            <th>{{ __('Проект') }}</th>
                            <th>{{ __('Сумма') }}</th>
                            <th>{{ __('Дедлайн') }}</th>
                            <th>{{ __('Статус') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach (array_slice($tasks, 0, 3) as $task)
                            <tr>
                                <td class="strong">
                                    <a href="{{ route('lk.expert.review', $task['id']) }}" style="color:#fff">{{ $task['name'] }}</a>
                                    <div class="nk-row-meta">{{ $task['initiator'] }} · {{ $task['docs'] }} {{ __('документов') }}</div>
                                </td>
                                <td class="num">{{ $task['amount'] }}</td>
                                <td class="num" @if($task['status'] === 'overdue') style="color:var(--rose)" @endif>{{ $task['deadline'] }}</td>
                                <td><x-nexus-badge :status="$task['status']" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div style="display:flex;flex-direction:column;gap:14px">
            <div class="nk-card">
                <div class="nk-card-title">{{ __('Качество экспертизы') }}</div>
                <x-nexus-kpi :rows="[
                    ['k' => __('Отклонено комиссией'), 'v' => '0 из 11'],
                    ['k' => __('Средний срок оценки'), 'v' => '5,2 дн.'],
                    ['k' => __('Повторные запросы документов'), 'v' => '0,6 / заявка'],
                    ['k' => __('Рейтинг у инициаторов'), 'v' => '4,8 / 5'],
                ]" />
            </div>
            <div class="nk-card">
                <div class="nk-card-title">{{ __('Методики') }}</div>
                <p class="nk-muted" style="font-size:13.5px;margin:0 0 12px">
                    {{ __('Чек-лист оценки, справочник критериев и шаблон заключения — в рабочем месте экспертизы.') }}
                </p>
                <a href="{{ route('lk.expert.review') }}" class="nk-btn outline sm"><x-nexus-icon name="book" :size="14" /> {{ __('Открыть методику') }}</a>
            </div>
        </div>
    </div>
@endsection
