{{--
|НЕКСУС ЛК 2026-12-07 Мастер-layout закрытой части (тёмная тема НЕКСУС).
|
| Использование:
|   @extends('layouts.nexus.lk')
|   @section('nkTitle', 'Портфель')
|   @section('nkContent') ... @endsection
|
| Подключение ассетов — см. docs/INTEGRATION.md (шаг 3: vite.config.js).
| Сайдбар строится из config/lk.php по ролям пользователя (Spatie hasRole).
--}}
@php
    $nkUser = auth()->user();
    $nkRolesConfig = config('lk.roles', []);
    $nkMenuConfig = config('lk.menu', []);

    // Роли, доступные пользователю: super-admin видит все разделы
    $nkAvailableRoles = collect($nkRolesConfig)
        ->keys()
        ->filter(fn ($key) => $nkUser && ($nkUser->hasRole('super-admin') || $nkUser->hasRole($key)))
        ->values();

    // Текущая роль определяем по имени маршрута: ищем роль, чьё меню
    // содержит активный маршрут (учитывая ключ 'match' у пунктов).
    $nkRouteName = request()->route()?->getName();
    $nkCurrentRole = $nkAvailableRoles->first(function ($key) use ($nkMenuConfig, $nkRouteName) {
        foreach ($nkMenuConfig[$key] ?? [] as $group) {
            foreach ($group['items'] ?? [] as $item) {
                if ($nkRouteName === ($item['route'] ?? null)) return true;
                if (isset($item['match']) && $nkRouteName === $item['match']) return true;
                if (str_starts_with((string) $nkRouteName, (string) $item['route'])) return true;
            }
        }
        return false;
    }) ?? $nkAvailableRoles->first();

    $nkCurrentRoleLabel = $nkRolesConfig[$nkCurrentRole]['label'] ?? __('Личный кабинет');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('nkTitle', __('Личный кабинет')) — {{ config('app.name', 'НЕКСУС') }}</title>

    {{-- Единая гарнитура бренда — Manrope. --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/css/nexus-lk.css', 'resources/js/app.js'])
</head>
<body class="nk-shell"
      x-data="nkShell()"
      x-on:keydown.escape.window="closeMobile()"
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
</body>
</html>
