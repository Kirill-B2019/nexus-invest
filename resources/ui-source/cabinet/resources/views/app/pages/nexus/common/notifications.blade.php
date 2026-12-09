{{--
|НЕКСУС ЛК 2026-12-07 Уведомления (тёмная тема НЕКСУС).
| Маршрут: lk.notifications.index → App\Http\Controllers\App\NotificationsController::index (существующий).
|
| ВНИМАНИЕ: NotificationsController возвращает прежний view. Для перехода на
| тёмную версию замените view в контроллере на этот шаблон, передав $items
| (unread/тип/текст/дата) и $unreadCount. Кнопки «Прочитать все» — POST
| route('lk.notifications.mark-all-read').
--}}
@extends('layouts.nexus.lk')

@section('nkTitle', 'Уведомления')

@section('nkContent')
    <x-nexus-demo text="{{ __('Демо-список. Подключите $items из NotificationsController (см. комментарий вверху файла).') }}" />

    <x-nexus-page-header
        title="{{ __('Уведомления') }}"
        subtitle="{{ __('События сделок, статусы проектов, сообщения комплаенса и платёжные напоминания.') }}"
        :crumbs="[['Личный кабинет', route('lk')], ['Уведомления']]">
        <x-slot:actions>
            <form method="POST" action="{{ Route::has('lk.notifications.mark-all-read') ? route('lk.notifications.mark-all-read') : '#' }}">
                @csrf
                <button type="submit" class="nk-btn outline">{{ __('Прочитать все') }}</button>
            </form>
        </x-slot:actions>
    </x-nexus-page-header>

    <div class="nk-card" x-data="nkFilter()">
        <div class="nk-toolbar">
            <input type="search" class="nk-input" x-model.debounce.300ms="q" x-on:input="apply()" placeholder="{{ __('Поиск по уведомлениям…') }}" aria-label="{{ __('Поиск по уведомлениям') }}">
            <select class="nk-select" style="max-width:210px" x-model="status" x-on:change="apply()" aria-label="{{ __('Тип уведомления') }}">
                <option value="all">{{ __('Все') }}</option>
                <option value="unread">{{ __('Непрочитанные') }}</option>
                <option value="payment">{{ __('Платежи') }}</option>
                <option value="project">{{ __('Проекты') }}</option>
            </select>
            <span class="spacer"></span>
            <span class="nk-muted" style="font-size:13px"><span x-text="found"></span> {{ __('из') }} <span x-text="total"></span></span>
        </div>
        <div class="nk-list">
            <div class="nk-row is-unread" data-filter-item data-filter-text="отчёт по проекту готов межпоселковый газопровод" data-filter-status="project" style="background:rgba(197,255,65,.05);border-radius:12px">
                <x-nexus-ico-tile tone="lime" icon="doc" />
                <div class="nk-row-main">
                    <div class="nk-row-title">{{ __('Отчёт по проекту готов') }}</div>
                    <div class="nk-row-meta">{{ __('Межпоселковый газопровод — 2 минуты назад') }}</div>
                </div>
                <span class="nk-dot" data-tone="lime" title="{{ __('Непрочитано') }}"></span>
            </div>
            <div class="nk-row is-unread" data-filter-item data-filter-text="платёж подтверждён дивиденды q1" data-filter-status="payment" style="background:rgba(197,255,65,.05);border-radius:12px">
                <x-nexus-ico-tile tone="teal" icon="wallet" />
                <div class="nk-row-main">
                    <div class="nk-row-title">{{ __('Платёж подтверждён') }}</div>
                    <div class="nk-row-meta">{{ __('Дивиденды за Q1 зачислены на кошелёк') }}</div>
                </div>
                <span class="nk-dot" data-tone="lime" title="{{ __('Непрочитано') }}"></span>
            </div>
            <div class="nk-row" data-filter-item data-filter-text="напоминание о вебинаре токенизация эффектов" data-filter-status="event">
                <x-nexus-ico-tile tone="purple" icon="calendar" />
                <div class="nk-row-main">
                    <div class="nk-row-title">{{ __('Напоминание о вебинаре') }}</div>
                    <div class="nk-row-meta">{{ __('Завтра, 12:00 — «Токенизация эффектов»') }}</div>
                </div>
            </div>
            <div class="nk-row" data-filter-item data-filter-text="проект одобрен модерацией хаб м-4" data-filter-status="project">
                <x-nexus-ico-tile tone="lime" icon="check" />
                <div class="nk-row-main">
                    <div class="nk-row-title">{{ __('Проект одобрен модерацией') }}</div>
                    <div class="nk-row-meta">{{ __('Хаб М-4/ЦКАД — переходит к экспертной оценке') }}</div>
                </div>
            </div>
            <div class="nk-row" data-filter-item data-filter-text="новое сообщение в чате сделки" data-filter-status="message">
                <x-nexus-ico-tile tone="sky" icon="chat" />
                <div class="nk-row-main">
                    <div class="nk-row-title">{{ __('Новое сообщение в чате сделки') }}</div>
                    <div class="nk-row-meta">{{ __('Комплаенс-служба — вчера, 19:44') }}</div>
                </div>
            </div>
        </div>
        <div class="nk-card-note" x-show="found === 0" x-cloak>{{ __('Уведомлений не найдено.') }}</div>
    </div>
@endsection
