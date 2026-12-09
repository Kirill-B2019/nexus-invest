{{--
|НЕКСУС ЛК 2026-12-07 Сайдбар: бренд, меню по роли, переключатель ролей.
| Меню берётся из config/lk.php (menu + roles).
| Активность пункта: совпадение имени маршрута с item.route / item.match.
--}}
@php
    $nkRouteName = request()->route()?->getName();
    $nkMenu = $nkMenuConfig[$nkCurrentRole] ?? [];
    $nkCurrentRoleData = $nkRolesConfig[$nkCurrentRole] ?? [];
    $nkCanShowManagement = $nkUser
        && app(\App\Services\LkRoleSwitchService::class)->hasEffectiveManagementAccess($nkUser);
    $nkCanUseMessenger = $nkUser
        && app(\App\Services\LkRoleSwitchService::class)->hasEffectiveMessengerAccess($nkUser);
@endphp
<aside id="nk-cabinet-sidebar" class="nk-sidebar"
       :class="{ 'is-mobile-open': mobileOpen }"
       :aria-hidden="!mobileOpen && window.matchMedia('(max-width: 1023px)').matches"
       x-cloak>
    <a href="{{ route('lk') }}" class="nk-brand" aria-label="{{ config('app.name', 'НЕКСУС') }} — {{ __('на главную ЛК') }}">
        <img src="{{ asset('assets/imgs/template/logo-only.svg') }}" class="nk-brand-logo" width="40" height="40" alt="">
        <span class="nk-brand-copy">
            <span class="nk-brand-name">НЕКСУС</span>
            <span class="nk-brand-sub" style="display:block">личный кабинет</span>
        </span>
    </a>

    <nav class="nk-nav-scroll" aria-label="{{ __('Меню личного кабинета') }}">
        @foreach ($nkMenu as $group)
            <div class="nk-nav-group-title">{{ $group['group'] }}</div>
            @foreach ($group['items'] as $item)
                @php
                    if (isset($item['feature']) && !config('lk.'.$item['feature'])) {
                        continue;
                    }
                    if (isset($item['permission']) && !auth()->user()?->can($item['permission'])) {
                        continue;
                    }
                    $nkItemActive = $nkRouteName === $item['route']
                        || str_starts_with((string) $nkRouteName, (string) $item['route']);
                @endphp
                @if (Route::has($item['route']))
                <a href="{{ route($item['route']) }}"
                   class="nk-nav-link {{ $nkItemActive ? 'is-active' : '' }}"
                   @if($nkItemActive) aria-current="page" @endif
                   :title="collapsed ? '{{ $item['label'] }}' : null">
                    <span class="nk-ico"><x-nexus-icon name="{{ $item['icon'] }}" /></span>
                    <span class="nk-nav-label">{{ $item['label'] }}</span>
                    @if (!empty($item['badge']))
                        <span class="nk-nav-badge">{{ $item['badge'] }}</span>
                    @endif
                </a>
                @endif
            @endforeach
        @endforeach
        @if ($nkCanUseMessenger && Route::has('lk.messenger'))
            @php
                $nkMessengerActive = $nkRouteName === 'lk.messenger';
            @endphp
            <div class="nk-nav-group-title">{{ __('Связь') }}</div>
            <a href="{{ route('lk.messenger') }}"
               class="nk-nav-link {{ $nkMessengerActive ? 'is-active' : '' }}"
               @if($nkMessengerActive) aria-current="page" @endif
               :title="collapsed ? '{{ __('Мессенджер') }}' : null">
                <span class="nk-ico"><x-nexus-icon name="chat" /></span>
                <span class="nk-nav-label">{{ __('Мессенджер') }}</span>
            </a>
        @endif
        @if ($nkCanShowManagement && $nkCurrentRole !== 'super-admin')
            <div class="nk-nav-group-title">{{ __('Управление') }}</div>
            @if (Route::has('lk.admin.settings.index'))
                <a href="{{ route('lk.admin.settings.index') }}"
                   class="nk-nav-link {{ $nkRouteName === 'lk.admin.settings.index' ? 'is-active' : '' }}">
                    <span class="nk-ico"><x-nexus-icon name="settings" /></span>
                    <span class="nk-nav-label">{{ __('Настройки кабинета') }}</span>
                </a>
            @endif
            @if ((auth()->user()?->hasRole('super-admin') || auth()->user()?->can('manage-dictionaries')) && Route::has('lk.admin.settings.dictionaries.index'))
                <a href="{{ route('lk.admin.settings.dictionaries.index') }}"
                   class="nk-nav-link {{ str_starts_with((string) $nkRouteName, 'lk.admin.settings.dictionaries.') ? 'is-active' : '' }}">
                    <span class="nk-ico"><x-nexus-icon name="book" /></span>
                    <span class="nk-nav-label">{{ __('Справочники') }}</span>
                </a>
            @endif
            @if ((auth()->user()?->hasRole('super-admin') || auth()->user()?->can('moderate-projects')) && Route::has('lk.admin.projects.moderation.index'))
                <a href="{{ route('lk.admin.projects.moderation.index') }}"
                   class="nk-nav-link {{ str_starts_with((string) $nkRouteName, 'lk.admin.projects.moderation.') ? 'is-active' : '' }}">
                    <span class="nk-ico"><x-nexus-icon name="check" /></span>
                    <span class="nk-nav-label">{{ __('Модерация проектов') }}</span>
                </a>
            @endif
            @if ((auth()->user()?->hasRole('super-admin') || auth()->user()?->hasRole('admin') || auth()->user()?->hasRole('roles-admin')) && Route::has('lk.admin.roles.index'))
                <a href="{{ route('lk.admin.roles.index') }}"
                   class="nk-nav-link {{ str_starts_with((string) $nkRouteName, 'lk.admin.roles.') ? 'is-active' : '' }}">
                    <span class="nk-ico"><x-nexus-icon name="users" /></span>
                    <span class="nk-nav-label">{{ __('Роли и права') }}</span>
                </a>
            @endif
            @if ((auth()->user()?->hasRole('super-admin') || auth()->user()?->can('manage-notifications')) && Route::has('lk.admin.notifications.index'))
                <a href="{{ route('lk.admin.notifications.index') }}"
                   class="nk-nav-link {{ str_starts_with((string) $nkRouteName, 'lk.admin.notifications.') ? 'is-active' : '' }}">
                    <span class="nk-ico"><x-nexus-icon name="bell" /></span>
                    <span class="nk-nav-label">{{ __('Уведомления') }}</span>
                </a>
            @endif
            @if ((auth()->user()?->hasRole('super-admin') || auth()->user()?->can('update-news-feed') || auth()->user()?->can('manage-news')) && Route::has('lk.admin.news-feed.index'))
                <a href="{{ route('lk.admin.news-feed.index') }}"
                   class="nk-nav-link {{ str_starts_with((string) $nkRouteName, 'lk.admin.news-feed.') ? 'is-active' : '' }}">
                    <span class="nk-ico"><x-nexus-icon name="doc" /></span>
                    <span class="nk-nav-label">{{ __('Новости') }}</span>
                </a>
            @endif
            @if (config('lk.messenger_enabled') && (auth()->user()?->hasRole('super-admin') || auth()->user()?->hasRole('messenger-admin')) && Route::has('lk.admin.messenger'))
                <a href="{{ route('lk.admin.messenger') }}"
                   class="nk-nav-link {{ str_starts_with((string) $nkRouteName, 'lk.admin.messenger') ? 'is-active' : '' }}">
                    <span class="nk-ico"><x-nexus-icon name="chat" /></span>
                    <span class="nk-nav-label">{{ __('Мессенджер') }}</span>
                </a>
            @endif
        @endif
    </nav>

    <div class="nk-side-foot">
        @if ($nkAvailableRoles->count() > 1)
            <div class="nk-role-switcher">
                <label for="nk-role-select" class="nk-label">{{ __('Роль кабинета') }}</label>
                @if ($nkEffectiveRole !== null)
                    <form method="POST" action="{{ route('lk.switch-role') }}">
                        @csrf
                        <select id="nk-role-select" name="role" class="nk-select"
                                aria-label="{{ __('Выберите роль кабинета') }}"
                                x-on:change="$el.form.requestSubmit()">
                            @foreach ($nkAvailableRoles as $roleKey)
                                @if (Route::has($nkRolesConfig[$roleKey]['dash'] ?? ''))
                                    <option value="{{ $roleKey }}" @selected($roleKey === $nkCurrentRole)>
                                        {{ $nkRolesConfig[$roleKey]['label'] }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </form>
                @else
                    <select id="nk-role-select" class="nk-select"
                            aria-label="{{ __('Выберите роль кабинета') }}"
                            x-on:change="window.location.assign($event.target.value)">
                        @foreach ($nkAvailableRoles as $roleKey)
                            @if (Route::has($nkRolesConfig[$roleKey]['dash'] ?? ''))
                                <option value="{{ route($nkRolesConfig[$roleKey]['dash']) }}" @selected($roleKey === $nkCurrentRole)>
                                    {{ $nkRolesConfig[$roleKey]['label'] }}
                                </option>
                            @endif
                        @endforeach
                    </select>
                @endif
            </div>
        @endif

        <form method="POST" action="{{ Route::has('logout') ? route('logout') : '#' }}" class="nk-mt-2">
            @csrf
            <button type="submit" class="nk-role-chip" :title="collapsed ? '{{ __('Выход') }}' : null">
                <x-nexus-icon name="logout" />
                <span class="nk-role-chip-label">{{ __('Выход') }}</span>
            </button>
        </form>
    </div>
</aside>
