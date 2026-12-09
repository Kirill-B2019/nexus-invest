@extends('layouts.nexus.lk')

@section('nkTitle', 'Профиль и KYC')

@section('nkContent')
    <x-nexus-page-header
        title="{{ __('Профиль и KYC') }}"
        subtitle="{{ __('Данные участника, верификация и безопасность аккаунта.') }}"
        :crumbs="[['Личный кабинет', route('lk')], ['Профиль и KYC']]" />

    <div class="nk-grid sidebar-2">
        <div style="display:flex;flex-direction:column;gap:14px">
            <section class="nk-card" style="text-align:center">
                @if ($user->profile_photo_url)
                    <img src="{{ $user->profile_photo_url }}" alt="{{ __('Фото профиля') }}" width="74" height="74" style="width:74px;height:74px;object-fit:cover;border-radius:50%;margin:6px auto 12px">
                @else
                    <div class="nk-avatar" aria-hidden="true" style="width:74px;height:74px;font-size:24px;margin:6px auto 12px">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->name, 0, 1)) }}</div>
                @endif
                <h2 style="font-size:17px">{{ $user->name }}</h2>
                <div class="nk-muted">{{ $user->email }}</div>
                <div class="nk-flex nk-wrap" style="justify-content:center;margin-top:12px">
                    @forelse ($roles as $role)
                        <x-nexus-badge tone="purple" :label="$role" />
                    @empty
                        <x-nexus-badge tone="muted" :label="__('Роли не назначены')" />
                    @endforelse
                </div>
                <div class="nk-list nk-mt-2" style="text-align:left">
                    <div class="nk-row">
                        <span class="nk-row-main">{{ __('Подтверждение e-mail') }}</span>
                        @if ($user->email_verified_at)
                            <x-nexus-badge tone="teal" :label="__('Подтверждён')" />
                        @else
                            <x-nexus-badge tone="amber" :label="__('Не подтверждён')" />
                        @endif
                    </div>
                    <div class="nk-row">
                        <span class="nk-row-main">{{ __('Регистрация') }}</span>
                        <span class="nk-row-meta">{{ $user->created_at?->format('d.m.Y') ?? '—' }}</span>
                    </div>
                </div>
            </section>

            <section class="nk-card">
                <div class="nk-card-title">{{ __('Уровни верификации') }}</div>
                <div class="nk-kpi"><span class="k">{{ __('KYC / идентификация') }}</span><span class="v">{{ __('Сервис не подключён') }}</span></div>
                <div class="nk-kpi"><span class="k">{{ __('Расширенная проверка') }}</span><span class="v">{{ __('Недоступна') }}</span></div>
                <div class="nk-kpi"><span class="k">{{ __('Квалификация инвестора') }}</span><span class="v">{{ __('Не проверяется') }}</span></div>
                <x-nexus-demo text="{{ __('Статус проверки и лимиты сделок не рассчитываются: KYC-провайдер и юридические правила не подключены.') }}" />
                <button type="button" class="nk-btn outline nk-mt-2" style="width:100%" disabled aria-disabled="true">{{ __('Верификация недоступна') }}</button>
            </section>
        </div>

        <div style="display:flex;flex-direction:column;gap:14px">
            <section class="nk-card">
                <div class="nk-flex nk-wrap" style="justify-content:space-between">
                    <div class="nk-card-title">{{ __('Личные данные') }}</div>
                    <a href="{{ route('profile.edit') }}" class="nk-btn ghost sm"><x-nexus-icon name="edit" :size="14" /> {{ __('Изменить') }}</a>
                </div>
                <div class="nk-grid cols-2">
                    <div class="nk-field">
                        <span class="nk-label">{{ __('Имя') }}</span>
                        <input type="text" class="nk-input" value="{{ $user->name }}" aria-label="{{ __('Имя') }}" readonly>
                    </div>
                    <div class="nk-field">
                        <span class="nk-label">{{ __('E-mail') }}</span>
                        <input type="email" class="nk-input" value="{{ $user->email }}" aria-label="{{ __('E-mail') }}" readonly>
                    </div>
                    <div class="nk-field">
                        <span class="nk-label">{{ __('Телефон') }}</span>
                        <input type="tel" class="nk-input" placeholder="{{ __('Не указан в профиле') }}" aria-label="{{ __('Телефон') }}" disabled>
                    </div>
                    <div class="nk-field">
                        <span class="nk-label">{{ __('ИНН') }}</span>
                        <input type="text" class="nk-input" placeholder="{{ __('Не указан в профиле') }}" aria-label="{{ __('ИНН') }}" disabled>
                    </div>
                </div>
                <p class="nk-card-note">{{ __('Укажите имя и загрузите фото в настройках аккаунта. Дополнительные персональные поля пока не поддерживаются.') }}</p>
            </section>

            <section class="nk-card">
                <div class="nk-card-title">{{ __('Безопасность') }}</div>
                <div class="nk-list">
                    <div class="nk-row">
                        <x-nexus-ico-tile tone="lime" icon="lock" />
                        <div class="nk-row-main">
                            <div class="nk-row-title">{{ __('Пароль') }}</div>
                            <div class="nk-row-meta">{{ __('Обновление пароля доступно в настройках профиля') }}</div>
                        </div>
                        <a href="{{ route('profile.edit') }}" class="nk-btn outline sm">{{ __('Настроить') }}</a>
                    </div>
                    <div class="nk-row">
                        <x-nexus-ico-tile tone="teal" icon="shield" />
                        <div class="nk-row-main">
                            <div class="nk-row-title">{{ __('Двухфакторная аутентификация') }}</div>
                            <div class="nk-row-meta">{{ __('2FA не подключена') }}</div>
                        </div>
                        <x-nexus-badge tone="muted" :label="__('Недоступна')" />
                    </div>
                    <div class="nk-row">
                        <x-nexus-ico-tile tone="amber" icon="clock" />
                        <div class="nk-row-main">
                            <div class="nk-row-title">{{ __('Активные сессии') }}</div>
                            <div class="nk-row-meta">{{ __('Управление сессиями не подключено') }}</div>
                        </div>
                        <x-nexus-badge tone="muted" :label="__('Недоступно')" />
                    </div>
                </div>
            </section>

            <section class="nk-card" style="border-color:rgba(242,99,95,.35)">
                <div class="nk-card-title" style="color:var(--rose)">{{ __('Опасная зона') }}</div>
                <p class="nk-muted">{{ __('Удаление аккаунта необратимо. Доступно в настройках профиля после подтверждения паролем.') }}</p>
                <a href="{{ route('profile.edit') }}" class="nk-btn danger sm">{{ __('Настройки аккаунта') }}</a>
            </section>
        </div>
    </div>
@endsection
