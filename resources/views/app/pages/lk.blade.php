@extends('layouts.nexus.lk')

@section('nkTitle', 'Личный кабинет')

@section('nkContent')
    <x-nexus-page-header
        title="{{ __('Обзор кабинета') }}"
        subtitle="{{ __('Сводка по доступным разделам, задачам и событиям аккаунта.') }}"
        :crumbs="[['Личный кабинет']]">
    </x-nexus-page-header>

    <div class="nk-grid cols-3">
        @if ($hasInitiator)
            <section class="nk-card">
                <div class="nk-stat">
                    <div class="nk-stat-label">{{ __('Ваши проекты') }}</div>
                    <div class="nk-stat-value">{{ number_format($projectsCount, 0, ',', ' ') }}</div>
                </div>
                <a class="nk-btn outline" href="{{ route('lk.projects.my') }}">{{ __('Перейти к проектам') }}</a>
            </section>
        @endif
        <section class="nk-card">
            <div class="nk-stat">
                <div class="nk-stat-label">{{ __('Непрочитанные уведомления') }}</div>
                <div class="nk-stat-value">{{ number_format($unreadNotificationsCount, 0, ',', ' ') }}</div>
            </div>
            <a class="nk-btn outline" href="{{ route('lk.notifications.index', ['filter' => 'unread']) }}">{{ __('Открыть уведомления') }}</a>
        </section>
        <section class="nk-card">
            <div class="nk-stat">
                <div class="nk-stat-label">{{ __('Рабочие кабинеты') }}</div>
                <div class="nk-stat-value">{{ $roles->count() }}</div>
                <span class="nk-muted">{{ __('Ролевые разделы, доступные вашему аккаунту') }}</span>
            </div>
        </section>
    </div>

    @if ($effectiveRole === 'super-admin')
        <section class="nk-card nk-mt-2">
            <div class="nk-flex nk-wrap nk-justify-between">
                <div>
                    <h2>{{ __('Рабочий кабинет') }}</h2>
                    <p class="nk-muted">{{ __('Супер-администратор сохраняет полный доступ при переключении интерфейсов.') }}</p>
                </div>
                <form method="POST" action="{{ route('lk.switch-role') }}" class="nk-flex nk-wrap">
                    @csrf
                    <label class="nk-sr-only" for="nk-home-role">{{ __('Выберите рабочий кабинет') }}</label>
                    <select class="nk-select" id="nk-home-role" name="role">
                        @foreach (\App\Services\LkRoleSwitchService::SWITCHABLE_ROLES as $key => $label)
                            <option value="{{ $key }}" @selected($effectiveRole === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button class="nk-btn primary" type="submit">{{ __('Переключить') }}</button>
                </form>
            </div>
        </section>
    @endif

    <section class="nk-card nk-mt-2">
        <div class="nk-flex nk-wrap nk-justify-between">
            <div>
                <h2>{{ __('Доступные кабинеты') }}</h2>
                <p class="nk-muted">{{ __('Откройте рабочее пространство нужной роли.') }}</p>
            </div>
        </div>
        <div class="nk-grid cols-3">
            @forelse ($roles as $role)
                <a class="nk-card nk-card-link" href="{{ $role['route'] }}" @if ($role['current']) aria-current="page" @endif>
                    <div class="nk-flex nk-justify-between">
                        <h3>{{ __($role['label']) }}</h3>
                        @if ($role['current'])
                            <span class="nk-badge">{{ __('Текущий') }}</span>
                        @endif
                    </div>
                    <span class="nk-muted">{{ __('Открыть кабинет') }} <span aria-hidden="true">→</span></span>
                </a>
            @empty
                <p class="nk-muted">{{ __('Для аккаунта пока не назначены ролевые кабинеты.') }}</p>
            @endforelse
        </div>
    </section>

    <div class="nk-grid cols-2 nk-mt-2">
        <section class="nk-card">
            <div class="nk-flex nk-wrap nk-justify-between">
                <h2>{{ __('Требуют внимания') }}</h2>
                @if ($hasInitiator)
                    <a class="nk-btn ghost sm" href="{{ route('lk.projects.my') }}">{{ __('Все проекты') }}</a>
                @endif
            </div>
            @if ($attentionProjects->isNotEmpty())
                <div class="nk-list">
                    @foreach ($attentionProjects as $project)
                        <a class="nk-row" href="{{ route('lk.projects.edit', $project) }}">
                            <div class="nk-row-main">
                                <div class="nk-row-title">{{ $project->name ?: __('Проект без названия') }}</div>
                                <div class="nk-row-meta">
                                    {{ $project->moderation_comment ?: __('Проект отклонён и требует исправлений.') }}
                                </div>
                            </div>
                            <x-nexus-badge tone="rose" :label="__('Нужно исправить')" />
                        </a>
                    @endforeach
                </div>
            @else
                <p class="nk-muted">{{ __('Нет проектов, ожидающих исправления.') }}</p>
            @endif
            @if ($hasInitiator)
                <a class="nk-btn primary" href="{{ route('lk.projects.create') }}">{{ __('Создать проект') }}</a>
            @endif
        </section>

        <section class="nk-card">
            <div class="nk-flex nk-wrap nk-justify-between">
                <h2>{{ __('Последние события') }}</h2>
                <a class="nk-btn ghost sm" href="{{ route('lk.notifications.index') }}">{{ __('Все уведомления') }}</a>
            </div>
            @if ($recentNotifications->isNotEmpty())
                <div class="nk-list">
                    @foreach ($recentNotifications as $notification)
                        @php($data = $notification->data ?? [])
                        <a class="nk-row" href="{{ $data['link'] ?? route('lk.notifications.index') }}">
                            <div class="nk-row-main">
                                <div class="nk-row-title">{{ $data['title'] ?? __('Уведомление') }}</div>
                                <div class="nk-row-meta">{{ $data['body'] ?? '' }}</div>
                            </div>
                            <time class="nk-row-meta" datetime="{{ $notification->created_at?->toIso8601String() }}">
                                {{ $notification->created_at?->diffForHumans() }}
                            </time>
                        </a>
                    @endforeach
                </div>
            @else
                <p class="nk-muted">{{ __('Новых событий пока нет.') }}</p>
            @endif
        </section>
    </div>

    <section class="nk-card nk-mt-2">
        <div class="nk-flex nk-wrap nk-justify-between">
            <div>
                <h2>{{ __('Обзор платформы') }}</h2>
                <p class="nk-muted">{{ __('Демо-рыночные показатели не являются данными вашего портфеля.') }}</p>
            </div>
            @if ($hasInvestor)
                <a class="nk-btn outline" href="{{ route('lk.projects.all') }}">{{ __('Каталог проектов') }}</a>
            @endif
        </div>
        <x-nexus-demo text="{{ __('Рыночные графики и инвестиционные показатели доступны в демонстрационном режиме.') }}" />
    </section>

    <div class="nk-grid cols-3 nk-mt-2">
        <section class="nk-card">
            <h2>{{ __('Коммуникации') }}</h2>
            <p class="nk-muted">{{ __('Уведомления и сообщения по событиям аккаунта.') }}</p>
            <div class="nk-flex nk-wrap">
                <a href="{{ route('lk.notifications.index') }}" class="nk-btn outline">{{ __('Уведомления') }}</a>
                @if ($hasMessengerAccess)
                    <a href="{{ route('lk.messenger') }}" class="nk-btn outline">{{ __('Мессенджер') }}</a>
                @endif
            </div>
        </section>
        <section class="nk-card">
            <h2>{{ __('Профиль') }}</h2>
            <p class="nk-muted">{{ __('Личные данные и параметры аккаунта.') }}</p>
            <a href="{{ route('profile.edit') }}" class="nk-btn outline">{{ __('Открыть профиль') }}</a>
        </section>
        @if ($hasManagementAccess)
            <section class="nk-card">
                <h2>{{ __('Управление') }}</h2>
                <p class="nk-muted">{{ __('Администрирование доступных разделов платформы.') }}</p>
                <a href="{{ route('lk.admin.settings.index') }}" class="nk-btn outline">{{ __('Админ-настройки') }}</a>
            </section>
        @endif
    </div>
@endsection
