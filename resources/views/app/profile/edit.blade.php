@extends('layouts.nexus.lk')

@section('nkTitle', 'Профиль')

@section('nkContent')
    <x-nexus-page-header
        title="{{ __('Профиль и KYC') }}"
        subtitle="{{ __('Данные участника, верификация и безопасность аккаунта.') }}"
        :crumbs="[['Личный кабинет', route('lk')], ['Профиль']]">
    </x-nexus-page-header>

    @php
        $nkProfileCompletion = collect([$user->name, $user->email])
            ->filter(fn ($value) => filled($value))
            ->count() * 50;
    @endphp

    @if (session('status') === 'profile-updated')
        <div class="nk-toast nk-mb-2" data-tone="success" role="status">{{ __('Данные профиля обновлены.') }}</div>
    @endif

    <div class="nk-profile-page">
        <div class="nk-grid nk-profile-layout">
            <aside class="nk-profile-aside">
                <section class="nk-card nk-profile-summary">
                    @if ($user->profile_photo_url)
                        <img src="{{ $user->profile_photo_url }}" alt="" class="nk-profile-avatar nk-profile-avatar-lg">
                    @else
                        <span class="nk-profile-avatar-fallback" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name ?: 'Н', 0, 1)) }}</span>
                    @endif
                    <h2 class="nk-profile-summary-name">{{ $user->name }}</h2>
                    <p class="nk-profile-summary-email">{{ $user->email }}</p>

                    <div class="nk-profile-roles" aria-label="{{ __('Роли аккаунта') }}">
                        @forelse ($user->getRoleNames() as $roleName)
                            @php($nkRoleData = config('lk.roles.'.$roleName, []))
                            <span class="nk-badge" data-tone="{{ $nkRoleData['dot'] ?? 'muted' }}">
                                {{ $nkRoleData['label'] ?? \Illuminate\Support\Str::headline($roleName) }}
                            </span>
                        @empty
                            <span class="nk-badge" data-tone="muted">{{ __('Участник платформы') }}</span>
                        @endforelse
                    </div>

                    <div class="nk-profile-meta">
                        <div class="nk-profile-meta-row">
                            <span class="k">{{ __('Статус аккаунта') }}</span>
                            <span class="nk-badge" data-tone="teal">{{ __('Активен') }}</span>
                        </div>
                        <div class="nk-profile-meta-row">
                            <span class="k">{{ __('Регистрация') }}</span>
                            <span class="v">{{ $user->created_at?->format('d.m.Y') ?? '—' }}</span>
                        </div>
                    </div>
                </section>

                <section class="nk-card">
                    <div class="nk-card-title">{{ __('Уровни верификации') }}</div>
                    <div class="nk-profile-verification">
                        <x-nexus-progress :value="$nkProfileCompletion" label="{{ __('Заполнение профиля') }}" />
                        <div class="nk-profile-verification-item">
                            <span>{{ __('Расширенная проверка') }}</span>
                            <span class="nk-badge" data-tone="muted">{{ __('Не подключена') }}</span>
                        </div>
                        <div class="nk-profile-verification-item">
                            <span>{{ __('Статус квалифицированного инвестора') }}</span>
                            <span class="nk-badge" data-tone="muted">{{ __('Не подключён') }}</span>
                        </div>
                    </div>
                    <p class="nk-hint nk-mt-2">{{ __('Проверка личности и источников средств пока не подключена.') }}</p>
                </section>
            </aside>

            <div class="nk-profile-main">
                <section class="nk-card">
                    <div class="nk-card-title">{{ __('Личные данные') }}</div>
                    @include('app.profile.partials.update-profile-information-form')
                </section>

                <section class="nk-card nk-profile-security">
                    <div class="nk-card-title">{{ __('Безопасность') }}</div>
                    @include('app.profile.partials.update-password-form')
                    <div class="nk-profile-security-item">
                        <span class="nk-ico-tile" data-tone="teal" aria-hidden="true"><x-nexus-icon name="shield" /></span>
                        <span class="nk-profile-security-copy">
                            <strong>{{ __('Двухфакторная аутентификация') }}</strong>
                            <span>{{ __('Настройка 2FA пока не подключена.') }}</span>
                        </span>
                        <span class="nk-badge" data-tone="muted">{{ __('Не подключена') }}</span>
                    </div>
                    <div class="nk-profile-security-item">
                        <span class="nk-ico-tile" data-tone="amber" aria-hidden="true"><x-nexus-icon name="clock" /></span>
                        <span class="nk-profile-security-copy">
                            <strong>{{ __('Активные сессии') }}</strong>
                            <span>{{ __('Управление сессиями пока не подключено.') }}</span>
                        </span>
                        <span class="nk-badge" data-tone="muted">{{ __('Недоступно') }}</span>
                    </div>
                </section>

                <section class="nk-card nk-profile-danger">
                    @include('app.profile.partials.delete-user-form')
                </section>
            </div>
        </div>
    </div>
@endsection
