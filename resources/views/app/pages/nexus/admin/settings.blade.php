{{--
|НЕКСУС ЛК 2026-12-07 Настройки платформы (администратор).
| Маршрут: lk.admin.settings → App\Http\Controllers\App\AdminController::settings
| Переменные: $groups (title/items[k/v/type])
| Сохранение — POST-маршрут настроек (подключить при разработке).
--}}
@extends('layouts.nexus.lk')

@section('nkTitle', 'Настройки платформы')

@section('nkContent')
    <x-nexus-demo />

    <x-nexus-page-header
        title="{{ __('Настройки платформы') }}"
        subtitle="{{ __('Общие параметры, правила доступа и интеграции закрытой части.') }}"
        :crumbs="[['Личный кабинет', route('lk')], ['Администратор'], ['Настройки']]">
        <x-slot:actions>
            <button type="button" class="nk-btn primary" disabled title="{{ __('Сохранение настроек не подключено в демо-режиме') }}">{{ __('Сохранение недоступно в демо') }}</button>
        </x-slot:actions>
    </x-nexus-page-header>

    <div class="nk-grid cols-2">
        @foreach ($groups as $group)
            <div class="nk-card">
                <div class="nk-card-title">{{ $group['title'] }}</div>
                <div class="nk-list">
                    @foreach ($group['items'] as $item)
                        <div class="nk-row">
                            <div class="nk-row-main">
                                <div class="nk-row-title" style="font-size:13.5px">{{ $item['k'] }}</div>
                            </div>
                            <div class="nk-row-side">
                                @if ($item['type'] === 'select')
                                    <select class="nk-select" style="height:34px;min-width:180px" aria-label="{{ $item['k'] }}" disabled>
                                        <option>{{ $item['v'] }}</option>
                                    </select>
                                @elseif ($item['type'] === 'toggle')
                                    <label class="nk-btn ghost sm" style="cursor:pointer;gap:8px">
                                        <input type="checkbox" class="nk-checkbox" checked aria-label="{{ $item['k'] }}" disabled> {{ $item['v'] }}
                                    </label>
                                @else
                                    <input type="text" class="nk-input" style="height:34px;min-width:180px" value="{{ $item['v'] }}" aria-label="{{ $item['k'] }}" disabled>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
@endsection
