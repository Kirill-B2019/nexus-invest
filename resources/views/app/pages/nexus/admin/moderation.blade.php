{{--
|НЕКСУС ЛК 2026-12-07 Модерация проектов (администратор).
| Маршрут: lk.admin.moderation → App\Http\Controllers\App\AdminController::moderation
| Переменные: $queue (id/name/org/amount/submitted/docs/status)
| Действия (одобрить/отклонить) — существующие POST-маршруты модерации репо;
| здесь — целевой UX очереди.
--}}
@extends('layouts.nexus.lk')

@section('nkTitle', 'Модерация проектов')

@section('nkContent')
    <x-nexus-demo />

    <x-nexus-page-header
        title="{{ __('Модерация проектов') }}"
        subtitle="{{ __('Заявки, отправленные инициаторами. Модерация — до 3 рабочих дней, далее заявка уходит эксперту.') }}"
        :crumbs="[['Личный кабинет', route('lk')], ['Администратор'], ['Модерация']]">
        <x-slot:actions>
            <a href="{{ route('lk.admin.projects.moderation.index') }}" class="nk-btn primary">
                <x-nexus-icon name="check" :size="16" /> {{ __('Открыть рабочую очередь') }}
            </a>
        </x-slot:actions>
    </x-nexus-page-header>

    <div class="nk-card" x-data="nkFilter()">
        <div class="nk-toolbar">
            <input type="search" class="nk-input" x-model.debounce.300ms="q" x-on:input="apply()" placeholder="{{ __('Поиск по проекту или организации…') }}" aria-label="{{ __('Поиск по очереди') }}">
            <select class="nk-select" style="max-width:210px" x-model="status" x-on:change="apply()" aria-label="{{ __('Статус заявки') }}">
                <option value="all">{{ __('Все статусы') }}</option>
                <option value="new">{{ __('Новые') }}</option>
                <option value="moderation">{{ __('На модерации') }}</option>
                <option value="rejected">{{ __('Отклонённые') }}</option>
            </select>
            <span class="spacer"></span>
            <span class="nk-muted" style="font-size:13px"><span x-text="found"></span> {{ __('из') }} <span x-text="total"></span></span>
        </div>
        <p class="nk-mobile-scroll-hint">{{ __('На узком экране таблицу можно прокручивать по горизонтали.') }}</p>
        <div class="nk-table-wrap" role="region" aria-label="{{ __('Очередь модерации; прокручиваемая таблица') }}" tabindex="0" style="border:none">
            <table class="nk-table">
                <thead>
                    <tr>
                        <th>{{ __('Проект') }}</th>
                        <th>{{ __('Организация') }}</th>
                        <th class="nk-right">{{ __('Сумма') }}</th>
                        <th>{{ __('Подан') }}</th>
                        <th>{{ __('Документы') }}</th>
                        <th>{{ __('Статус') }}</th>
                        <th class="nk-right">{{ __('Действия') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($queue as $item)
                        <tr data-filter-item data-filter-text="{{ $item['name'] }} {{ $item['org'] }}" data-filter-status="{{ $item['status'] }}">
                            <td class="strong">№{{ $item['id'] }} · {{ $item['name'] }}</td>
                            <td>{{ $item['org'] }}</td>
                            <td class="nk-right num">{{ $item['amount'] }}</td>
                            <td class="num">{{ $item['submitted'] }}</td>
                            <td><span class="nk-chip">{{ $item['docs'] }} {{ __('шт.') }}</span></td>
                            <td><x-nexus-badge :status="$item['status']" /></td>
                            <td class="nk-right">
                                <a href="{{ route('lk.admin.projects.moderation.index') }}" class="nk-btn outline sm">
                                    <x-nexus-icon name="eye" :size="14" /> {{ __('К рабочей очереди') }}
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="nk-card-note" x-show="found === 0" x-cloak>{{ __('Заявок не найдено — измените фильтры.') }}</div>
    </div>
@endsection
