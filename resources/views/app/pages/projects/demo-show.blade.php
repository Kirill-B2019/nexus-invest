@extends('layouts.nexus.lk')

@push('styles')
    <style>
        .nk-investor-project-hero { display:grid; grid-template-columns:minmax(0,1.7fr) minmax(280px,.8fr); gap:22px; align-items:start; padding:24px; }
        .nk-investor-project-hero h2 { font-size:clamp(20px,2.4vw,27px); line-height:1.25; }
        .nk-investor-project-tags { display:flex; flex-wrap:wrap; gap:8px; margin-bottom:14px; }
        .nk-investor-project-summary { max-width:760px; margin:12px 0 0; color:var(--muted); }
        .nk-investor-funding { padding:16px; border:1px solid var(--line); border-radius:var(--r-md); background:rgba(0,0,0,.14); }
        .nk-investor-funding-total { display:block; margin:5px 0 12px; color:#fff; font-size:24px; font-weight:800; }
        .nk-investor-funding-total small { color:var(--muted); font-size:13px; font-weight:600; }
        .nk-investor-project-main { min-width:0; }
        .nk-investor-project-panel { min-height:250px; }
        .nk-investor-project-doc { display:flex; align-items:center; gap:12px; padding:13px 0; border-bottom:1px solid var(--line); }
        .nk-investor-project-doc:last-child { border-bottom:0; }
        .nk-investor-project-doc-copy { flex:1; min-width:0; }
        .nk-investor-project-doc-title { color:#fff; font-size:13px; font-weight:700; }
        .nk-investor-project-doc-meta { margin-top:3px; color:var(--muted); font-size:12px; }
        .nk-investor-project-risk { padding:13px 14px; border:1px solid rgba(232,182,64,.2); border-radius:var(--r-md); background:rgba(232,182,64,.06); }
        .nk-investor-project-risk + .nk-investor-project-risk { margin-top:10px; }
        .nk-investor-project-callout { display:flex; align-items:flex-start; gap:10px; padding:12px 14px; border:1px solid var(--line); border-radius:var(--r-md); font-size:13px; }
        .nk-investor-project-callout[data-tone="lime"] { color:#e8f4c2; background:rgba(197,255,65,.06); border-color:rgba(197,255,65,.2); }
        .nk-investor-project-callout[data-tone="sky"] { color:#d5e7f7; background:rgba(111,180,232,.06); border-color:rgba(111,180,232,.2); }
        .nk-investor-project-divider { height:1px; border:0; margin:18px 0; background:var(--line); }
        @media(max-width:900px) { .nk-investor-project-hero { grid-template-columns:1fr; } }
    </style>
@endpush

@php
    $phaseNames = [
        __('Подготовка и проектирование'),
        __('Основные работы'),
        __('Оснащение и инфраструктура'),
        __('Запуск и выход на мощность'),
        __('Операционная деятельность'),
        __('Завершение проекта'),
    ];
    $phaseNames = array_slice($phaseNames, 0, $project['stages']);
    $stageRows = collect($phaseNames)->values()->map(function ($name, $index) use ($project) {
        $number = $index + 1;
        $state = $number < $project['stage'] ? 'done' : ($number === $project['stage'] ? 'active' : '');

        return [
            'title' => __('Этап :number — :name', ['number' => $number, 'name' => $name]),
            'meta' => $state === 'done'
                ? __('Демонстрационный этап · завершён')
                : ($state === 'active'
                    ? __('Текущий этап · освоение :progress%', ['progress' => $project['stage_progress']])
                    : __('Плановый этап · демонстрационные сроки')),
            'state' => $state,
        ];
    })->all();
@endphp

@section('nkTitle', $project['name'])

@section('nkContent')
    <x-nexus-demo text="{{ __('Информация демонстрационная. Заявка, инвестиция и финансовые операции недоступны. Документы не приложены; расчёты приведены для примера.') }}" />

    <x-nexus-page-header
        :title="__('Карточка проекта')"
        :subtitle="__('Инвестиционное предложение :reference · подробная информация для инвестора', ['reference' => $project['reference']])"
        :crumbs="[['Личный кабинет', route('lk')], ['Инвестор', route('lk.dashboard.investor')], ['Каталог проектов', route('lk.projects.all')], ['Карточка проекта']]">
        <x-slot:actions>
            <a href="{{ route('lk.projects.all') }}" class="nk-btn outline">{{ __('Назад в каталог') }}</a>
        </x-slot:actions>
    </x-nexus-page-header>

    <section class="nk-card nk-investor-project-hero" aria-label="{{ __('Сводка проекта') }}">
        <div>
            <div class="nk-investor-project-tags">
                <x-nexus-badge tone="lime" :label="$project['instrument']" :dot="false" />
                <x-nexus-badge tone="muted" :label="$project['industry']" :dot="false" />
                <x-nexus-badge :tone="$project['risk'] === 'Повышенный' ? 'amber' : 'teal'" :label="__('Риск: :level', ['level' => mb_strtolower($project['risk'])])" :dot="false" />
                <x-nexus-badge tone="sky" :label="__('Демо-проект')" :dot="false" />
            </div>
            <h2>{{ $project['name'] }}</h2>
            <p class="nk-investor-project-summary">{{ $project['description'] }}</p>
            <div class="nk-row-meta nk-mt-2">
                <span>{{ $project['region'] }}</span><span>·</span>
                <span>{{ __('Экспертная оценка') }}: {{ $project['expert_score'] }}</span>
            </div>
        </div>

        <div class="nk-investor-funding">
            <div class="nk-flex nk-wrap" style="justify-content:space-between">
                <span class="nk-muted">{{ __('Привлечено') }}</span>
                <x-nexus-badge :status="$project['status']" />
            </div>
            <span class="nk-investor-funding-total">
                {{ number_format($project['raised_mln'], 1, ',', ' ') }} {{ __('млн ₽') }}
                <small>/ {{ $project['amount'] }}</small>
            </span>
            <x-nexus-progress :value="$project['progress']" label="{{ __('Сбор средств') }}" />
            <x-nexus-kpi :rows="[
                ['k' => __('Инвесторов'), 'v' => number_format($project['investors'], 0, ',', ' ')],
                ['k' => __('Осталось привлечь'), 'v' => number_format($project['remaining_mln'], 1, ',', ' ').' млн ₽'],
                ['k' => $project['days_left'] ? __('До закрытия сбора') : __('Этапы проекта'), 'v' => $project['days_left'] ? __(':days дней', ['days' => $project['days_left']]) : $project['stage'].' / '.$project['stages']],
            ]" />
        </div>
    </section>

    <div class="nk-grid cols-4 nk-mt-2">
        <x-nexus-stat label="{{ __('Доходность') }}" :value="$project['yield']" :delta="$project['payment_schedule']" trend="flat" />
        <x-nexus-stat label="{{ __('Срок проекта') }}" :value="$project['term']" :delta="$project['legal_regime']" trend="flat" />
        <x-nexus-stat label="{{ __('Минимальная сумма') }}" :value="$project['minimum']" :delta="__('Демо-условия')" trend="flat" />
        <x-nexus-stat label="{{ __('Обеспечение') }}" :value="$project['security']" :delta="__('Покрытие :value', ['value' => $project['coverage']])" trend="up" />
    </div>

    <div class="nk-grid sidebar-2 nk-mt-2">
        <div class="nk-investor-project-main" x-data="nkTabs(0)">
            <div class="nk-tabs" role="tablist" aria-label="{{ __('Информация о проекте') }}" x-on:keydown="onKeydown($event)">
                <button class="nk-tab" type="button" role="tab" id="investor-project-tab-overview" aria-controls="investor-project-panel-overview" x-on:click="select(0)">{{ __('О проекте') }}</button>
                <button class="nk-tab" type="button" role="tab" id="investor-project-tab-stages" aria-controls="investor-project-panel-stages" x-on:click="select(1)">{{ __('Этапы и финансы') }}</button>
                <button class="nk-tab" type="button" role="tab" id="investor-project-tab-documents" aria-controls="investor-project-panel-documents" x-on:click="select(2)">{{ __('Документы') }}</button>
                <button class="nk-tab" type="button" role="tab" id="investor-project-tab-reports" aria-controls="investor-project-panel-reports" x-on:click="select(3)">{{ __('Отчётность') }}</button>
                <button class="nk-tab" type="button" role="tab" id="investor-project-tab-risks" aria-controls="investor-project-panel-risks" x-on:click="select(4)">{{ __('Риски') }}</button>
            </div>

            <section class="nk-card nk-investor-project-panel" id="investor-project-panel-overview" role="tabpanel" aria-labelledby="investor-project-tab-overview">
                <h3 class="nk-card-title">{{ __('Экономическая модель') }}</h3>
                <div class="nk-grid cols-2">
                    <x-nexus-kpi :rows="[
                        ['k' => __('Объём финансирования'), 'v' => $project['amount']],
                        ['k' => __('Демонстрационная доходность'), 'v' => $project['yield']],
                        ['k' => __('Прогноз выручки'), 'v' => $project['revenue']],
                        ['k' => __('EBITDA маржа'), 'v' => $project['ebitda']],
                    ]" />
                    <x-nexus-kpi :rows="[
                        ['k' => __('NPV'), 'v' => $project['npv']],
                        ['k' => __('Точка безубыточности'), 'v' => $project['break_even']],
                        ['k' => __('График выплат'), 'v' => $project['payment_schedule']],
                        ['k' => __('Срок'), 'v' => $project['term']],
                    ]" />
                </div>
                <hr class="nk-investor-project-divider">
                <h3 class="nk-card-title nk-mt-2">{{ __('Участники и проверка') }}</h3>
                <x-nexus-kpi :rows="[
                    ['k' => __('Инициатор'), 'v' => $project['issuer']],
                    ['k' => __('Экспертная оценка'), 'v' => $project['expert_score']],
                    ['k' => __('Верификатор этапов'), 'v' => $project['verifier']],
                    ['k' => __('Правовой режим'), 'v' => $project['legal_regime']],
                ]" />
                <div class="nk-investor-project-callout" data-tone="lime">
                    <x-nexus-icon name="check" :size="17" />
                    <span>{{ __('Демонстрационный профиль проекта. Последняя проверка: :date.', ['date' => $project['last_audit']]) }}</span>
                </div>
            </section>

            <section class="nk-card nk-investor-project-panel" id="investor-project-panel-stages" role="tabpanel" aria-labelledby="investor-project-tab-stages" hidden>
                <h3 class="nk-card-title">{{ __('Этапы финансирования') }}</h3>
                <p class="nk-muted">{{ __('План и статусы ниже приведены для демонстрации интерфейса и не являются подтверждённой отчётностью.') }}</p>
                <x-nexus-timeline :items="$stageRows" />
                <hr class="nk-investor-project-divider">
                <x-nexus-kpi :rows="[
                    ['k' => __('Привлечено всего'), 'v' => number_format($project['raised_mln'], 1, ',', ' ').' млн ₽'],
                    ['k' => __('Освоение текущего этапа'), 'v' => $project['stage_progress'].'%'],
                    ['k' => __('Этапы'), 'v' => $project['stage'].' / '.$project['stages']],
                    ['k' => __('Последняя проверка'), 'v' => $project['last_audit']],
                ]" />
            </section>

            <section class="nk-card nk-investor-project-panel" id="investor-project-panel-documents" role="tabpanel" aria-labelledby="investor-project-tab-documents" hidden>
                <h3 class="nk-card-title">{{ __('Документы проекта') }}</h3>
                @foreach ([__('Инвестиционное предложение'), __('Финансовая модель'), __('Экспертное заключение'), __('Отчёт верификатора')] as $document)
                    <div class="nk-investor-project-doc">
                        <x-nexus-icon name="doc" :size="18" />
                        <div class="nk-investor-project-doc-copy">
                            <div class="nk-investor-project-doc-title">{{ $document }}</div>
                            <div class="nk-investor-project-doc-meta">{{ __('Демо-макет · файл не прикреплён') }}</div>
                        </div>
                        <button class="nk-btn ghost sm" type="button" disabled title="{{ __('Файл недоступен в демо-режиме') }}">
                            <x-nexus-icon name="download" :size="14" /> {{ __('Недоступно') }}
                        </button>
                    </div>
                @endforeach
            </section>

            <section class="nk-card nk-investor-project-panel" id="investor-project-panel-reports" role="tabpanel" aria-labelledby="investor-project-tab-reports" hidden>
                <h3 class="nk-card-title">{{ __('Отчётность и верификация') }}</h3>
                <div class="nk-investor-project-callout" data-tone="sky">
                    <x-nexus-icon name="info" :size="17" />
                    <span>{{ __('Отчётные файлы в демонстрационной карточке не загружены. Дата последней проверки в примере: :date.', ['date' => $project['last_audit']]) }}</span>
                </div>
                <x-nexus-kpi :rows="[
                    ['k' => __('Плановая периодичность'), 'v' => __('По этапам проекта')],
                    ['k' => __('Верификатор'), 'v' => $project['verifier']],
                    ['k' => __('Подтверждённое освоение'), 'v' => __('Данные не представлены')],
                ]" />
            </section>

            <section class="nk-card nk-investor-project-panel" id="investor-project-panel-risks" role="tabpanel" aria-labelledby="investor-project-tab-risks" hidden>
                <h3 class="nk-card-title">{{ __('Факторы риска') }}</h3>
                <p class="nk-muted">{{ __('Примеры факторов для ознакомления. Это не заключение эксперта и не индивидуальная оценка риска.') }}</p>
                @foreach ($project['risk_notes'] as $risk)
                    <div class="nk-investor-project-risk">
                        <strong>{{ __('Риск проекта') }}</strong>
                        <div class="nk-muted nk-mt-1">{{ $risk }}</div>
                    </div>
                @endforeach
                <div class="nk-investor-project-callout nk-mt-2" data-tone="lime">
                    <x-nexus-icon name="shield" :size="17" />
                    <span>{{ __('Проверяйте условия выпуска, обеспечение и фактическую отчётность до принятия инвестиционного решения.') }}</span>
                </div>
            </section>
        </div>

        <aside>
            <section class="nk-card is-elevated">
                <div class="nk-card-title">{{ __('Инвестиционные условия') }} <x-nexus-badge :status="$project['status']" /></div>
                <x-nexus-kpi :rows="[
                    ['k' => __('Сумма привлечения'), 'v' => $project['amount']],
                    ['k' => __('Доходность (демо)'), 'v' => $project['yield']],
                    ['k' => __('Минимальный вход'), 'v' => $project['minimum']],
                    ['k' => __('Срок'), 'v' => $project['term']],
                    ['k' => __('Обеспечение'), 'v' => $project['security']],
                ]" />
                <button class="nk-btn primary nk-mt-2" type="button" disabled style="width:100%;justify-content:center" title="{{ __('Инвестиции не подключены в демо-режиме') }}">
                    {{ __('Инвестирование недоступно в демо') }}
                </button>
                <p class="nk-card-note">{{ __('Подача заявки не создаётся; расчёты приведены только для демонстрации интерфейса.') }}</p>
            </section>

            <section class="nk-card nk-mt-2">
                <h3 class="nk-card-title">{{ __('Ключевые параметры') }}</h3>
                <x-nexus-kpi :rows="[
                    ['k' => __('Этап финансирования'), 'v' => $project['stage'].' / '.$project['stages']],
                    ['k' => __('Риск-профиль'), 'v' => $project['risk']],
                    ['k' => __('Инвесторов (демо)'), 'v' => number_format($project['investors'], 0, ',', ' ')],
                    ['k' => __('Экспертный скоринг'), 'v' => $project['expert_score']],
                ]" />
            </section>
        </aside>
    </div>
@endsection
