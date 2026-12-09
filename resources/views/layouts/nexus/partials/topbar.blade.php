{{--
|НЕКСУС ЛК: уведомления и меню пользователя.
| Счётчик уведомлений приходит из текущих пользовательских уведомлений.
--}}
<header class="nk-topbar">
    <button type="button" class="nk-ico-btn nk-burger" x-on:click="openMobile()" :aria-expanded="mobileOpen" aria-controls="nk-cabinet-sidebar" aria-label="{{ __('Открыть меню') }}">
        <x-nexus-icon name="menu" />
    </button>

    <button type="button" class="nk-ico-btn nk-sidebar-toggle" x-on:click="toggleCollapsed()"
            :aria-label="collapsed ? '{{ __('Развернуть меню') }}' : '{{ __('Свернуть меню') }}'"
            :aria-pressed="collapsed">
        <x-nexus-icon name="sidebar" />
    </button>

    <span class="nk-top-title">{{ $nkCurrentRoleLabel }}</span>

    <div class="nk-top-actions">
        {{-- Мессенджер Nmess --}}
        @if ($nkUser && app(\App\Services\LkRoleSwitchService::class)->hasEffectiveMessengerAccess($nkUser) && Route::has('lk.messenger'))
            <a href="{{ route('lk.messenger') }}" class="nk-ico-btn" aria-label="{{ __('Мессенджер Nmess') }}" title="{{ __('Мессенджер Nmess') }}">
                <x-nexus-icon name="chat" />
            </a>
        @endif

        {{-- Уведомления --}}
        <div class="nk-drop" x-data="nkNotifications({
            endpoint: @js(route('lk.notifications.dropdown')),
            readTemplate: @js(route('lk.notifications.mark-read', ['id' => '__notification_id__'])),
            initialCount: @js($unreadNotificationsCount ?? 0),
        })" x-on:keydown.escape.window="close()" x-on:click.away="close()">
            <button type="button" class="nk-ico-btn" x-on:click="toggle()" aria-label="{{ __('Уведомления') }}" aria-controls="nk-notification-panel" :aria-expanded="open">
                <x-nexus-icon name="bell" />
                <span class="nk-nav-badge" x-show="count > 0" x-cloak x-text="count">{{ $unreadNotificationsCount ?? 0 }}</span>
            </button>
            <div id="nk-notification-panel" class="nk-drop-panel nk-notification-panel" x-show="open" x-cloak x-transition.opacity.duration.150ms role="region" aria-label="{{ __('Уведомления') }}">
                <div class="nk-drop-head">
                    {{ __('Уведомления') }}
                    <a href="{{ route('lk.notifications.index') }}" class="nk-link" style="font-size:12px">{{ __('Все') }}</a>
                </div>
                <div class="nk-notification-state" x-show="loading" role="status">{{ __('Загрузка уведомлений…') }}</div>
                <div class="nk-notification-state is-error" x-show="error" x-text="error" role="alert"></div>
                <div class="nk-notification-state" x-show="!loading && !error && items.length === 0" x-cloak>{{ __('Новых уведомлений нет.') }}</div>
                <div class="nk-notification-list" x-show="!loading && !error && items.length > 0" x-cloak>
                    <template x-for="item in items" :key="item.id">
                        <button type="button" class="nk-drop-item nk-notification-item" :class="{ 'is-unread': item.unread }" x-on:click="openNotification(item)" role="menuitem">
                            <span class="nk-notification-dot" :class="{ 'is-read': !item.unread }" aria-hidden="true"></span>
                            <span class="nk-notification-copy">
                                <strong x-text="item.title"></strong>
                                <span x-show="item.body" x-text="item.body"></span>
                                <time x-text="item.created_at"></time>
                            </span>
                        </button>
                    </template>
                </div>
                <div class="nk-drop-foot">
                    <a href="{{ route('lk.notifications.index') }}" class="nk-drop-link">{{ __('Показать все уведомления') }}</a>
                </div>
            </div>
        </div>

        {{-- Пользователь --}}
        <div class="nk-drop" x-data="nkDropdown()" x-on:keydown.escape.window="close()">
            <button type="button" class="nk-user-btn" x-on:click="toggle()" x-on:click.away="close()" :aria-expanded="open">
                @if ($nkUser?->profile_photo_url)
                    <img src="{{ $nkUser->profile_photo_url }}" alt="" class="nk-avatar nk-avatar-photo">
                @else
                    <span class="nk-avatar">{{ mb_substr($nkUser?->name ?? 'Н', 0, 1) }}</span>
                @endif
                <span>
                    <span class="nk-user-name">{{ $nkUser?->name }}</span>
                    <span class="nk-user-role" style="display:block">{{ $nkCurrentRoleLabel }}</span>
                </span>
            </button>
            <div class="nk-drop-panel" x-show="open" x-cloak x-transition.opacity.duration.150ms role="menu" style="width:260px">
                <a href="{{ route('profile.edit') }}" class="nk-drop-item">
                    <x-nexus-icon name="shield" />
                <span>{{ __('Профиль') }}</span>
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
