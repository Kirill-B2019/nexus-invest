{{--
|НЕКСУС ЛК 2026-12-07 Сайдбар: бренд, меню по роли, переключатель ролей.
| Меню берётся из config/lk.php (menu + roles).
| Активность пункта: совпадение имени маршрута с item.route / item.match.
--}}
@php
    $nkRouteName = request()->route()?->getName();
    $nkMenu = $nkMenuConfig[$nkCurrentRole] ?? [];
    $nkCurrentRoleData = $nkRolesConfig[$nkCurrentRole] ?? [];
@endphp
<aside class="nk-sidebar"
       :class="{ 'is-mobile-open': mobileOpen }"
       x-cloak
       x-on:click.away="closeMobile()">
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
                    $nkItemActive = $nkRouteName === $item['route']
                        || (isset($item['match']) && $nkRouteName === $item['match'])
                        || str_starts_with((string) $nkRouteName, (string) $item['route']);
                @endphp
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
            @endforeach
        @endforeach
    </nav>

    <div class="nk-side-foot">
        @if ($nkAvailableRoles->count() > 1)
            <div class="nk-role-switcher">
                <label for="nk-role-select" class="nk-label">{{ __('Роль кабинета') }}</label>
                <select id="nk-role-select" class="nk-select" aria-label="{{ __('Выберите роль кабинета') }}"
                        x-on:change="window.location.assign($event.target.value)">
                    @foreach ($nkAvailableRoles as $roleKey)
                        @if (Route::has($nkRolesConfig[$roleKey]['dash'] ?? ''))
                            <option value="{{ route($nkRolesConfig[$roleKey]['dash']) }}" @selected($roleKey === $nkCurrentRole)>
                                {{ $nkRolesConfig[$roleKey]['label'] }}
                            </option>
                        @endif
                    @endforeach
                </select>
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
