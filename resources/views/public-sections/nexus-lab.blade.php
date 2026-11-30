@extends('layouts.guest.guest')

@section('metaDescription')
{{ __('Лаборатория НЕКСУС — платформа полного цикла для исследования, проектирования и запуска цифровых продуктов: архитектура, код, финансы и право в одном проектном потоке.') }}
@endsection

@section('metaKeywords')
{{ __('Лаборатория НЕКСУС, R&D, прототипы, цифровые продукты, междисциплинарные проекты, BIM, цифровые двойники, финмодель, правовой комплаенс, лабораторный спринт') }}
@endsection

@push('styles')
    @php $v = config('app.asset_version'); @endphp
    <link rel="preload" href="{{ asset('assets/css/nexus-lab.css') }}?v={{ $v }}" as="style">
    <link rel="stylesheet" href="{{ asset('assets/css/nexus-lab.css') }}?v={{ $v }}">
    <link rel="preload" href="https://fonts.bunny.net/css?family=urbanist:400,500,600,700,800&display=swap" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link href="https://fonts.bunny.net/css?family=urbanist:400,500,600,700,800&display=swap" rel="stylesheet"></noscript>
@endpush

@push('seo-jsonld')
@php
    $labBreadcrumb = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => __('Главная'), 'item' => route('welcome')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => $title, 'item' => url()->current()],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($labBreadcrumb, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endpush

@section('content')
@php
    $disciplines = [
        ['num' => '01', 'name' => __('АРХИТЕКТУРА'), 'tag' => __('Пространство')],
        ['num' => '02', 'name' => __('КОД'), 'tag' => __('Технология')],
        ['num' => '03', 'name' => __('ФИНАНСЫ'), 'tag' => __('Деньги')],
        ['num' => '04', 'name' => __('ПРАВО'), 'tag' => __('Рамка')],
    ];

    $marqueeItems = [
        'АРХИТЕКТУРА', 'BIM', 'ЦИФРОВЫЕ ДВОЙНИКИ', 'КОД', 'MVP', 'API-ШИНА',
        'ФИНМОДЕЛЬ', 'ЮНИТ-ЭКОНОМИКА', 'РИСКИ', 'ПРАВО', 'КОМПЛАЕНС', 'IP',
        'R&D', 'ПРОТОТИП', 'СПРИНТЫ', 'ДАШБОРДЫ', 'СЦЕНАРИИ', 'ОБРАЗОВАНИЕ',
    ];

    $principles = [
        ['code' => 'P1', 'icon' => 'layers', 'title' => __('Междисциплинарность по умолчанию'), 'text' => __('Архитектура, код, финансы и право работают в одном проектном потоке, а не последовательно.')],
        ['code' => 'P2', 'icon' => 'target', 'title' => __('Прототип вместо презентации'), 'text' => __('Результат работы — работающая модель, а не только концепт.')],
        ['code' => 'P3', 'icon' => 'flask', 'title' => __('Проверяемость'), 'text' => __('Каждая гипотеза получает метрику, бюджет и юридическую рамку.')],
        ['code' => 'P4', 'icon' => 'shield', 'title' => __('Открытость к экспериментам'), 'text' => __('Лаборатория ведёт собственные исследования параллельно с клиентскими проектами.')],
        ['code' => 'P5', 'icon' => 'blocks', 'title' => __('Модульность'), 'text' => __('Сервисы собираются под задачу, как конструктор.')],
    ];

    $modules = [
        ['code' => 'M1', 'icon' => 'globe', 'accent' => 'var(--nl-lime)', 'tile' => 'nl-icon-tile--lime', 'title' => __('Архитектурная мастерская'), 'purpose' => __('Пространственное моделирование, BIM, цифровые двойники'), 'result' => __('Концепция, 3D-модель, рабочая документация')],
        ['code' => 'M2', 'icon' => 'code', 'accent' => 'var(--nl-teal)', 'tile' => 'nl-icon-tile--teal', 'title' => __('Инженерный хаб'), 'purpose' => __('Разработка ПО, автоматизация, интеграции'), 'result' => __('Прототип, MVP, API')],
        ['code' => 'M3', 'icon' => 'chart', 'accent' => 'var(--nl-purple)', 'tile' => 'nl-icon-tile--purple', 'title' => __('Финансовая аналитика'), 'purpose' => __('Юнит-экономика, моделирование, оценка рисков'), 'result' => __('Финмодель, сценарии, бизнес-кейс')],
        ['code' => 'M4', 'icon' => 'grid', 'accent' => 'var(--nl-olive)', 'tile' => 'nl-icon-tile--olive', 'title' => __('Правовой контур'), 'purpose' => __('Структурирование, договоры, комплаенс, IP'), 'result' => __('Юридическая упаковка проекта')],
        ['code' => 'M5', 'icon' => 'flask', 'accent' => 'var(--nl-muted-3)', 'tile' => 'nl-icon-tile--plain', 'title' => __('Исследовательское ядро'), 'purpose' => __('Эксперименты, публикации, внутренние R&D'), 'result' => __('Гипотезы, методики, знания')],
    ];

    $services = [
        ['code' => 'S1', 'icon' => 'zap', 'duration' => __('1–2 недели'), 'title' => __('Диагностика проекта'), 'text' => __('Экспресс-аудит идеи по четырём осям — пространство, технология, деньги, право.')],
        ['code' => 'S2', 'icon' => 'cycle', 'duration' => __('4–8 недель'), 'title' => __('Лабораторный спринт'), 'text' => __('Короткий цикл от гипотезы до прототипа за фиксированный срок.')],
        ['code' => 'S3', 'icon' => 'briefcase', 'duration' => __('Проектный контракт'), 'title' => __('Цифровой двойник объекта'), 'text' => __('Модель здания или процесса с привязанной экономикой и юридическими ограничениями.')],
        ['code' => 'S4', 'icon' => 'bars', 'duration' => __('Подписка'), 'title' => __('Аналитические продукты'), 'text' => __('Финмодели, дашборды, сценарии развития.')],
        ['code' => 'S5', 'icon' => 'columns', 'duration' => __('Спринт + аудит'), 'title' => __('Правовая песочница'), 'text' => __('Тестирование бизнес-моделей в рамках регуляторных ограничений.')],
        ['code' => 'S6', 'icon' => 'grad', 'duration' => __('Программа'), 'title' => __('Образовательный контур'), 'text' => __('Воркшопы и программы по междисциплинарному проектированию.')],
    ];

    $audience = [
        ['code' => 'A1', 'icon' => 'building', 'title' => __('Девелоперы и архитектурные бюро'), 'text' => __('Которым нужна цифровая и финансовая экспертиза.')],
        ['code' => 'A2', 'icon' => 'bulb', 'title' => __('Технологические стартапы'), 'text' => __('Которым важна юридическая и экономическая проработка.')],
        ['code' => 'A3', 'icon' => 'landmark', 'title' => __('Государственные и муниципальные заказчики'), 'text' => __('Запускающие цифровые пространства.')],
        ['code' => 'A4', 'icon' => 'card', 'title' => __('Инвесторы'), 'text' => __('Оценивающие проекты на стыке недвижимости и технологий.')],
    ];

    $business = [
        ['code' => 'B1', 'icon' => 'briefcase', 'title' => __('Проектные контракты'), 'pct' => '60%', 'width' => 60, 'text' => __('Лабораторные спринты и полный цикл — основной поток.')],
        ['code' => 'B2', 'icon' => 'refresh', 'title' => __('Подписка на аналитику'), 'pct' => '25%', 'width' => 25, 'text' => __('Аналитические продукты и цифровые двойники по подписке.')],
        ['code' => 'B3', 'icon' => 'flask', 'title' => __('Гранты и партнёрства'), 'pct' => '15%', 'width' => 15, 'text' => __('Исследования, программы, партнёрская сеть.')],
    ];

    $stackLayers = [
        ['level' => 'L5', 'icon' => 'x', 'title' => __('API-шина'), 'text' => __('Обмен данными между модулями без ручного переноса.')],
        ['level' => 'L4', 'icon' => 'briefcase', 'title' => __('BIM и 3D-инструменты'), 'text' => __('Связываются с аналитическими панелями и репозиториями кода.')],
        ['level' => 'L3', 'icon' => 'bars', 'title' => __('Аналитические панели'), 'text' => __('Дашборды, финмодели, сценарии развития.')],
        ['level' => 'L2', 'icon' => 'doc', 'title' => __('Автоматизация документооборота'), 'text' => __('Отдельный слой правовых проверок и комплаенса.')],
        ['level' => 'L1', 'icon' => 'db', 'title' => __('Единое проектное хранилище'), 'text' => __('Облачное хранилище данных всех проектов лаборатории.')],
    ];

    $flowSteps = [
        __('BIM / 3D-модель'),
        __('Аналитическая панель'),
        __('Финмодель и сценарии'),
        __('Правовая проверка'),
        __('Единое хранилище'),
    ];

    $roadmap = [
        ['num' => '1', 'icon' => 'rocket', 'badge' => 'active', 'badgeText' => __('В работе'), 'stage' => __('ЭТАП I'), 'title' => __('Запуск'), 'text' => __('Формирование ядра команды, методологии и первых трёх пилотных проектов.')],
        ['num' => '2', 'icon' => 'trend', 'badge' => 'planned', 'badgeText' => __('Запланирован'), 'stage' => __('ЭТАП II'), 'title' => __('Рост'), 'text' => __('Запуск платформы, стандартизация лабораторных спринтов, первые подписчики.')],
        ['num' => '3', 'icon' => 'globe', 'badge' => 'planned', 'badgeText' => __('Запланирован'), 'stage' => __('ЭТАП III'), 'title' => __('Масштабирование'), 'text' => __('Партнёрская сеть, образовательные программы, собственные исследовательские продукты.')],
    ];

    $metrics = [
        ['code' => 'K1', 'value' => '≥ 70%', 'label' => __('Доля спринтов, дошедших до запуска')],
        ['code' => 'K2', 'value' => '≤ 8 нед.', 'label' => __('Средний срок от гипотезы до прототипа')],
        ['code' => 'K3', 'value' => __('3 потока'), 'label' => __('Проекты · подписка · гранты')],
        ['code' => 'K4', 'value' => '≥ 40%', 'label' => __('Доля повторных клиентов')],
        ['code' => 'K5', 'value' => '≥ 12', 'label' => __('Собственных исследований в год')],
        ['code' => 'K6', 'value' => '± 10%', 'label' => __('Точность финансовых прогнозов')],
    ];

    $risks = [
        ['code' => 'R1', 'title' => __('Распыление из-за широты компетенций'), 'text' => __('Модульная структура и фокус на ограниченном числе форматов.')],
        ['code' => 'R2', 'title' => __('Юридическая сложность междисциплинарных проектов'), 'text' => __('Собственный правовой контур внутри лаборатории.')],
        ['code' => 'R3', 'title' => __('Зависимость от ключевых специалистов'), 'text' => __('Документирование методик и внутренняя школа.')],
    ];
@endphp

<div class="nl-page">

    {{-- ===== Герой ===== --}}
    <section id="top" class="nl-hero">
        <div class="nl-hero__grid-bg" aria-hidden="true"></div>
        <div class="nl-hero__glow" aria-hidden="true"></div>
        <div class="nl-wrap nl-hero__inner">
            <div class="nl-hero__badges">
                <span class="nl-hero__badge">
                    <span class="nl-hero__badge-dot" aria-hidden="true"></span>
                    {{ __('Работает на:') }}
                    <span class="nl-hero__badge-accent">{{ __('междисциплинарном контуре') }}</span>
                </span>
                <span class="nl-hero__badge-note">{{ __('Цифровая лаборатория · R&D · Прототипы') }}</span>
            </div>

            <p class="nl-hero__kicker">{{ __('НОВАЦИОННАЯ ЕДИНАЯ КОМПЛЕКСНАЯ СИСТЕМА ИССЛЕДОВАНИЯ И ПРОЕКТИРОВАНИЯ') }}</p>

            <h1 class="nl-hero__title">
                <span class="nl-hero__title-line">{{ __('ЛАБОРАТОРИЯ') }}</span>
                <span class="nl-hero__title-line nl-hero__title-line--lime">{{ __('НЕКСУС') }}</span>
                <span class="nl-hero__title-tag">{{ __('ОСНОВАНИЕ') }}</span>
            </h1>

            <div class="nl-hero__cols">
                <p class="nl-hero__lead nl-col-7">{{ __('ПЛАТФОРМА ПОЛНОГО ЦИКЛА ДЛЯ ИССЛЕДОВАНИЯ, ПРОЕКТИРОВАНИЯ И ЗАПУСКА ЦИФРОВЫХ ПРОДУКТОВ И ПРОСТРАНСТВ — ОТ ГИПОТЕЗЫ И МОДЕЛИ ДО ПРОТОТИПА, ЮРИДИЧЕСКОЙ УПАКОВКИ И ФИНАНСОВОГО ОБОСНОВАНИЯ.') }}</p>
                <p class="nl-hero__text nl-col-5">{{ __('СРЕДА, ГДЕ АРХИТЕКТУРА, КОД, ФИНАНСЫ И ПРАВО СОЕДИНЯЮТСЯ В ЕДИНЫЙ ИССЛЕДОВАТЕЛЬСКИЙ И ПРОЕКТНЫЙ КОНТУР. ВМЕСТО РАЗРОЗНЕННЫХ ИНСТРУМЕНТОВ И ПОДРЯДЧИКОВ — ПОЛНЫЙ ЦИКЛ В ОДНОМ ПОТОКЕ.') }}</p>
            </div>

            <div class="nl-hero__cta">
                <a href="#contact" class="nl-btn nl-btn--primary">
                    {{ __('ЗАПРОСИТЬ ЛАБОРАТОРНЫЙ СПРИНТ') }}
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
                <a href="#concept" class="nl-btn nl-btn--ghost-dark">
                    {{ __('КОНЦЕПЦИЯ') }}
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M7 7h10v10"/></svg>
                </a>
            </div>

            <div class="nl-hero__divider">
                <div class="nl-hero__divider-label"><span>{{ __('ЧЕТЫРЕ ДИСЦИПЛИНЫ — ОДИН ПОТОК') }}</span></div>
                <div class="nl-disciplines">
                    @foreach($disciplines as $d)
                    <div class="nl-discipline">
                        <span class="nl-discipline__num">{{ $d['num'] }}</span>
                        <span class="nl-discipline__name">{{ $d['name'] }}</span>
                        <span class="nl-discipline__tag">{{ $d['tag'] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ===== Бегущая строка ===== --}}
    <div class="nl-marquee" aria-hidden="true">
        <div class="nl-marquee__mask">
            <ul class="nl-marquee__list">
                @foreach(array_merge($marqueeItems, $marqueeItems) as $item)
                <li class="nl-marquee__item">
                    <span class="nl-marquee__text">{{ __($item) }}</span>
                    <span class="nl-marquee__dot"></span>
                </li>
                @endforeach
            </ul>
        </div>
    </div>

    {{-- ===== Концепция ===== --}}
    <section id="concept" class="nl-section nl-section--mist">
        <div class="nl-wrap nl-section__inner">
            <span class="nl-eyebrow"><span class="nl-eyebrow__dot"></span>{{ __('МИССИЯ И ПОЗИЦИОНИРОВАНИЕ') }}</span>
            <h2 class="nl-h2">{{ __('Лаборатория полного стека') }}</h2>

            <div class="nl-cols-7-5">
                <p class="nl-quote-text nl-col-7">{{ __('НЕКСУС исследует, проектирует и запускает цифровые продукты и пространства, одновременно проверяя их на прочность с точки зрения экономики и права.') }}</p>
                <p class="nl-body-text nl-col-5">{{ __('Ключевая идея — убрать разрыв между замыслом и реализацией, который обычно возникает между архитектором, разработчиком, финансистом и юристом. Не просто студия и не просто R&D-центр, а инфраструктура для экспериментов, где каждый проект проходит через четыре дисциплины одновременно.') }}</p>
            </div>

            <blockquote class="nl-quote">
                <svg class="nl-quote__icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9.5 6C6.5 6 4 8.5 4 11.5V18h6v-6.5H7.2c0-1.8 1.3-3 3.3-3V6zm10 0c-3 0-5.5 2.5-5.5 5.5V18h6v-6.5h-2.8c0-1.8 1.3-3 3.3-3V6z"/></svg>
                <p class="nl-quote__text">{{ __('Прототип вместо презентации. Каждая гипотеза получает метрику, бюджет и юридическую рамку.') }}</p>
                <div class="nl-quote__tags">
                    <span class="nl-quote__tag">{{ __('Гипотеза') }}</span>
                    <span class="nl-quote__tag">{{ __('Метрика') }}</span>
                    <span class="nl-quote__tag">{{ __('Бюджет') }}</span>
                    <span class="nl-quote__tag">{{ __('Юридическая рамка') }}</span>
                </div>
            </blockquote>
        </div>
    </section>

    {{-- ===== Принципы ===== --}}
    <section id="principles" class="nl-section nl-section--ink">
        <div class="nl-wrap nl-section__inner">
            <span class="nl-eyebrow"><span class="nl-eyebrow__dot"></span>{{ __('КЛЮЧЕВЫЕ ПРИНЦИПЫ') }}</span>
            <h2 class="nl-h2">{{ __('Принципы работы лаборатории') }}</h2>

            <div class="nl-cards-dark nl-cards-dark--2 nl-cards-dark--3">
                @foreach($principles as $p)
                <article class="nl-pcard">
                    <div class="nl-pcard__top">
                        <span class="nl-icon-tile nl-icon-tile--sm nl-icon-tile--lime">
                            @switch($p['icon'])
                                @case('layers')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2 2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                                    @break
                                @case('target')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.97 12.92A2 2 0 0 0 2 14.63v3.24a2 2 0 0 0 .97 1.71l3 1.8a2 2 0 0 0 2.06 0L12 20l4 2.92a2 2 0 0 0 2.06 0l3-1.8a2 2 0 0 0 .97-1.71v-3.24a2 2 0 0 0-.97-1.71L21 12M7 2.33A2 2 0 0 0 5.02 4.6L7.5 16M21 7.5l-5 3M12 12 5 8.5"/></svg>
                                    @break
                                @case('flask')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 3h6M10 3v6.5L4 20a1 1 0 0 0 .9 1.5h14.2A1 1 0 0 0 20 20l-6-10.5V3M7 16h10"/></svg>
                                    @break
                                @case('shield')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                                    @break
                                @case('blocks')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="6" height="6" rx="1"/><rect x="16" y="2" width="6" height="6" rx="1"/><rect x="9" y="16" width="6" height="6" rx="1"/><path d="M5 8v3a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8M12 13v3"/></svg>
                                    @break
                            @endswitch
                        </span>
                        <span class="nl-num nl-num--muted-3">{{ $p['code'] }}</span>
                    </div>
                    <h3 class="nl-pcard__title">{{ $p['title'] }}</h3>
                    <p class="nl-pcard__text">{{ $p['text'] }}</p>
                </article>
                @endforeach

                <div class="nl-pcard nl-pcard--promo">
                    <span class="nl-pcard--promo__label">{{ __('Принципы в работе') }}</span>
                    <p class="nl-pcard--promo__text">{{ __('Каждый проект проходит через все принципы одновременно — не по очереди.') }}</p>
                    <span class="nl-pcard--promo__count">5 / 5</span>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== Модули ===== --}}
    <section id="modules" class="nl-section nl-section--mist">
        <div class="nl-wrap nl-section__inner">
            <span class="nl-eyebrow"><span class="nl-eyebrow__dot"></span>{{ __('СТРУКТУРА ЛАБОРАТОРИИ') }}</span>
            <h2 class="nl-h2">{{ __('Пять модулей — один контур') }}</h2>
            <p class="nl-lead">{{ __('Каждый модуль отвечает за свою дисциплину, но все они связаны через API-шину и единое проектное хранилище.') }}</p>

            <div class="nl-cards-light nl-cards-light--3">
                @foreach($modules as $m)
                <article class="nl-lcard nl-lcard--shadow nl-modcard" style="--nl-accent: {{ $m['accent'] }}">
                    <div class="nl-lcard__top">
                        <span class="nl-icon-tile nl-icon-tile--md {{ $m['tile'] }}">
                            @switch($m['icon'])
                                @case('globe')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm0 0L8 12m4-10 4 10M2 12h20"/></svg>
                                    @break
                                @case('code')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
                                    @break
                                @case('chart')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3v18h18"/><path d="m7 14 3-3 3 3 5-5"/></svg>
                                    @break
                                @case('grid')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v18M3 7h18M3 12h18M3 17h18"/></svg>
                                    @break
                            @endswitch
                        </span>
                        <span class="nl-num nl-num--muted">{{ $m['code'] }}</span>
                    </div>
                    <h3 class="nl-lcard__title">{{ $m['title'] }}</h3>
                    <dl class="nl-lcard__dl">
                        <div>
                            <dt class="nl-lcard__dt">{{ __('Назначение') }}</dt>
                            <dd class="nl-lcard__dd">{{ $m['purpose'] }}</dd>
                        </div>
                        <div class="nl-lcard__divider"></div>
                        <div>
                            <dt class="nl-lcard__dt">{{ __('Результат') }}</dt>
                            <dd class="nl-lcard__dd nl-lcard__dd--strong">{{ $m['result'] }}</dd>
                        </div>
                    </dl>
                </article>
                @endforeach
            </div>

            <div class="nl-mod-table">
                <div class="nl-mod-table__head">
                    <span class="nl-col-3">{{ __('Модуль') }}</span>
                    <span class="nl-col-5">{{ __('Назначение') }}</span>
                    <span class="nl-col-4">{{ __('Результат') }}</span>
                </div>
                <ul class="nl-mod-table__list">
                    @foreach($modules as $m)
                    <li class="nl-mod-row">
                        <div class="nl-mod-row__name">
                            <span class="nl-mod-row__dot" style="background: {{ $m['accent'] }}"></span>
                            <span class="nl-mod-row__title">{{ $m['title'] }}</span>
                        </div>
                        <p class="nl-mod-row__text">{{ $m['purpose'] }}</p>
                        <p class="nl-mod-row__result">{{ $m['result'] }}</p>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- ===== Сервисы ===== --}}
    <section id="services" class="nl-section nl-section--ink">
        <div class="nl-wrap nl-section__inner">
            <span class="nl-eyebrow"><span class="nl-eyebrow__dot"></span>{{ __('ПРОДУКТЫ И СЕРВИСЫ') }}</span>
            <h2 class="nl-h2">{{ __('Форматы работы') }}</h2>
            <p class="nl-lead">{{ __('От экспресс-аудита до полного цикла и образовательных программ — сервисы собираются под задачу.') }}</p>

            <div class="nl-cards-dark nl-cards-dark--2 nl-cards-dark--3">
                @foreach($services as $s)
                <article class="nl-scard">
                    <div class="nl-pcard__top">
                        <span class="nl-icon-tile nl-icon-tile--sm nl-icon-tile--lime">
                            @switch($s['icon'])
                                @case('zap')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 2 2 12l9 10M5 12h16"/><circle cx="20" cy="12" r="1.5"/></svg>
                                    @break
                                @case('cycle')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 13c0-5 4-9 9-9 0 5-4 9-9 9zM5 13c0 5 4 9 9 9 0-5-4-9-9-9z"/><path d="M19 5 5 19"/></svg>
                                    @break
                                @case('briefcase')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                                    @break
                                @case('bars')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3v18h18"/><rect x="7" y="11" width="3" height="6"/><rect x="12" y="7" width="3" height="10"/><rect x="17" y="13" width="3" height="4"/></svg>
                                    @break
                                @case('columns')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v18M3 7h18M3 12h18M3 17h18"/></svg>
                                    @break
                                @case('grad')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 2 9 2 12 0v-5"/></svg>
                                    @break
                            @endswitch
                        </span>
                        <span class="nl-badge">{{ $s['duration'] }}</span>
                    </div>
                    <div class="nl-scard__head">
                        <span class="nl-scard__code">{{ $s['code'] }}</span>
                        <h3 class="nl-card-title nl-card-title--sm">{{ $s['title'] }}</h3>
                    </div>
                    <p class="nl-pcard__text">{{ $s['text'] }}</p>
                    <a href="#contact" class="nl-btn--link" style="margin-top:auto">
                        {{ __('Обсудить') }}
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M7 7h10v10"/></svg>
                    </a>
                </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===== Аудитория ===== --}}
    <section id="audience" class="nl-section nl-section--mist">
        <div class="nl-wrap nl-section__inner">
            <span class="nl-eyebrow"><span class="nl-eyebrow__dot"></span>{{ __('АУДИТОРИЯ') }}</span>
            <h2 class="nl-h2">{{ __('Для кого работает лаборатория') }}</h2>

            <div class="nl-cards-light nl-cards-light--4">
                @foreach($audience as $a)
                <article class="nl-lcard nl-lcard--hover nl-lcard--pad24">
                    <div class="nl-lcard__top">
                        <span class="nl-icon-tile nl-icon-tile--sm nl-icon-tile--ink">
                            @switch($a['icon'])
                                @case('building')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/><path d="M9 9v.01M9 12v.01M9 15v.01"/></svg>
                                    @break
                                @case('bulb')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18h6M10 22h4M12 2a7 7 0 0 0-4 12.7c.5.4 1 .9 1 1.3v2h6v-2c0-.4.5-.9 1-1.3A7 7 0 0 0 12 2z"/></svg>
                                    @break
                                @case('landmark')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21h18M5 21V8l7-4 7 4v13M9 21v-5h6v5"/></svg>
                                    @break
                                @case('card')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12V7H5a2 2 0 0 1 0-4h14v4M3 5v14a2 2 0 0 0 2 2h16v-5M18 12a2 2 0 0 0 0 4h3v-4z"/></svg>
                                    @break
                            @endswitch
                        </span>
                        <span class="nl-num nl-num--muted">{{ $a['code'] }}</span>
                    </div>
                    <h3 class="nl-card-title nl-card-title--sm nl-card-title--plain">{{ $a['title'] }}</h3>
                    <p class="nl-lcard__text">{{ $a['text'] }}</p>
                </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===== Бизнес-модель ===== --}}
    <section id="business" class="nl-section nl-section--mist">
        <div class="nl-wrap nl-section__inner">
            <span class="nl-eyebrow"><span class="nl-eyebrow__dot"></span>{{ __('БИЗНЕС-МОДЕЛЬ') }}</span>
            <h2 class="nl-h2">{{ __('Три потока дохода') }}</h2>
            <p class="nl-lead">{{ __('Диверсификация снижает зависимость от одного клиента и позволяет финансировать собственные R&D-инициативы.') }}</p>

            <div class="nl-cards-light nl-cards-light--3">
                @foreach($business as $b)
                <article class="nl-lcard">
                    <div class="nl-lcard__top">
                        <span class="nl-icon-tile nl-icon-tile--md nl-icon-tile--ink">
                            @switch($b['icon'])
                                @case('briefcase')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                                    @break
                                @case('refresh')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 2l4 4-4 4M3 11v-1a4 4 0 0 1 4-4h14M7 22l-4-4 4-4M21 13v1a4 4 0 0 1-4 4H3"/></svg>
                                    @break
                                @case('flask')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 11V6a2 2 0 0 0-2-2v0a2 2 0 0 0-2 2v0M14 10V4a2 2 0 0 0-2-2v0a2 2 0 0 0-2 2v2M10 10.5V6a2 2 0 0 0-2-2v0a2 2 0 0 0-2 2v8"/></svg>
                                    @break
                            @endswitch
                        </span>
                        <span class="nl-num nl-num--muted">{{ $b['code'] }}</span>
                    </div>
                    <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:16px">
                        <h3 class="nl-card-title nl-card-title--sm">{{ $b['title'] }}</h3>
                        <span class="nl-pct">{{ $b['pct'] }}</span>
                    </div>
                    <p class="nl-lcard__text">{{ $b['text'] }}</p>
                    <div class="nl-progress">
                        <div class="nl-progress__bar" style="width: {{ $b['width'] }}%"></div>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===== Стек ===== --}}
    <section id="stack" class="nl-section nl-section--ink">
        <div class="nl-wrap nl-section__inner">
            <span class="nl-eyebrow"><span class="nl-eyebrow__dot"></span>{{ __('ТЕХНОЛОГИЧЕСКИЙ СТЕК') }}</span>
            <h2 class="nl-h2">{{ __('Архитектура платформы') }}</h2>
            <p class="nl-lead">{{ __('Ядро — облачная платформа с единым хранилищем проектных данных. API-шина связывает модули без ручного переноса.') }}</p>

            <div class="nl-stack">
                <div class="nl-stack__main">
                    <div class="nl-stack__list">
                        @foreach($stackLayers as $layer)
                        <div class="nl-stack__item">
                            <span class="nl-icon-tile nl-icon-tile--sm nl-icon-tile--lime">
                                @switch($layer['icon'])
                                    @case('x')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7l10 10M7 17 17 7"/><path d="M12 2v4M12 18v4M2 12h4M18 12h4"/></svg>
                                        @break
                                    @case('briefcase')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                                        @break
                                    @case('bars')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3v18h18"/><rect x="7" y="11" width="3" height="6"/><rect x="12" y="7" width="3" height="10"/><rect x="17" y="13" width="3" height="4"/></svg>
                                        @break
                                    @case('doc')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><path d="m9 15 2 2 4-4"/></svg>
                                        @break
                                    @case('db')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14a9 3 0 0 0 18 0V5"/><path d="M3 12a9 3 0 0 0 18 0"/></svg>
                                        @break
                                @endswitch
                            </span>
                            <div class="nl-stack__body">
                                <div class="nl-stack__head">
                                    <span class="nl-stack__level">{{ $layer['level'] }}</span>
                                    <h3 class="nl-stack__title">{{ $layer['title'] }}</h3>
                                </div>
                                <p class="nl-stack__text">{{ $layer['text'] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <aside class="nl-stack__aside">
                    <div class="nl-flow">
                        <span class="nl-flow__label">{{ __('Поток данных') }}</span>
                        <p class="nl-flow__title">{{ __('API-шина связывает модули без ручного переноса — данные текут между дисциплинами автоматически.') }}</p>
                        <ol class="nl-flow__steps">
                            @foreach($flowSteps as $i => $step)
                            <li class="nl-flow__step">
                                <span class="nl-flow__num">{{ $i + 1 }}</span>
                                <span class="nl-flow__step-text">{{ $step }}</span>
                            </li>
                            @endforeach
                        </ol>
                        <div class="nl-flow__foot">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><polyline points="19 12 12 19 5 12"/></svg>
                            <span>{{ __('Полный цикл в одном контуре') }}</span>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    {{-- ===== Дорожная карта ===== --}}
    <section id="roadmap" class="nl-section nl-section--mist">
        <div class="nl-wrap nl-section__inner">
            <span class="nl-eyebrow"><span class="nl-eyebrow__dot"></span>{{ __('ДОРОЖНАЯ КАРТА') }}</span>
            <h2 class="nl-h2">{{ __('Три этапа развития') }}</h2>

            <div class="nl-road-grid">
                @foreach($roadmap as $r)
                <article class="nl-roadcard">
                    <span class="nl-roadcard__ghost" aria-hidden="true">{{ $r['num'] }}</span>
                    <div class="nl-roadcard__head">
                        <span class="nl-icon-tile nl-icon-tile--md nl-icon-tile--ink">
                            @switch($r['icon'])
                                @case('rocket')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91 0z"/><path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"/><path d="M9 12H4s.55-3.03 2-4c1.62-1.08 5 0 5 0M12 15v5s3.03-.55 4-2c1.08-1.62 0-5 0-5"/></svg>
                                    @break
                                @case('trend')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>
                                    @break
                                @case('globe')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                                    @break
                            @endswitch
                        </span>
                        <span class="nl-road-badge nl-road-badge--{{ $r['badge'] }}">{{ $r['badgeText'] }}</span>
                    </div>
                    <div class="nl-roadcard__meta">
                        <span class="nl-roadcard__stage">{{ $r['stage'] }}</span>
                        <h3 class="nl-roadcard__title">{{ $r['title'] }}</h3>
                    </div>
                    <p class="nl-roadcard__text">{{ $r['text'] }}</p>
                    @if($r['badge'] === 'active')
                    <span class="nl-roadcard__link" aria-hidden="true"></span>
                    @endif
                </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===== Метрики ===== --}}
    <section id="metrics" class="nl-section nl-section--ink">
        <div class="nl-wrap nl-section__inner">
            <span class="nl-eyebrow"><span class="nl-eyebrow__dot"></span>{{ __('МЕТРИКИ УСПЕХА') }}</span>
            <h2 class="nl-h2">{{ __('Чем измеряем результат') }}</h2>

            <div class="nl-metrics">
                @foreach($metrics as $mt)
                <div class="nl-metric">
                    <span class="nl-num nl-num--sm nl-num--lime">{{ $mt['code'] }}</span>
                    <span class="nl-metric__value">{{ $mt['value'] }}</span>
                    <span class="nl-metric__label">{{ $mt['label'] }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===== Риски ===== --}}
    <section id="risks" class="nl-section nl-section--mist">
        <div class="nl-wrap nl-section__inner">
            <span class="nl-eyebrow"><span class="nl-eyebrow__dot"></span>{{ __('РИСКИ И ИХ СНИЖЕНИЕ') }}</span>
            <h2 class="nl-h2">{{ __('Что контролируем') }}</h2>

            <div class="nl-cards-light nl-cards-light--3">
                @foreach($risks as $r)
                <article class="nl-riskcard">
                    <div class="nl-lcard__top">
                        <span class="nl-icon-tile nl-icon-tile--sm nl-icon-tile--risk">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                        </span>
                        <span class="nl-num nl-num--muted">{{ $r['code'] }}</span>
                    </div>
                    <div class="nl-riskcard__block">
                        <span class="nl-riskcard__label">{{ __('Риск') }}</span>
                        <h3 class="nl-riskcard__title">{{ $r['title'] }}</h3>
                    </div>
                    <div class="nl-lcard__divider"></div>
                    <div class="nl-riskcard__block">
                        <span class="nl-riskcard__label nl-riskcard__label--teal">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                            {{ __('Снижение') }}
                        </span>
                        <p class="nl-riskcard__text">{{ $r['text'] }}</p>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===== Контакт ===== --}}
    <section id="contact" class="nl-contact">
        <div class="nl-contact__grid-bg" aria-hidden="true"></div>
        <div class="nl-contact__glow" aria-hidden="true"></div>
        <div class="nl-wrap nl-contact__inner">
            <div class="nl-contact__grid">
                <div class="nl-col-6">
                    <span class="nl-eyebrow"><span class="nl-eyebrow__dot"></span>{{ __('Запустить проект в лаборатории') }}</span>
                    <h2 class="nl-contact__title">
                        {{ __('От гипотезы') }}<br>
                        <span class="nl-contact__title-accent">{{ __('до прототипа') }}</span><br>
                        {{ __('в одном спринте') }}
                    </h2>
                    <p class="nl-contact__text">
                        {{ __('Опишите задачу — команда НЕКСУС соберёт междисциплинарный спринт: архитектура, код, финансы и право в одном потоке.') }}
                    </p>
                    <ul class="nl-contact__checks">
                        <li class="nl-contact__check">
                            <span class="nl-contact__check-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg></span>
                            {{ __('Экспресс-ответ в течение рабочего дня') }}
                        </li>
                        <li class="nl-contact__check">
                            <span class="nl-contact__check-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg></span>
                            {{ __('Фиксированный срок и бюджет спринта') }}
                        </li>
                        <li class="nl-contact__check">
                            <span class="nl-contact__check-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg></span>
                            {{ __('Прототип, финмодель и юридическая рамка на выходе') }}
                        </li>
                    </ul>
                </div>

                <div class="nl-col-6">
                    <form action="{{ route('contact.store') }}" method="post" class="nl-form">
                        @csrf
                        <input type="hidden" name="_form" value="nexus-lab">
                        @if(config('app.asset_version'))
                            <input type="hidden" name="asset_version" value="{{ config('app.asset_version') }}">
                        @endif

                        <div class="nl-form__row">
                            <label class="nl-field" for="nl-name">
                                <span class="nl-label">{{ __('Имя') }} *</span>
                                <input type="text" id="nl-name" name="name" class="nl-input @error('name') is-invalid @enderror" value="{{ old('name') }}" required maxlength="255" placeholder="{{ __('Как к вам обращаться') }}">
                                @error('name')<span class="nl-form__error">{{ $message }}</span>@enderror
                            </label>
                            <label class="nl-field" for="nl-email">
                                <span class="nl-label">{{ __('E-mail') }} *</span>
                                <input type="email" id="nl-email" name="email" class="nl-input @error('email') is-invalid @enderror" value="{{ old('email') }}" required placeholder="you@company.ru">
                                @error('email')<span class="nl-form__error">{{ $message }}</span>@enderror
                            </label>
                        </div>

                        <label class="nl-field" for="nl-subject">
                            <span class="nl-label">{{ __('Формат') }}</span>
                            <select id="nl-subject" name="subject" class="nl-input">
                                @foreach($services as $s)
                                <option value="{{ $s['title'] }}" @selected(old('subject') === $s['title'])>{{ $s['title'] }}</option>
                                @endforeach
                                <option value="{{ __('Другое') }}" @selected(old('subject') === __('Другое'))>{{ __('Другое') }}</option>
                            </select>
                        </label>

                        <label class="nl-field" for="nl-message">
                            <span class="nl-label">{{ __('Кратко о задаче') }} *</span>
                            <textarea id="nl-message" name="message" rows="4" class="nl-input @error('message') is-invalid @enderror" required maxlength="5000" placeholder="{{ __('Сфера, стадия, что нужно проверить или построить') }}">{{ old('message') }}</textarea>
                            @error('message')<span class="nl-form__error">{{ $message }}</span>@enderror
                        </label>

                        <div class="nl-captcha">
                            <x-math-captcha />
                            @error('captcha_answer')
                                <span class="nl-form__error">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit" class="nl-btn nl-btn--primary">
                            {{ __('Отправить заявку') }}
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                        </button>

                        <p class="nl-form__note">{{ __('Нажимая «Отправить», вы соглашаетесь с обработкой персональных данных согласно 152-ФЗ.') }}</p>
                    </form>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection
