{{--
|НЕКСУС ЛК 2026-12-07 Профиль и KYC (общий для всех ролей).
| Маршрут: lk.profile.kyc → App\Http\Controllers\App\LkProfileController::kyc
| Переменные: $user (App\Models\User), $kyc (level/next/status/steps/limits_now/limits_next),
|             $documents (name/meta/size/tone/icon)
| Подключение: KYC-статус пользователя, документы верификации, ProfileController.
--}}
@extends('layouts.nexus.lk')

@section('nkTitle', 'Профиль и KYC')

@section('nkContent')
    <x-nexus-demo />

    <x-nexus-page-header
        title="{{ __('Профиль и KYC') }}"
        subtitle="{{ __('Персональные данные, верификация и безопасность аккаунта. Уровень KYC определяет лимиты сделок.') }}"
        :crumbs="[['Личный кабинет', route('lk')], ['Профиль и KYC']]" />

    <div class="nk-grid cols-4 nk-mb-3">
        <x-nexus-stat label="Уровень KYC" :value="$kyc['level']" />
        <x-nexus-stat label="Статус" :value="$kyc['status'] === 'approved' ? __('Верифицирован') : __('На проверке')" />
        <x-nexus-stat label="Лимиты сейчас" :value="$kyc['limits_now']" />
        <x-nexus-stat label="После «{{ $kyc['next'] }}»" :value="$kyc['limits_next']" />
    </div>

    <div class="nk-grid sidebar-2">
        <div style="display:flex;flex-direction:column;gap:14px">
            <div class="nk-card">
                <div class="nk-card-title">{{ __('Данные профиля') }}</div>
                <form>
                    <div class="nk-grid cols-2">
                        <div class="nk-field">
                            <span class="nk-label">{{ __('Имя') }}</span>
                            <input type="text" class="nk-input" value="{{ $user?->name }}" aria-label="{{ __('Имя') }}">
                        </div>
                        <div class="nk-field">
                            <span class="nk-label">{{ __('E-mail') }}</span>
                            <input type="email" class="nk-input" value="{{ $user?->email }}" aria-label="{{ __('E-mail') }}">
                        </div>
                        <div class="nk-field">
                            <span class="nk-label">{{ __('Телефон') }}</span>
                            <input type="tel" class="nk-input" placeholder="+7 (___) ___-__-__" aria-label="{{ __('Телефон') }}">
                        </div>
                        <div class="nk-field">
                            <span class="nk-label">{{ __('Организация') }}</span>
                            <input type="text" class="nk-input" placeholder="{{ __('Для юр. лиц и ИП') }}" aria-label="{{ __('Организация') }}">
                        </div>
                    </div>
                    <div class="nk-flex nk-mt-3">
                        <button type="button" class="nk-btn primary">{{ __('Сохранить') }}</button>
                        <a href="{{ Route::has('profile.edit') ? route('profile.edit') : '#' }}" class="nk-btn ghost">{{ __('Полные настройки профиля') }}</a>
                    </div>
                </form>
            </div>

            <div class="nk-card">
                <div class="nk-card-title">{{ __('Документы верификации') }}</div>
                <div class="nk-list">
                    @foreach ($documents as $doc)
                        <x-nexus-doc-row :doc="$doc">
                            <x-slot:actions>
                                @if (!empty($doc['size']))
                                    <button class="nk-btn ghost sm"><x-nexus-icon name="download" :size="14" /></button>
                                @else
                                    <button class="nk-btn outline sm"><x-nexus-icon name="upload" :size="14" /> {{ __('Загрузить') }}</button>
                                @endif
                            </x-slot:actions>
                        </x-nexus-doc-row>
                    @endforeach
                </div>
                <p class="nk-card-note">{{ __('Файлы хранятся зашифрованными и доступны только комплаенс-службе.') }}</p>
            </div>
        </div>

        <div style="display:flex;flex-direction:column;gap:14px">
            <div class="nk-card is-elevated">
                <div class="nk-card-title">{{ __('Верификация KYC') }}</div>
                <x-nexus-timeline :items="$kyc['steps']" />
                <button class="nk-btn primary nk-mt-2" style="width:100%">{{ __('Загрузить документы') }}</button>
            </div>
            <div class="nk-card">
                <div class="nk-card-title">{{ __('Безопасность') }}</div>
                <div class="nk-list">
                    <div class="nk-row">
                        <x-nexus-ico-tile tone="lime" icon="lock" />
                        <div class="nk-row-main">
                            <div class="nk-row-title">{{ __('Двухфакторная аутентификация') }}</div>
                            <div class="nk-row-meta">{{ __('Подключена · приложение-аутентификатор') }}</div>
                        </div>
                        <x-nexus-badge status="approved" />
                    </div>
                    <div class="nk-row">
                        <x-nexus-ico-tile tone="teal" icon="shield" />
                        <div class="nk-row-main">
                            <div class="nk-row-title">{{ __('Сессии') }}</div>
                            <div class="nk-row-meta">{{ __('Активна 1 сессия · Автовыход 30 мин') }}</div>
                        </div>
                        <x-nexus-badge tone="muted" label="{{ __('Управление') }}" />
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
