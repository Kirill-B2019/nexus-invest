{{--
|НЕКСУС ЛК: демонстрационная отчётность инициатора.
| Данные и форма не сохраняются; реальные отчёты пока не подключены.
--}}
@extends('layouts.nexus.lk')

@section('nkTitle', 'Отчётность инициатора')

@section('nkContent')
    <x-nexus-demo text="{{ __('Отчёты и показатели демонстрационные. Создание, загрузка документов и отправка на верификацию пока не подключены.') }}" />

    <x-nexus-page-header
        title="{{ __('Отчётность') }}"
        subtitle="{{ __('Периодическая отчётность по проектам: целевое использование средств, операционные показатели и верификация.') }}"
        :crumbs="[['Личный кабинет', route('lk')], ['Инициатор'], ['Отчётность']]">
        <x-slot:actions>
            <button type="button" class="nk-btn primary" disabled title="{{ __('Создание отчёта недоступно в демо-режиме') }}">
                <x-nexus-icon name="upload" :size="16" /> {{ __('Новый отчёт · демо') }}
            </button>
        </x-slot:actions>
    </x-nexus-page-header>

    <div class="nk-grid sidebar-2">
        <div class="nk-card">
            <div class="nk-card-title">{{ __('Отчёты по проектам') }}</div>
            <p class="nk-mobile-scroll-hint">{{ __('На узком экране таблицу можно прокручивать по горизонтали.') }}</p>
            <div class="nk-table-wrap" role="region" aria-label="{{ __('Отчёты по проектам; прокручиваемая таблица') }}" tabindex="0" style="border:none">
                <table class="nk-table">
                    <thead>
                        <tr>
                            <th>{{ __('Отчёт') }}</th>
                            <th>{{ __('Проект') }}</th>
                            <th>{{ __('Период') }}</th>
                            <th>{{ __('Статус') }}</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($reports as $report)
                            <tr>
                                <td class="strong">
                                    {{ $report['name'] }}
                                    <div class="nk-row-meta">{{ $report['detail'] }}</div>
                                </td>
                                <td>{{ $report['project'] }}</td>
                                <td class="num">{{ $report['period'] }}</td>
                                <td><x-nexus-badge :tone="$report['tone']" :label="$report['status']" /></td>
                                <td class="nk-right">
                                    @if ($report['action'])
                                        <button type="button" class="nk-btn ghost sm" disabled>{{ $report['action'] }} · демо</button>
                                    @elseif ($report['tone'] === 'teal')
                                        <button type="button" class="nk-btn ghost sm" disabled aria-label="{{ __('Скачивание демо-отчёта недоступно') }}">
                                            <x-nexus-icon name="download" :size="14" />
                                        </button>
                                    @else
                                        <span class="nk-muted">{{ __('с 04.12') }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="nk-card">
            <div class="nk-card-title">{{ __('Новый отчёт') }} <x-nexus-badge tone="muted" label="демо" /></div>
            <fieldset disabled style="border:0;padding:0;margin:0">
                <div class="nk-field">
                    <label class="nk-label" for="report-project">{{ __('Проект') }}</label>
                    <select class="nk-select" id="report-project">
                        <option>{{ __('Приволжье-2 · этап 2') }}</option>
                        <option>{{ __('Сызрань-Терминал · этап 3') }}</option>
                    </select>
                </div>
                <div class="nk-field">
                    <label class="nk-label" for="report-type">{{ __('Тип отчёта') }}</label>
                    <select class="nk-select" id="report-type">
                        <option>{{ __('Целевое использование средств') }}</option>
                        <option>{{ __('Операционная отчётность') }}</option>
                    </select>
                </div>
                <div class="nk-field">
                    <label class="nk-label" for="report-period">{{ __('Период') }}</label>
                    <input class="nk-input" id="report-period" value="Ноябрь 2026">
                </div>
                <div class="nk-field">
                    <label class="nk-label" for="report-amount">{{ __('Освоено на конец периода, ₽') }}</label>
                    <input class="nk-input num" id="report-amount" value="9 480 000">
                </div>
                <div class="nk-field">
                    <span class="nk-label">{{ __('Документы') }}</span>
                    <label class="nk-btn outline" style="height:auto;padding:18px;flex-direction:column;cursor:not-allowed">
                        <x-nexus-icon name="upload" :size="22" />
                        {{ __('Выбор файлов недоступен в демо') }}
                        <input type="file" class="nk-sr-only" disabled multiple>
                    </label>
                    <span class="nk-hint">{{ __('Акты, счета и фотофиксация · до 50 МБ') }}</span>
                </div>
                <button type="button" class="nk-btn primary" style="width:100%;justify-content:center" disabled>
                    {{ __('Отправка недоступна в демо') }}
                </button>
            </fieldset>
            <p class="nk-card-note">{{ __('Реальные отчёты и вложения будут доступны после подключения верификации.') }}</p>
        </div>
    </div>
@endsection
