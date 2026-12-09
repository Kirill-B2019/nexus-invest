{{--
|НЕКСУС ЛК 2026-12-07 Дашборд инициатора.
| Маршрут: lk.dashboard.initiator → App\Http\Controllers\App\DashboardController::initiator
| Данные: демо. Подключение: Project::where('user_id', …) + агрегаты сбора.
--}}
@extends('layouts.nexus.lk')

@section('nkTitle', 'Дашборд инициатора')

@section('nkContent')
    <x-nexus-demo text="{{ __('Реальное число проектов показано отдельно; остальные показатели и карточки ниже — демонстрационные.') }}" />

    <x-nexus-page-header
        title="Добрый день, {{ auth()->user()?->name ?? __('инициатор') }}"
        subtitle="Статус ваших проектов, прогресс сборов и готовность новых заявок к модерации."
        :crumbs="[['Личный кабинет', route('lk')], ['Инициатор']]">
        <x-slot:actions>
            <a href="{{ route('lk.projects.my') }}" class="nk-btn outline">{{ __('Мои проекты') }}</a>
            <a href="{{ route('lk.projects.create') }}" class="nk-btn primary"><x-nexus-icon name="plus" :size="16" /> {{ __('Новый проект') }}</a>
        </x-slot:actions>
    </x-nexus-page-header>

    <div class="nk-grid cols-5 nk-mb-3">
        <x-nexus-stat label="Мои реальные проекты" :value="$projectsCount" note="данные из личного кабинета" />
        <x-nexus-stat label="Проектов в работе" value="3" note="1 на модерации, 2 в сборе" />
        <x-nexus-stat label="Собрано за месяц" value="8,4" suffix="млн ₽" delta="+21% к октябрю" trend="up" />
        <x-nexus-stat label="Средний прогресс сбора" value="54" suffix="%" delta="+6 п.п." trend="up" />
        <x-nexus-stat label="Ответ эксперта" value="ожидается" note="хаб М-4/ЦКАД · до 09.12.2026" />
    </div>
    <div class="nk-grid sidebar-2 nk-mb-3">
        <div style="display:flex;flex-direction:column;gap:14px">
            <div class="nk-card">
                <div class="nk-card-title">
                    {{ __('Мои проекты') }}
                    <a href="{{ route('lk.projects.my') }}" class="link">{{ __('Все проекты') }}</a>
                </div>
                <div class="nk-list">
                    <div class="nk-row">
                        <x-nexus-ico-tile tone="lime" icon="building" />
                        <div class="nk-row-main">
                            <div class="nk-row-title">{{ __('Мультимодальный логистический хаб М-4/ЦКАД') }}</div>
                            <div class="nk-row-meta"><span>{{ __('120 млн ₽ · 36 мес.') }}</span><span>·</span><span>{{ __('Собрано 41%') }}</span></div>
                            <div class="nk-mt-1"><x-nexus-progress :value="41" show-value="false" /></div>
                        </div>
                        <div class="nk-row-side">
                            <x-nexus-badge status="funding" />
                        </div>
                    </div>
                    <div class="nk-row">
                        <x-nexus-ico-tile tone="teal" icon="building" />
                        <div class="nk-row-main">
                            <div class="nk-row-title">{{ __('Модернизация складского комплекса') }}</div>
                            <div class="nk-row-meta"><span>{{ __('64 млн ₽ · 24 мес.') }}</span><span>·</span><span>{{ __('Собрано 78%') }}</span></div>
                            <div class="nk-mt-1"><x-nexus-progress :value="78" tone="teal" show-value="false" /></div>
                        </div>
                        <div class="nk-row-side">
                            <x-nexus-badge status="funding" />
                        </div>
                    </div>
                    <div class="nk-row">
                        <x-nexus-ico-tile tone="purple" icon="building" />
                        <div class="nk-row-main">
                            <div class="nk-row-title">{{ __('Центр переработки зерна, 2-я очередь') }}</div>
                            <div class="nk-row-meta"><span>{{ __('95 млн ₽ · 48 мес.') }}</span><span>·</span><span>{{ __('На экспертизе') }}</span></div>
                        </div>
                        <div class="nk-row-side">
                            <x-nexus-badge status="moderation" />
                        </div>
                    </div>
                </div>
            </div>

            <div class="nk-card">
                <div class="nk-card-title">{{ __('Чек-лист: готовность к модерации') }}</div>
                <div class="nk-grid" style="grid-template-columns:1fr 1fr;gap:10px">
                    <div class="nk-kpi"><span class="k">{{ __('Описание и пич проекта') }}</span><span class="v" style="color:var(--lime)">{{ __('Готово') }}</span></div>
                    <div class="nk-kpi"><span class="k">{{ __('Финансовая модель') }}</span><span class="v" style="color:var(--lime)">{{ __('Готово') }}</span></div>
                    <div class="nk-kpi"><span class="k">{{ __('Документы юр. лица') }}</span><span class="v" style="color:var(--amber)">{{ __('1 из 3') }}</span></div>
                    <div class="nk-kpi"><span class="k">{{ __('Изображения обложки') }}</span><span class="v" style="color:var(--lime)">{{ __('Готово') }}</span></div>
                </div>
                <a href="{{ route('lk.projects.my') }}" class="nk-link nk-mt-2" style="display:inline-block;font-size:13px">{{ __('Дозаполнить документы') }}</a>
            </div>
        </div>

        <div style="display:flex;flex-direction:column;gap:14px">
            <div class="nk-card is-elevated">
                <div class="nk-card-title">{{ __('Статус проекта на модерации') }}</div>
                <x-nexus-timeline :items="[
                    ['title' => __('Отправлен на модерацию'), 'meta' => '27.11.2026', 'state' => 'done'],
                    ['title' => __('Проверка модератором'), 'meta' => __('В работе · до 2 раб. дней'), 'state' => 'active'],
                    ['title' => __('Экспертная оценка'), 'meta' => __('Задание №214 · до 09.12.2026'), 'state' => ''],
                    ['title' => __('Публикация в каталоге'), 'meta' => __('После одобрения'), 'state' => ''],
                ]" />
                <p class="nk-card-note">{{ __('Уведомления о смене статуса приходят в ЛК и на e-mail.') }}</p>
            </div>
            <div class="nk-card">
                <div class="nk-card-title">{{ __('Поддержка платформы') }}</div>
                <p class="nk-muted" style="font-size:13.5px;margin:0 0 12px">
                    {{ __('Эксперт по работе с инициаторами отвечает в мессенджере Nmess в течение рабочего дня.') }}
                </p>
                @if (app(\App\Services\LkRoleSwitchService::class)->hasEffectiveMessengerAccess(auth()->user()))
                    <a href="{{ route('lk.messenger') }}" class="nk-btn outline sm"><x-nexus-icon name="chat" :size="14" /> {{ __('Написать в Nmess') }}</a>
                @else
                    <button type="button" class="nk-btn outline sm" disabled title="{{ __('Мессенджер пока недоступен') }}"><x-nexus-icon name="chat" :size="14" /> {{ __('Nmess пока недоступен') }}</button>
                @endif
            </div>
        </div>
    </div>
@endsection
