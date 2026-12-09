{{--
|НЕКСУС ЛК 2026-12-07 Дашборд инвестора.
| Маршрут: lk.dashboard.investor → App\Http\Controllers\App\DashboardController::investor
| Данные: демо. Подключение: Portfolio/Balance/Transaction модели.
--}}
@extends('layouts.nexus.lk')

@section('nkTitle', 'Дашборд инвестора')

@section('nkContent')
    <x-nexus-demo />

    <x-nexus-page-header
        title="Добрый день, {{ auth()->user()?->name ?? __('инвестор') }}"
        subtitle="Сводка портфеля, предстоящие выплаты и подборка проектов под ваш риск-профиль."
        :crumbs="[['Личный кабинет', route('lk')], ['Инвестор']]">
        <x-slot:actions>
            <a href="{{ route('lk.projects.all') }}" class="nk-btn outline">{{ __('Каталог проектов') }}</a>
            <a href="{{ route('lk.wallet') }}" class="nk-btn primary">{{ __('Пополнить кошелёк') }}</a>
        </x-slot:actions>
    </x-nexus-page-header>

    {{-- KPI --}}
    <div class="nk-grid cols-4 nk-mb-3">
        <x-nexus-stat label="Портфель" value="2 480 000" suffix="₽" delta="+12,4% за квартал" trend="up" />
        <x-nexus-stat label="Доходность (IRR)" value="14,2" suffix="%" delta="цель 13–15%" trend="flat" />
        <x-nexus-stat label="Дивиденды за квартал" value="198 000" suffix="₽" delta="+64 200 в декабре" trend="up" />
        <x-nexus-stat label="Свободные средства" value="1 240 500" suffix="₽" delta="готовы к сделке" trend="flat" />
    </div>

    <div class="nk-grid sidebar-2 nk-mb-3">
        {{-- Портфель: позиции --}}
        <div class="nk-card">
            <div class="nk-card-title">
                {{ __('Мои инвестиции') }}
                <a href="{{ route('lk.portfolio') }}" class="link">{{ __('Весь портфель') }}</a>
            </div>
            <div class="nk-table-wrap" style="border:none">
                <table class="nk-table">
                    <thead>
                        <tr>
                            <th>{{ __('Проект') }}</th>
                            <th>{{ __('Вложено') }}</th>
                            <th>{{ __('Доля сбора') }}</th>
                            <th>{{ __('Статус') }}</th>
                            <th class="nk-right">{{ __('След. выплата') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="strong">{{ __('Межпоселковый газопровод (14 НП)') }}</td>
                            <td class="num">850 000 ₽</td>
                            <td style="min-width:140px"><x-nexus-progress :value="54" show-value="false" /></td>
                            <td><x-nexus-badge status="active" /></td>
                            <td class="nk-right num">15.01.2027</td>
                        </tr>
                        <tr>
                            <td class="strong">{{ __('Солнечная станция «Заря»') }}</td>
                            <td class="num">620 000 ₽</td>
                            <td style="min-width:140px"><x-nexus-progress :value="72" tone="teal" show-value="false" /></td>
                            <td><x-nexus-badge status="funding" /></td>
                            <td class="nk-right num">10.01.2027</td>
                        </tr>
                        <tr>
                            <td class="strong">{{ __('Логистический хаб М-4/ЦКАД') }}</td>
                            <td class="num">180 000 ₽</td>
                            <td style="min-width:140px"><x-nexus-progress :value="41" tone="purple" show-value="false" /></td>
                            <td><x-nexus-badge status="funding" /></td>
                            <td class="nk-right num">—</td>
                        </tr>
                        <tr>
                            <td class="strong">{{ __('Модернизация мельзавода «Колос»') }}</td>
                            <td class="num">830 000 ₽</td>
                            <td style="min-width:140px"><x-nexus-progress :value="100" show-value="false" /></td>
                            <td><x-nexus-badge status="done" /></td>
                            <td class="nk-right num">05.01.2027</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <p class="nk-card-note">
                {{ __('4 проекта · средний срок 26 мес. · диверсификация соответствует стратегии') }}
            </p>
        </div>

        {{-- Боковая колонка --}}
        <div style="display:flex;flex-direction:column;gap:14px">
            <div class="nk-card">
                <div class="nk-card-title">{{ __('Аллокация портфеля') }}</div>
                <div class="nk-flex" style="gap:16px">
                    <div class="nk-donut" style="--v:45"><span class="num">45%</span></div>
                    <div class="nk-grow">
                        <div class="nk-scale">
                            <div class="nk-scale-row"><span>{{ __('Инфраструктура') }}</span><span class="nk-progress" data-tone><i style="width:45%"></i></span><span class="val">45%</span></div>
                            <div class="nk-scale-row"><span>{{ __('Энергетика') }}</span><span class="nk-progress" data-tone="teal"><i style="width:25%"></i></span><span class="val">25%</span></div>
                            <div class="nk-scale-row"><span>{{ __('АПК') }}</span><span class="nk-progress" data-tone="purple"><i style="width:18%"></i></span><span class="val">18%</span></div>
                            <div class="nk-scale-row"><span>{{ __('Свободные') }}</span><span class="nk-progress"><i style="width:12%"></i></span><span class="val">12%</span></div>
                        </div>
                    </div>
                </div>
                <a href="{{ route('lk.strategy') }}" class="nk-link nk-mt-2" style="display:inline-block;font-size:13px">{{ __('Скорректировать стратегию') }}</a>
            </div>

            <div class="nk-card">
                <div class="nk-card-title">{{ __('Ближайшие события') }}</div>
                <x-nexus-timeline :items="[
                    ['title' => __('Выплата дивидендов · «Колос»'), 'meta' => '05.01.2027 · ожидается 96 000 ₽', 'state' => 'active'],
                    ['title' => __('Отчёт проекта · «Заря» Q4'), 'meta' => '15.01.2027', 'state' => ''],
                    ['title' => __('Завершение сбора · М-4/ЦКАД'), 'meta' => '20.02.2027', 'state' => ''],
                ]" />
            </div>
        </div>
    </div>

    {{-- Подборка проектов --}}
    <div class="nk-card">
        <div class="nk-card-title">
            {{ __('Рекомендации под ваш профиль') }} <span class="nk-chip">{{ __('Сбалансированный') }}</span>
            <a href="{{ route('lk.projects.all') }}" class="link">{{ __('Весь каталог') }}</a>
        </div>
        <div class="nk-grid cols-3">
            <x-nexus-project-card :project="[
                'name' => __('Логистический хаб М-4/ЦКАД'),
                'industry' => __('Логистика'), 'region' => __('Московская обл.'),
                'amount' => '120 млн ₽', 'yield' => '14,5%', 'progress' => 41,
                'status' => 'funding', 'url' => route('lk.projects.all'),
                'meta' => __('Срок 36 мес. · от 100 000 ₽'),
            ]" />
            <x-nexus-project-card :project="[
                'name' => __('Солнечная станция «Заря», 2-я очередь'),
                'industry' => __('Энергетика / ESG'), 'region' => __('Ростовская обл.'),
                'amount' => '85 млн ₽', 'yield' => '15,2%', 'progress' => 72,
                'status' => 'funding', 'url' => route('lk.projects.all'),
                'meta' => __('Срок 24 мес. · от 50 000 ₽'),
            ]" />
            <x-nexus-project-card :project="[
                'name' => __('Межпоселковый газопровод (14 НП)'),
                'industry' => __('Инфраструктура'), 'region' => __('Воронежская обл.'),
                'amount' => '310 млн ₽', 'yield' => '12,0%', 'progress' => 54,
                'status' => 'active', 'url' => route('lk.projects.all'),
                'meta' => __('Срок 60 мес. · квартальные выплаты'),
            ]" />
        </div>
    </div>
@endsection
