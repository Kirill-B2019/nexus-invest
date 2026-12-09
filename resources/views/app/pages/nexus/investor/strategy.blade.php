{{--
|НЕКСУС ЛК 2026-12-07 Инвестиционная стратегия.
| Маршрут: lk.strategy → App\Http\Controllers\App\WalletController::strategy
| Переменные: $profile (name/updated/questionnaire_version),
|             $allocation (label/value/tone), $limits (k/v)
--}}
@extends('layouts.nexus.lk')

@section('nkTitle', 'Инвестиционная стратегия')

@section('nkContent')
    <x-nexus-demo />

    <x-nexus-page-header
        title="{{ __('Инвестиционная стратегия') }}"
        subtitle="{{ __('Риск-профиль, аллокация портфеля и лимиты, по которым платформа подбирает проекты.') }}"
        :crumbs="[['Личный кабинет', route('lk')], ['Инвестор'], ['Стратегия']]">
        <x-slot:actions>
            <button type="button" class="nk-btn primary" disabled title="{{ __('Анкетирование не подключено в демо-режиме') }}">{{ __('Анкетирование недоступно в демо') }}</button>
        </x-slot:actions>
    </x-nexus-page-header>

    <div class="nk-grid sidebar-2">
        <div class="nk-card">
            <div class="nk-card-title">{{ __('Аллокация портфеля') }} <span class="nk-chip">{{ __('Целевая') }}</span></div>
            <div class="nk-scale">
                @foreach ($allocation as $row)
                    <div class="nk-scale-row">
                        <span>{{ $row['label'] }}</span>
                        <span class="nk-progress" @if($row['tone'] !== 'muted') data-tone="{{ $row['tone'] }}" @endif><i style="width: {{ $row['value'] }}%"></i></span>
                        <span class="val">{{ $row['value'] }}%</span>
                    </div>
                @endforeach
            </div>
            <p class="nk-card-note">
                {{ __('Отклонение фактической аллокации от целевой — 4 п.п. (в пределах допуска ±10 п.п.). Платформа предложит проекты для ребалансировки при закрытии сделок.') }}
            </p>

            <div class="nk-grid cols-2 nk-mt-3">
                <div class="nk-card" style="background:rgba(197,255,65,.04);border-color:rgba(197,255,65,.2)">
                    <div class="nk-card-title" style="margin-bottom:8px">{{ __('Что сработало') }}</div>
                    <p class="nk-muted" style="font-size:13.5px;margin:0">
                        {{ __('Инфраструктурные проекты дали 96% запланированных выплат в срок. Доля ESG-активов растёт — держите 25%.') }}
                    </p>
                </div>
                <div class="nk-card" style="background:rgba(232,182,64,.04);border-color:rgba(232,182,64,.25)">
                    <div class="nk-card-title" style="margin-bottom:8px">{{ __('На что обратить внимание') }}</div>
                    <p class="nk-muted" style="font-size:13.5px;margin:0">
                        {{ __('Доля свободных средств 12% — ниже оптимума 15% для подушки ликвидности. Рассмотрите пополнение кошелька.') }}
                    </p>
                </div>
            </div>
        </div>

        <div style="display:flex;flex-direction:column;gap:14px">
            <div class="nk-card is-elevated">
                <div class="nk-card-title">{{ __('Риск-профиль') }}</div>
                <div style="font-family:var(--font-head);font-size:24px;font-weight:800;color:#fff">{{ $profile['name'] }}</div>
                <p class="nk-muted" style="font-size:13px;margin:6px 0 14px">
                    {{ __('Обновлён') }} {{ $profile['updated'] }} · {{ $profile['questionnaire_version'] }}
                </p>
                <x-nexus-kpi :rows="$limits" />
            </div>
            <div class="nk-card">
                <div class="nk-card-title">{{ __('Автоподбор') }}</div>
                <p class="nk-muted" style="font-size:13.5px;margin:0 0 12px">
                    {{ __('Новые проекты каталога сверяются с профилем: платформа отмечает подходящие меткой «Под ваш профиль».') }}
                </p>
                <x-nexus-badge tone="purple" label="Метка включена" />
            </div>
        </div>
    </div>
@endsection
