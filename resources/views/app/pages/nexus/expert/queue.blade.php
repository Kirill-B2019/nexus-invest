{{--
|НЕКСУС ЛК 2026-12-07 Очередь заданий на оценку (эксперт).
| Маршрут: lk.expert.queue → App\Http\Controllers\App\ExpertController::queue
| Переменные: $tasks (id/name/initiator/amount/deadline/status/priority/docs), $stats
--}}
@extends('layouts.nexus.lk')

@section('nkTitle', 'Задания на оценку')

@section('nkContent')
    <x-nexus-demo />

    <x-nexus-page-header
        title="{{ __('Задания на оценку') }}"
        subtitle="{{ __('Очередь заявок, назначенных вам. Дедлайн оценки — 7 рабочих дней с момента назначения.') }}"
        :crumbs="[['Личный кабинет', route('lk')], ['Эксперт'], ['Задания на оценку']]" />

    <div class="nk-grid cols-4 nk-mb-3">
        <x-nexus-stat label="В работе" :value="$stats['in_work']" />
        <x-nexus-stat label="Новые" :value="$stats['new']" />
        <x-nexus-stat label="Выполнено за месяц" :value="$stats['done_month']" />
        <x-nexus-stat label="SLA" :value="$stats['sla']" suffix="%" />
    </div>

    <div class="nk-card" x-data="nkFilter()">
        <div class="nk-toolbar">
            <input type="search" class="nk-input" x-model.debounce.300ms="q" x-on:input="apply()" placeholder="{{ __('Поиск по проекту или инициатору…') }}" aria-label="{{ __('Поиск по заданиям') }}">
            <select class="nk-select" style="max-width:220px" x-model="status" x-on:change="apply()" aria-label="{{ __('Статус задания') }}">
                <option value="all">{{ __('Все статусы') }}</option>
                <option value="new">{{ __('Новое') }}</option>
                <option value="in_progress">{{ __('В работе') }}</option>
                <option value="overdue">{{ __('Просрочено') }}</option>
            </select>
            <span class="spacer"></span>
            <span class="nk-muted" style="font-size:13px"><span x-text="found"></span> {{ __('из') }} <span x-text="total"></span></span>
        </div>
        <p class="nk-mobile-scroll-hint">{{ __('На узком экране таблицу можно прокручивать по горизонтали.') }}</p>
        <div class="nk-table-wrap" role="region" aria-label="{{ __('Задания на оценку; прокручиваемая таблица') }}" tabindex="0" style="border:none">
            <table class="nk-table">
                <thead>
                    <tr>
                        <th>{{ __('Проект') }}</th>
                        <th>{{ __('Инициатор') }}</th>
                        <th class="nk-right">{{ __('Сумма') }}</th>
                        <th>{{ __('Дедлайн') }}</th>
                        <th>{{ __('Приоритет') }}</th>
                        <th>{{ __('Статус') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tasks as $task)
                        <tr data-filter-item data-filter-text="{{ $task['name'] }} {{ $task['initiator'] }}" data-filter-status="{{ $task['status'] }}">
                            <td class="strong">{{ $task['name'] }}<div class="nk-row-meta">№{{ $task['id'] }} · {{ $task['docs'] }} {{ __('документов') }}</div></td>
                            <td>{{ $task['initiator'] }}</td>
                            <td class="nk-right num">{{ $task['amount'] }}</td>
                            <td class="num" @if($task['status'] === 'overdue') style="color:var(--rose);font-weight:700" @endif>{{ $task['deadline'] }}</td>
                            <td><x-nexus-badge tone="{{ $task['priority'] === 'Высокий' ? 'rose' : 'muted' }}" :label="$task['priority']" /></td>
                            <td><x-nexus-badge :status="$task['status']" /></td>
                            <td class="nk-right">
                                <a href="{{ route('lk.expert.review', $task['id']) }}" class="nk-btn ghost sm">{{ __('Открыть') }}</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="nk-card-note" x-show="found === 0" x-cloak>{{ __('Заданий не найдено — измените фильтры.') }}</div>
    </div>
@endsection
