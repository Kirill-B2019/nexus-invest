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
        :crumbs="[['Личный кабинет', route('lk')], ['Администратор'], ['Модерация']]" />

    <div class="nk-card">
        <div class="nk-toolbar" x-data="nkFilter()">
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
        <div class="nk-table-wrap" style="border:none">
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
                                <div class="nk-flex" style="justify-content:flex-end;gap:6px">
                                    <button class="nk-btn ghost sm"><x-nexus-icon name="eye" :size="14" /></button>
                                    <button class="nk-btn primary sm" title="{{ __('Одобрить') }}"><x-nexus-icon name="check" :size="14" /></button>
                                    <button class="nk-btn danger sm" title="{{ __('Отклонить') }}"><x-nexus-icon name="x" :size="14" /></button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="nk-card-note" x-show="found === 0" x-cloak>{{ __('Заявок не найдено — измените фильтры.') }}</div>
    </div>
@endsection
