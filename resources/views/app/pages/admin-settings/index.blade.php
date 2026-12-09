@extends('layouts.nexus.lk')

@section('nkTitle', 'Настройки')

@section('nkContent')
    @php
        $user = auth()->user();
        $canManageAdmin = app(\App\Services\LkRoleSwitchService::class)->hasEffectiveManagementAccess($user);
    @endphp

    <x-nexus-page-header
        title="{{ __('Настройки') }}"
        subtitle="{{ __('Откройте доступный раздел управления платформой.') }}"
        :crumbs="[['Личный кабинет', route('lk')], ['Настройки']]">
    </x-nexus-page-header>

    <div class="nk-grid cols-3">
        @if ($canManageAdmin && ($user->hasRole('super-admin') || $user->can('manage-dictionaries')))
            <section class="nk-card">
                <h2 class="nk-card-title">{{ __('Общие') }}</h2>
                <p class="nk-muted">{{ __('Системные справочники и классификаторы платформы.') }}</p>
                <a href="{{ route('lk.admin.settings.dictionaries.index') }}" class="nk-btn outline sm">
                    {{ __('Справочники') }}
                </a>
            </section>
        @endif

        @if ($canManageAdmin && ($user->hasRole('super-admin') || $user->hasRole('admin') || $user->hasRole('roles-admin')))
            <section class="nk-card">
                <h2 class="nk-card-title">{{ __('Пользователи и доступ') }}</h2>
                <p class="nk-muted">{{ $user->hasRole('super-admin') ? __('Управление пользователями, ролями и разрешениями.') : __('Управление пользователями и стандартными ролями кабинета.') }}</p>
                <div class="nk-flex nk-wrap">
                    <a href="{{ route('lk.admin.roles.users') }}" class="nk-btn outline sm">{{ __('Пользователи') }}</a>
                    @if ($user->hasRole('super-admin'))
                        <a href="{{ route('lk.admin.roles.roles') }}" class="nk-btn outline sm">{{ __('Роли') }}</a>
                        <a href="{{ route('lk.admin.roles.permissions') }}" class="nk-btn outline sm">{{ __('Разрешения') }}</a>
                    @endif
                </div>
            </section>
        @endif

        @if ($canManageAdmin && ($user->hasRole('super-admin') || $user->can('manage-notifications')))
            <section class="nk-card">
                <h2 class="nk-card-title">{{ __('Уведомления') }}</h2>
                <p class="nk-muted">{{ __('Просмотр и создание системных уведомлений.') }}</p>
                <a href="{{ route('lk.admin.notifications.index') }}" class="nk-btn outline sm">
                    {{ __('Открыть раздел') }}
                </a>
            </section>
        @endif

        @if ($canManageAdmin && ($user->hasRole('super-admin') || $user->can('update-news-feed') || $user->can('manage-news')))
            <section class="nk-card">
                <h2 class="nk-card-title">{{ __('Новости') }}</h2>
                <p class="nk-muted">{{ __('Управление новостной лентой платформы.') }}</p>
                <a href="{{ route('lk.admin.news-feed.index') }}" class="nk-btn outline sm">
                    {{ __('Открыть раздел') }}
                </a>
            </section>
        @endif

        @if ($canManageAdmin && config('lk.messenger_enabled') && ($user->hasRole('super-admin') || $user->hasRole('messenger-admin')))
            <section class="nk-card">
                <h2 class="nk-card-title">{{ __('Мессенджер') }}</h2>
                <p class="nk-muted">{{ __('Настройка доступа пользователей к мессенджеру.') }}</p>
                <a href="{{ route('lk.admin.messenger') }}" class="nk-btn outline sm">
                    {{ __('Открыть раздел') }}
                </a>
            </section>
        @endif

        @if ($canManageAdmin && ($user->hasRole('super-admin') || $user->can('moderate-projects')))
            <section class="nk-card">
                <h2 class="nk-card-title">{{ __('Проекты') }}</h2>
                <p class="nk-muted">{{ __('Рассмотрение заявок, отправленных инициаторами.') }}</p>
                <a href="{{ route('lk.admin.projects.moderation.index') }}" class="nk-btn outline sm">
                    {{ __('Модерация проектов') }}
                </a>
            </section>
        @endif

        @unless (
            $canManageAdmin
        )
            <div class="nk-card">
                <p class="nk-muted">{{ __('Для вашей учётной записи нет доступных разделов управления.') }}</p>
            </div>
        @endunless
    </div>
@endsection
