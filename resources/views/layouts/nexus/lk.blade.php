{{--
|НЕКСУС ЛК 2026-12-07 Мастер-layout закрытой части (тёмная тема НЕКСУС).
|
| Использование:
|   @extends('layouts.nexus.lk')
|   @section('nkTitle', 'Портфель')
|   @section('nkContent') ... @endsection
|
| Ассеты собираются через Vite; навигация учитывает доступную роль.
--}}
@php
    $nkUser = auth()->user();
    $nkRolesConfig = config('lk.roles', []);
    $nkMenuConfig = config('lk.menu', []);
    $nkRoleSwitch = app(\App\Services\LkRoleSwitchService::class);
    $nkEffectiveRole = $nkUser ? $nkRoleSwitch->getEffectiveRole($nkUser) : null;

    // Меню отражает роль пользователя или роль, выбранную супер-администратором.
    $nkRoleChoices = $nkEffectiveRole !== null
        ? array_keys(\App\Services\LkRoleSwitchService::SWITCHABLE_ROLES)
        : array_keys($nkRolesConfig);
    $nkAvailableRoles = collect($nkRoleChoices)
        ->filter(fn ($role) => $nkUser && (
            $nkEffectiveRole !== null || $nkUser->hasRole($role)
        ))
        ->values();

    // У супер-администратора выбранный кабинет задаёт рабочее меню независимо
    // от открытого маршрута. Его административные разделы доступны отдельно.
    // Для остальных пользователей контекст определяется текущим маршрутом.
    $nkRouteName = request()->route()?->getName();
    $nkCurrentRole = $nkEffectiveRole ?? $nkAvailableRoles->first(function ($role) use ($nkMenuConfig, $nkRouteName) {
        foreach ($nkMenuConfig[$role] ?? [] as $group) {
            foreach ($group['items'] ?? [] as $item) {
                if ($nkRouteName === ($item['route'] ?? null)
                    || str_starts_with((string) $nkRouteName, (string) ($item['route'] ?? "\0"))) {
                    return true;
                }
            }
        }
        return false;
    }) ?? 'cabinet-user';

    $nkCurrentRoleLabel = $nkRolesConfig[$nkCurrentRole]['label'] ?? __('Личный кабинет');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('nkTitle', __('Личный кабинет')) — {{ config('app.name', 'НЕКСУС') }}</title>

    {{-- Единая гарнитура Manrope соответствует визуальному прототипу. --}}
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link rel="preload" as="style" href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800&display=swap" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800&display=swap" rel="stylesheet"></noscript>

    @vite(['resources/css/app.css', 'resources/css/nexus-lk.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="nk-shell"
      x-data="nkShell()"
      x-on:keydown.escape.window="closeMobile()"
      x-on:keydown.tab.window="trapMobileFocus($event)"
      :class="{ 'is-collapsed': collapsed }">

    @include('layouts.nexus.partials.sidebar', [
        'nkRolesConfig' => $nkRolesConfig,
        'nkMenuConfig' => $nkMenuConfig,
        'nkAvailableRoles' => $nkAvailableRoles,
        'nkCurrentRole' => $nkCurrentRole,
    ])

    <div class="nk-backdrop" x-show="mobileOpen" x-cloak x-transition.opacity x-on:click="closeMobile()"></div>

    <div class="nk-layout">
        <div class="nk-main">
            @include('layouts.nexus.partials.topbar', [
                'nkCurrentRoleLabel' => $nkCurrentRoleLabel,
                'nkUser' => $nkUser,
            ])

            <main class="nk-content">
                @include('layouts.nexus.partials.flash')

                @hasSection('nkPageHead')
                    @yield('nkPageHead')
                @endif

                @yield('nkContent')
            </main>

            @include('layouts.nexus.partials.footer')
        </div>
    </div>

    {{-- Глобальные Alpine-данные модалок уровня страницы --}}
    <div x-data="{ active: null }" class="hidden"></div>
    <script src="{{ asset('app/js/swal-confirm-forms.js') }}?v=1.0.2" defer></script>
    @stack('scripts')
</body>
</html>
