{{--
|НЕКСУС ЛК 2026-12-07 Пользователи и роли (администратор).
| Маршрут: lk.admin.users → App\Http\Controllers\App\AdminController::users
| Переменные: $users (name/email/roles/kyc/last/status), $roles (name/label/users/desc)
| Подключение: User + Spatie Role/Permission; KYC-статусы.
--}}
@extends('layouts.nexus.lk')

@section('nkTitle', 'Пользователи и роли')

@section('nkContent')
    <x-nexus-demo />

    <x-nexus-page-header
        title="{{ __('Пользователи и роли') }}"
        subtitle="{{ __('Реестр участников закрытой части, роли Spatie Permission и статусы верификации.') }}"
        :crumbs="[['Личный кабинет', route('lk')], ['Администратор'], ['Пользователи и роли']]" />

    <div class="nk-grid cols-2 nk-mb-3">
        <div class="nk-card">
            <div class="nk-card-title">{{ __('Пользователи') }}</div>
            <div class="nk-toolbar" x-data="nkFilter()">
                <input type="search" class="nk-input" x-model.debounce.300ms="q" x-on:input="apply()" placeholder="{{ __('Поиск по имени или e-mail…') }}" aria-label="{{ __('Поиск по пользователям') }}">
                <select class="nk-select" style="max-width:200px" x-model="status" x-on:change="apply()" aria-label="{{ __('KYC-статус') }}">
                    <option value="all">{{ __('Все статусы KYC') }}</option>
                    <option value="approved">{{ __('Верифицирован') }}</option>
                    <option value="moderation">{{ __('На проверке') }}</option>
                    <option value="pending">{{ __('Ожидает') }}</option>
                </select>
                <span class="spacer"></span>
                <span class="nk-muted" style="font-size:13px"><span x-text="found"></span> {{ __('из') }} <span x-text="total"></span></span>
            </div>
            <p class="nk-mobile-scroll-hint">{{ __('На узком экране таблицу можно прокручивать по горизонтали.') }}</p>
            <div class="nk-table-wrap" role="region" aria-label="{{ __('Пользователи; прокручиваемая таблица') }}" tabindex="0" style="border:none">
                <table class="nk-table">
                    <thead>
                        <tr>
                            <th>{{ __('Пользователь') }}</th>
                            <th>{{ __('Роли') }}</th>
                            <th>{{ __('KYC') }}</th>
                            <th>{{ __('Активность') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr data-filter-item data-filter-text="{{ $user['name'] }} {{ $user['email'] }}" data-filter-status="{{ $user['kyc'] }}">
                                <td>
                                    <div class="nk-flex">
                                        <span class="nk-avatar">{{ mb_substr($user['name'], 0, 1) }}</span>
                                        <div>
                                            <div class="nk-row-title" style="font-size:13.5px">{{ $user['name'] }}</div>
                                            <div class="nk-row-meta">{{ $user['email'] }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="nk-flex nk-wrap" style="gap:4px">
                                        @foreach ($user['roles'] as $role)
                                            <span class="nk-chip" style="font-size:11px;padding:2px 8px">{{ $role }}</span>
                                        @endforeach
                                    </div>
                                </td>
                                <td><x-nexus-badge :status="$user['kyc']" /></td>
                                <td class="nk-muted">{{ $user['last'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="nk-card">
            <div class="nk-card-title">{{ __('Роли') }} <span class="nk-chip">{{ count($roles) }}</span></div>
            <div class="nk-list">
                @foreach ($roles as $role)
                    <div class="nk-row">
                        <div class="nk-row-main">
                            <div class="nk-row-title">{{ $role['label'] }} <span class="nk-mono nk-muted">· {{ $role['name'] }}</span></div>
                            <div class="nk-row-meta">{{ $role['desc'] }}</div>
                        </div>
                        <div class="nk-row-side">
                            <span class="nk-chip">{{ $role['users'] }} {{ __('участников') }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
            <p class="nk-card-note">
                {{ __('Роли управляются Spatie Permission. Доступ к разделам ЛК — через middleware role: в routes/lk.php и меню config/lk.php.') }}
            </p>
        </div>
    </div>
@endsection
