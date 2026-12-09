{{--
|НЕКСУС ЛК 2026-12-07 Топбар: поиск, Nmess, уведомления, меню пользователя.
| Уведомления: список last($items) можно передать из контроллера (необязательно);
| по умолчанию — демонстрационные пункты. Маршрут полной страницы: lk.notifications.index.
--}}
@php
    $nkNotifs = $nkNotifications ?? null;
    $nkUnread = is_iterable($nkNotifs) ? collect($nkNotifs)->where('unread', true)->count() : 2;
@endphp
<header class="nk-topbar">
    <button type="button" class="nk-ico-btn nk-burger" x-on:click="openMobile()" aria-label="{{ __('Открыть меню') }}">
        <x-nexus-icon name="menu" />
    </button>

    <button type="button" class="nk-ico-btn nk-sidebar-toggle" x-on:click="toggleCollapsed()"
            :aria-label="collapsed ? '{{ __('Развернуть меню') }}' : '{{ __('Свернуть меню') }}'"
            :aria-pressed="collapsed">
        <x-nexus-icon name="sidebar" />
    </button>

    <span class="nk-top-title">{{ $nkCurrentRoleLabel }}</span>

    <form action="{{ route('lk.projects.all') }}" method="GET" class="nk-top-search" role="search">
        <span class="nk-ico"><x-nexus-icon name="search" /></span>
        <input type="search" name="q" class="nk-input" placeholder="{{ __('Поиск по платформе…') }}" aria-label="{{ __('Поиск по платформе') }}">
    </form>

    <div class="nk-top-actions">
        {{-- Мессенджер Nmess --}}
        <a href="{{ route('lk.messenger') }}" class="nk-ico-btn" aria-label="{{ __('Мессенджер Nmess') }}" title="{{ __('Мессенджер Nmess') }}">
            <x-nexus-icon name="chat" />
            <span class="nk-nav-badge">3</span>
        </a>

        {{-- Уведомления --}}
        <div class="nk-drop" x-data="nkDropdown()" x-on:keydown.escape.window="close()">
            <button type="button" class="nk-ico-btn" x-on:click="toggle()" x-on:click.away="close()" aria-label="{{ __('Уведомления') }}" :aria-expanded="open">
                <x-nexus-icon name="bell" />
                @if ($nkUnread > 0)
                    <span class="nk-nav-badge">{{ $nkUnread }}</span>
                @endif
            </button>
            <div class="nk-drop-panel" x-show="open" x-cloak x-transition.opacity.duration.150ms role="menu">
                <div class="nk-drop-head">
                    {{ __('Уведомления') }}
                    <a href="{{ route('lk.notifications.index') }}" class="nk-link" style="font-size:12px">{{ __('Все') }}</a>
                </div>
                <div class="nk-drop-item is-unread">
                    <x-nexus-ico-tile tone="lime" icon="doc" />
                    <span>
                        <strong style="color:#fff">{{ __('Отчёт по проекту готов') }}</strong><br>
                        {{ __('Межпоселковый газопровод — 2 минуты назад') }}
                    </span>
                </div>
                <div class="nk-drop-item is-unread">
                    <x-nexus-ico-tile tone="teal" icon="check" />
                    <span>
                        <strong style="color:#fff">{{ __('Платёж подтверждён') }}</strong><br>
                        {{ __('Дивиденды за Q1 зачислены на кошелёк') }}
                    </span>
                </div>
                <div class="nk-drop-item">
                    <x-nexus-ico-tile tone="purple" icon="clock" />
                    <span>
                        <strong style="color:#fff">{{ __('Напоминание о вебинаре') }}</strong><br>
                        {{ __('Завтра, 12:00 — «Токенизация эффектов»') }}
                    </span>
                </div>
                <div class="nk-drop-foot">
                    <a href="{{ route('lk.notifications.index') }}" class="nk-drop-link">{{ __('Показать все уведомления') }}</a>
                </div>
            </div>
        </div>

        {{-- Пользователь --}}
        <div class="nk-drop" x-data="nkDropdown()" x-on:keydown.escape.window="close()">
            <button type="button" class="nk-user-btn" x-on:click="toggle()" x-on:click.away="close()" :aria-expanded="open">
                <span class="nk-avatar">{{ mb_substr($nkUser?->name ?? 'Н', 0, 1) }}</span>
                <span>
                    <span class="nk-user-name">{{ $nkUser?->name }}</span>
                    <span class="nk-user-role" style="display:block">{{ $nkCurrentRoleLabel }}</span>
                </span>
            </button>
            <div class="nk-drop-panel" x-show="open" x-cloak x-transition.opacity.duration.150ms role="menu" style="width:260px">
                <a href="{{ route('lk.profile.kyc') }}" class="nk-drop-item">
                    <x-nexus-icon name="shield" />
                    <span>{{ __('Профиль и KYC') }}</span>
                </a>
                <a href="{{ route('lk.notifications.index') }}" class="nk-drop-item">
                    <x-nexus-icon name="bell" />
                    <span>{{ __('Уведомления') }}</span>
                </a>
                <form method="POST" action="{{ Route::has('logout') ? route('logout') : '#' }}">
                    @csrf
                    <button type="submit" class="nk-drop-item" style="width:100%;background:none;border:none;cursor:pointer;font:inherit;text-align:left">
                        <x-nexus-icon name="logout" />
                        <span>{{ __('Выйти') }}</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
