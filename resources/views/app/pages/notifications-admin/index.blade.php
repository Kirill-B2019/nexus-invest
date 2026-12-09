@extends('layouts.nexus.lk')

@section('nkTitle', 'Управление уведомлениями')

@section('nkContent')
    <x-nexus-page-header
        title="{{ __('Управление уведомлениями') }}"
        subtitle="{{ __('Создавайте уведомления для пользователей личного кабинета и выбирайте целевую аудиторию.') }}"
        :crumbs="[['Личный кабинет', route('lk')], ['Настройки', route('lk.admin.settings.index')], ['Уведомления']]">
        <x-slot:actions>
            <a href="{{ route('lk.admin.notifications.create') }}" class="nk-btn primary">
                <x-nexus-icon name="plus" :size="16" /> {{ __('Создать уведомление') }}
            </a>
        </x-slot:actions>
    </x-nexus-page-header>

    <section class="nk-card">
        <div class="nk-card-title">{{ __('Рассылка уведомлений') }}</div>
        <p class="nk-muted" style="font-size:14px;max-width:760px">
            {{ __('Уведомления отображаются в колокольчике и на странице «Уведомления». При создании можно выбрать всех пользователей с доступом в ЛК, отдельную роль или конкретного пользователя.') }}
        </p>
        <a href="{{ route('lk.admin.notifications.create') }}" class="nk-btn outline nk-mt-2">
            {{ __('Перейти к созданию') }}
        </a>
    </section>
@endsection
