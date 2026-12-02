@extends('layouts.guest.guest')

@push('styles')
    @php
        $v = config('app.asset_version');
    @endphp
    {{-- Ниже fold: не блокируем первый рендер --}}
    <link rel="preload" href="{{ asset('assets/css/roadmap.css') }}?v={{ $v }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <link rel="preload" href="{{ asset('assets/css/industry-indicators.css') }}?v={{ $v }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <link rel="preload" href="{{ asset('assets/css/audiences.css') }}?v={{ $v }}-notes-12" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <link rel="preload" href="{{ asset('assets/css/home-section-headings.css') }}?v={{ $v }}-1" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link href="{{ asset('assets/css/roadmap.css') }}?v={{ $v }}" rel="stylesheet">
        <link href="{{ asset('assets/css/industry-indicators.css') }}?v={{ $v }}" rel="stylesheet">
        <link href="{{ asset('assets/css/audiences.css') }}?v={{ $v }}-notes-12" rel="stylesheet">
        <link href="{{ asset('assets/css/home-section-headings.css') }}?v={{ $v }}-1" rel="stylesheet">
    </noscript>
@endpush

@push('scripts-vendor')
    @php
        $v = config('app.asset_version');
    @endphp
    <script src="{{ asset('assets/js/plugins/swiper-bundle.min.js') }}?v={{ $v }}"></script>
    <script src="{{ asset('assets/js/plugins/jquery.carouselTicker.js') }}?v={{ $v }}"></script>
    <script src="{{ asset('assets/js/plugins/waypoints.js') }}?v={{ $v }}"></script>
    <script src="{{ asset('assets/js/plugins/counterup.js') }}?v={{ $v }}"></script>
@endpush

@section('metaDescription')
{{ __('НЕКСУС — платформа проектного финансирования и токенизации активов через ЦФА и RWA на блокчейне ГАНИМЕД. Маркетплейс результатов. Соответствие 282-ФЗ, 289-ФЗ.') }}
@endsection

@section('metaKeywords')
{{ __('проектное финансирование, токенизация, ЦФА, RWA, блокчейн ГАНИМЕД, НЕКСУС, инвестиции, цифровые активы, 282-ФЗ, маркетплейс') }}
@endsection

@section('content')
{{-- HERO-блок --}}
<section class="section-box">
   <div class="banner-hero hero-5">
        <div class="banner-inner-top">
            <div class="container">
                <div class="row align-items-start">
                    <div class="col-12 col-lg-4 order-1 order-lg-1">
                        <div class="box-banner-left">
                                <a class="btn btn-brand-5-new" href="{{ url('https://main-node.gnd-net.com') }}" target="_blank" rel="noopener noreferrer"><span>{{ __('Работает на:') }}</span> {{ __('блокчейне ГАНИМЕД') }}</a>
                                <p class="neutral-300 small pt-3 uppercase">{{ __('Новационная Единая ') }} <br><span class="display-6 uppercase"> {{ __('Комплексная Система Управления ') }} </span><br>{{ __('Сделками') }}</p>
                                {{--<h6 class="display-5 neutral-200 text-semibold pt-3">{{ __('ПРОЕКТНОЕ ФИНАНСИРОВАНИЕ') }}</h6>--}}
                            <p class="text-lg neutral-200  mt-10 mb-10 display-4 uppercase">
                            {{ __('Платформа полного цикла для токенизации инвестиционных проектов, распределения капитала и финансирования инициатив через цифровые активы.') }}
                            </p>
                            <h1 class="display-1 neutral-0 text-semibold mt-20 mb-20 ">{{ __('НЕКСУС') }}</h1>
                            <p class="text-lg neutral-200  mt-10 mb-30 display-4 uppercase">
                                {{ __('От запуска проекта и привлечения инвестиций до верификации результатов, постпроектного сопровождения и их реализации на цифровом маркетплейсе.') }}
                            </p>
                                {{--<h6 class="display-5 neutral-200 text-semibold pt-3 ">{{ __('ЦИФРОВЫЕ ИНВЕСТИЦИИ') }}</h6>--}}
                                {{--<a class="btn btn-brand-4-medium hover-up mb-4 hero-cta-primary" href="{{asset('doc/NexusWhitePaper.pdf') }}" target="_blank" rel="noopener noreferrer">
                                    {{ __('WHITE PAPER НЕКСУС') }}
                                    <svg width="22" height="8" viewBox="0 0 22 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M22 4.00032L18.4791 0.479492V3.3074H0V4.69333H18.4791V7.52129L22 4.00032Z" fill=""></path>
                                    </svg>
                                </a>--}}

                                <div class="hero-legal mt-3 mb-2">
                                    <p class="hero-legal__title">{{ __('Правовая и регуляторная основа') }}</p>
                                    <ul class="hero-legal__list" role="list">
                                        <li>
                                            <span class="hero-legal-chip" title="{{ __('282-ФЗ о цифровых валютах и цифровых правах') }}">
                                                <span class="hero-legal-chip__code">282-ФЗ</span>
                                                <span class="hero-legal-chip__hint">{{ __('о цифровых валютах и цифровых правах') }}</span>
                                            </span>
                                        </li>
                                        <li>
                                            <span class="hero-legal-chip" title="{{ __('289-ФЗ о платформенной экономике') }}">
                                                <span class="hero-legal-chip__code">289-ФЗ</span>
                                                <span class="hero-legal-chip__hint">{{ __('о платформенной экономике') }}</span>
                                            </span>
                                        </li>
                                        <li>
                                            <span class="hero-legal-chip" title="{{ __('39-ФЗ об инвестиционной деятельности') }}">
                                                <span class="hero-legal-chip__code">39-ФЗ</span>
                                                <span class="hero-legal-chip__hint">{{ __('об инвестиционной деятельности') }}</span>
                                            </span>
                                        </li>
                                        <li>
                                            <span class="hero-legal-chip" title="{{ __('187-ФЗ о безопасности') }}">
                                                <span class="hero-legal-chip__code">187-ФЗ</span>
                                                <span class="hero-legal-chip__hint">{{ __('о безопасности') }}</span>
                                            </span>
                                        </li>
                                        <li>
                                            <span class="hero-legal-chip" title="{{ __('115-ФЗ о ПОД/ФТ') }}">
                                                <span class="hero-legal-chip__code">115-ФЗ</span>
                                                <span class="hero-legal-chip__hint">{{ __('о ПОД/ФТ') }}</span>
                                            </span>
                                        </li>
                                        <li>
                                            <span class="hero-legal-chip" title="{{ __('152-ФЗ о персональных данных') }}">
                                                <span class="hero-legal-chip__code">152-ФЗ</span>
                                                <span class="hero-legal-chip__hint">{{ __('о персональных данных') }}</span>
                                            </span>
                                        </li>
                                        <li>
                                            <span class="hero-legal-chip" title="{{ __('ГОСТы 34.10, 34.11, 34.12') }}">
                                                <span class="hero-legal-chip__code">{{ __('ГОСТ') }}</span>
                                                <span class="hero-legal-chip__hint">34.10 · 34.11 · 34.12</span>
                                            </span>
                                        </li>
                                    </ul>
                                </div>


                        </div>
                    </div>

                    <div class="col-12 col-lg-8 order-2 order-lg-2 hero-5-col-cards">
                        <div class="box-banner-right">
                            <div class="blur-bg blur-move hero-5-cards-blur" aria-hidden="true"></div>
                            <div class="hero-eco-grid">
                                <article class="hero-eco-card">
                                    <h6 class="hero-eco-card__title">{{ __('НЕКСУС') }}</h6>
                                    <div class="hero-eco-card__media">
                                        <img src="{{ asset('assets/imgs/page/homepage1/hero-nexus1.png') }}" alt="{{ __('НЕКСУС') }}" loading="eager" decoding="async" fetchpriority="high" width="220" height="140">
                                    </div>
                                    <p class="hero-eco-card__desc">{{ __('Платформа токенизации проектов и управления') }}</p>
                                    <p class="hero-eco-card__stage">{{ __('Запуск: СТАДИЯ I') }}</p>
                                </article>
                                <article class="hero-eco-card">
                                    <h6 class="hero-eco-card__title">{{ __('ГАНИМЕД') }}</h6>
                                    <div class="hero-eco-card__media">
                                        <img src="{{ asset('assets/imgs/page/homepage1/hero-ganimed1.png') }}" alt="{{ __('ГАНИМЕД') }}" loading="lazy" decoding="async" width="220" height="140">
                                    </div>
                                    <p class="hero-eco-card__desc">{{ __('Блокчейн ГАНИМЕД — основа экосистемы') }}</p>
                                    <p class="hero-eco-card__stage">{{ __('Запуск: СТАДИЯ I') }}</p>
                                </article>
                                <article class="hero-eco-card">
                                    <h6 class="hero-eco-card__title">{{ __('ЦИФРОВОЙ ДЕПОЗИТАРИЙ') }}</h6>
                                    <div class="hero-eco-card__media">
                                        <img src="{{ asset('assets/imgs/page/homepage1/hero-repo1.png') }}" alt="{{ __('ЦИФРОВОЙ ДЕПОЗИТАРИЙ') }}" loading="lazy" decoding="async" width="220" height="140">
                                    </div>
                                    <p class="hero-eco-card__desc">{{ __('Хранение и учёт цифровых активов и прав') }}</p>
                                    <p class="hero-eco-card__stage">{{ __('Запуск: СТАДИЯ III') }}</p>
                                </article>
                                <article class="hero-eco-card">
                                    <h6 class="hero-eco-card__title">{{ __('НЕКСУС ЦИФРОВОЙ БАНК') }}</h6>
                                    <div class="hero-eco-card__media">
                                        <img src="{{ asset('assets/imgs/page/homepage1/hero-bank1.png') }}" alt="{{ __('НЕКСУС ЦИФРОВОЙ БАНК') }}" loading="lazy" decoding="async" width="220" height="140">
                                    </div>
                                    <p class="hero-eco-card__desc">{{ __('Финансовые сервисы для токенизированных активов') }}</p>
                                    <p class="hero-eco-card__stage">{{ __('Запуск: СТАДИЯ IV') }}</p>
                                </article>
                                <article class="hero-eco-card">
                                    <h6 class="hero-eco-card__title">{{ __('СФОРДЭКС') }}</h6>
                                    <div class="hero-eco-card__media">
                                        <img src="{{ asset('assets/imgs/page/homepage1/hero-sfodex1.png') }}" alt="{{ __('СФОРДЭКС') }}" loading="lazy" decoding="async" width="220" height="140">
                                    </div>
                                    <p class="hero-eco-card__desc">{{ __('Система фондирования и распределения средств') }}</p>
                                    <p class="hero-eco-card__stage">{{ __('Запуск: СТАДИЯ II') }}</p>
                                </article>
                                <article class="hero-eco-card">
                                    <h6 class="hero-eco-card__title">{{ __('МАРКЕТПЛЕЙС') }}</h6>
                                    <div class="hero-eco-card__media">
                                        <img src="{{ asset('assets/imgs/page/homepage1/hero-market1.png') }}" alt="{{ __('МАРКЕТПЛЕЙС') }}" loading="lazy" decoding="async" width="220" height="140">
                                    </div>
                                    <p class="hero-eco-card__desc">{{ __('Витрина рынков цифровых активов и продуктов') }}</p>
                                    <p class="hero-eco-card__stage">{{ __('Запуск: СТАДИЯ IV') }}</p>
                                </article>
                            </div>
                        </div>
                        {{--<div class="d-flex mb-60 align-items-start gap-3 flex-wrap">

                            <div class="w-100 mt-40">
                                <div
                                    class="public-launch-countdown w-100"
                                    data-public-launch-countdown
                                    data-deadline="2027-03-01T00:00:00+03:00"
                                    role="timer"
                                    aria-live="polite"
                                    aria-atomic="true"
                                    aria-label="{{ __('До полной готовности Стадии I') }}: 01.03.2027"
                                >
                                    <div class="public-launch-countdown__info">
                                        <p class="public-launch-countdown__label">{{ __('До полной готовности Стадии I') }}</p>
                                        <p class="public-launch-countdown__date">01.03.2027</p>
                                    </div>
                                    <div class="public-launch-countdown__divider" aria-hidden="true"></div>
                                    <div class="public-launch-countdown__segments">
                                        <div class="public-launch-countdown__segment public-launch-countdown__segment--days">
                                                <span class="public-launch-countdown__value" data-unit="days" aria-label="--">
                                                    <span class="public-launch-countdown__digit">-</span><span class="public-launch-countdown__digit">-</span><span class="public-launch-countdown__digit">-</span>
                                                </span>
                                            <span class="public-launch-countdown__unit">{{ __('countdown unit days') }}</span>
                                        </div>
                                        <span class="public-launch-countdown__sep" aria-hidden="true">:</span>
                                        <div class="public-launch-countdown__segment">
                                                <span class="public-launch-countdown__value" data-unit="hours" aria-label="--">
                                                    <span class="public-launch-countdown__digit">-</span><span class="public-launch-countdown__digit">-</span>
                                                </span>
                                            <span class="public-launch-countdown__unit">{{ __('countdown unit hours') }}</span>
                                        </div>
                                        <span class="public-launch-countdown__sep" aria-hidden="true">:</span>
                                        <div class="public-launch-countdown__segment">
                                                <span class="public-launch-countdown__value" data-unit="minutes" aria-label="--">
                                                    <span class="public-launch-countdown__digit">-</span><span class="public-launch-countdown__digit">-</span>
                                                </span>
                                            <span class="public-launch-countdown__unit">{{ __('countdown unit minutes') }}</span>
                                        </div>
                                        <span class="public-launch-countdown__sep" aria-hidden="true">:</span>
                                        <div class="public-launch-countdown__segment">
                                                <span class="public-launch-countdown__value" data-unit="seconds" aria-label="--">
                                                    <span class="public-launch-countdown__digit">-</span><span class="public-launch-countdown__digit">-</span>
                                                </span>
                                            <span class="public-launch-countdown__unit">{{ __('countdown unit seconds') }}</span>
                                        </div>
                                    </div>
                                </div>
                                <noscript>
                                    <p class="public-launch-countdown__noscript small neutral-300 mt-2 mb-0">{{ __('До полной готовности платформы') }}: 01.03.2027</p>
                                </noscript>
                            </div>
                        </div>--}}
                        <aside class="hero-glossary mt-40" aria-label="{{ __('Ключевые понятия') }}">
                            <span class="hero-glossary__quote" aria-hidden="true">”</span>
                            <div class="hero-glossary__list">
                                <article class="hero-glossary__item">
                                    <h3 class="hero-glossary__term">{{ __('ТОКЕН') }}</h3>
                                    <p class="hero-glossary__text">{{ __('единица учёта, не являющаяся криптовалютой, предназначенная для представления цифрового баланса в некотором активе, иными словами, выполняющая функцию «заменителя ценных бумаг» в цифровом мире. Токены представляют собой запись в регистре, распределённую в блокчейн-цепочке.') }}</p>
                                </article>
                                <article class="hero-glossary__item">
                                    <h3 class="hero-glossary__term">{{ __('RWA (Real World Assets)') }}</h3>
                                    <p class="hero-glossary__text">{{ __('любые материальные активы, которые переносят в цифровой формат на блокчейне: например, золото, недвижимость, ценные бумаги, произведения искусства.') }}</p>
                                </article>
                            </div>
                        </aside>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Особенности платформы — сразу под hero, на всю ширину экрана --}}
<x-guest.home.features-ticker />
{{-- ДЛЯ КОГО --}}
<x-guest.audiences />
{{-- ЦЕЛЬ ЭКОСИСТЕМЫ --}}
<section class="section-box wow fadeIn box-our-track-2 box-our-track-2--dark-stack">
    <div class="ecosystem-goal-promo" id="ecosystem-goal">
        <div class="ecosystem-goal-promo__frame">
            <div class="ecosystem-goal-promo__grid">
                <div class="ecosystem-goal-promo__metrics">
                    <div class="ecosystem-goal-promo__media" aria-hidden="true">
                        <img src="{{ asset('assets/imgs/page/homepage1/hero-goal.png') }}" alt="{{__('СФОРДЭКС')}}" loading="lazy" decoding="async" width="220" height="140">
                    </div>
                    <h2 class="ecosystem-goal-promo__title">{{__('ЦЕЛЬ ЭКОСИСТЕМЫ К ')}} <span class="display-4">{{__('2031')}}</span> {{__('ГОДУ')}}</h2>
                    <div class="list-our-works">
                        <div class="item-work">
                            <h4 class="brand-4"><span class="count ecosystem-count">350</span><span>{{__(' тыс.+')}}</span></h4>
                            <p class="text-lg text-white text-start">{{__('ПРОЕКТОВ')}}<br /><span class="text-sm neutral-200">{{__('Завершенных и активных')}}</span></p>
                        </div>
                        <div class="item-work">
                            <h4 class="brand-4"><span class="count ecosystem-count">7</span><span>{{__(' млн.+')}}</span></h4>
                            <p class="text-lg text-white text-start">{{__('КЛИЕНТОВ')}}<br /><span class="text-sm neutral-200">{{__('Зарегистрировано в экосистеме')}}</span></p>
                        </div>
                        <div class="item-work">
                            <h4 class="brand-4"><span class="count ecosystem-count">700</span><span>{{__(' тыс.+')}}</span></h4>
                            <p class="text-lg text-white text-start">{{__('СДЕЛОК')}}<br /><span class="text-sm neutral-200">{{__('В год')}}</span></p>
                        </div>
                        <div class="item-work">
                            <h4 class="brand-4"><span class="count ecosystem-count">7</span><span>{{__(' млрд.₽+')}}</span></h4>
                            <p class="text-lg text-white text-start">{{__('ОБОРОТ')}} <br /><span class="text-sm neutral-200">{{ __('В год по всем видам сделок.') }}</span></p>
                        </div>
                    </div>
                </div>
                <div class="ecosystem-goal-promo__description">
                    <div class="strate-icon"><span></span>
                        {{ __('НЕКСУС') }}&nbsp;
                        <svg width="20" height="12" viewBox="0 0 20 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M20 2.5L17 0V1.75H0V3.25H17V5L20 2.5Z" fill="currentColor"/>
                            <path d="M0 9.5L3 12V10.25H20V8.75H3V7L0 9.5Z" fill="currentColor"/>
                        </svg>
                        &nbsp;{{ __(' ГАНИМЕД ') }}&nbsp;
                        <svg width="20" height="12" viewBox="0 0 20 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M20 2.5L17 0V1.75H0V3.25H17V5L20 2.5Z" fill="currentColor"/>
                            <path d="M0 9.5L3 12V10.25H20V8.75H3V7L0 9.5Z" fill="currentColor"/>
                        </svg>
                        &nbsp;{{ __(' СФОРДЕКС') }}</div>
                    <h2 class="heading-2 mb-20 text-white">{{ __('НЕКСУС — ТЕХНОЛОГИЧЕСКИЙ И ФИНАНСОВЫЙ ПАРТНЁР') }}</h2>

                    <p class="text-lg neutral-200 mb-10">    {{__('Создать единую цифровую инфраструктуру для привлечения капитала в реальные проекты: бизнес, девелопмент, инфраструктуру и государственно-частное партнёрство, а также обеспечить формирование законного, технологичного и ликвидного рынка цифровых активов, доступного для частных и институциональных инвесторов.') }}</p>
                    <p class="text-lg neutral-200 mb-10">    {{__('Предоставить портфельным инвесторам инструменты цифрового структурирования инвестиций, формирования инвестиционных портфелей и распределения капитала между проектами в соответствии с заданной стратегией, параметрами риска, сроками реализации и целевыми финансовыми показателями.') }}</p>
                    <p class="text-lg neutral-200 mb-10">    {{__('Обеспечить полный цикл сопровождения проектов от привлечения финансирования и реализации инвестиционной стратегии до постпроектного мониторинга, продвижения и реализации продукции и услуг, созданных в рамках экосистемы, через специализированный цифровой маркетплейс.') }}</p>
                    <p class="text-lg neutral-200 mb-10">    {{__('Создать систему дополнительного специализированного токенизированного финансирования и независимой верификации экологических, гуманитарных и социальных инициатив с подтверждением целевого использования средств, оказанной помощи и достигнутых результатов.') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>
{{-- 3 шага + НЕКСУС ИИ + iGND — непрерывная тёмная полоса --}}
<section class="section-box wow fadeIn box-our-track-2 box-our-track-2--dark-stack mt-0">
    {{-- Всего 3 простых шага к началу работы в системе --}}
    <div class="steps-promo" id="how-it-works">
        <div class="steps-promo__frame">
            <div class="steps-promo__grid">
                <div class="steps-promo__intro">
                    <h2 class="steps-promo__title">{{ __('Всего 3 простых шага к началу работы в системе') }}</h2>
                    <p class="steps-promo__lead">{{ __('Простой старт и достижение ваших целей.') }}</p>
                </div>

                <article class="steps-promo__step">
                    <div class="steps-promo__media" aria-hidden="true">
                        <img src="{{ asset('assets/imgs/page/homepage1/img-prepare.png') }}" alt="" loading="lazy" decoding="async" width="240" height="240">
                    </div>
                    <span class="steps-promo__badge" aria-hidden="true">1</span>
                    <h3 class="steps-promo__step-title">{{ __('Регистрация в системе') }}</h3>
                    <p class="steps-promo__step-text">{{ __('Быстрая и простая регистрация даёт доступ сразу в индивидуальное рабочее пространство по выбранной цели на платформе (кабинет инициатора, инвестора, эксперта, аудитора, аналитика и т.д.).') }}</p>
                </article>

                <div class="steps-promo__arrow" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </div>

                <article class="steps-promo__step">
                    <div class="steps-promo__media" aria-hidden="true">
                        <img src="{{ asset('assets/imgs/page/homepage1/img-prepare2.png') }}" alt="" loading="lazy" decoding="async" width="240" height="240">
                    </div>
                    <span class="steps-promo__badge" aria-hidden="true">2</span>
                    <h3 class="steps-promo__step-title">{{ __('Исследования и выбор') }}</h3>
                    <p class="steps-promo__step-text">{{ __('Начало работы с проектом или формирование инвестиционного портфеля. Совместно с экспертами и нашим ИИ подберем наилучшую стратегию привлечения или предложим наиболее интересные и доходные инструменты.') }}</p>
                </article>

                <div class="steps-promo__arrow" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </div>

                <article class="steps-promo__step">
                    <div class="steps-promo__media" aria-hidden="true">
                        <img src="{{ asset('assets/imgs/page/homepage1/img-prepare3.png') }}" alt="" loading="lazy" decoding="async" width="240" height="240">
                    </div>
                    <span class="steps-promo__badge" aria-hidden="true">3</span>
                    <h3 class="steps-promo__step-title">{{ __('Запуск и доход') }}</h3>
                    <p class="steps-promo__step-text">{{ __('Запуск проекта или активация выбранных инвестиционных инструментов. Экосистема автоматизирует ключевые процессы, обеспечивая прозрачность, контроль и стабильный поток привлечения или дохода в реальном времени.') }}</p>
                </article>
            </div>
        </div>
    </div>

    {{-- Управление инвестиционной стратегией и прогресс привлечения с НЕКСУС ИИ --}}
    <div class="ai-strategy-promo" id="nexus-ai-strategy">
        <div class="ai-strategy-promo__frame">
            <div class="ai-strategy-promo__grid">
                <div class="ai-strategy-promo__brand">
                    <img
                        class="ai-strategy-promo__logo"
                        src="{{ asset('assets/imgs/template/nexus-ai.png') }}"
                        alt="{{ __('НЕКСУС ИИ') }}"
                        width="150"
                        height="44"
                        loading="lazy"
                        decoding="async"
                    >
                    <p class="ai-strategy-promo__lead">{{ __('Аналитика, операторы и управление проектами на основе искусственного интеллекта.') }}</p>
                    <p class="ai-strategy-promo__sub">{{ __('Управление инвестиционной стратегией и прогресс привлечения') }}</p>
                </div>

                <div class="ai-strategy-promo__console">
                    <div class="ai-strategy-promo__console-head">

                        <p class="ai-strategy-promo__console-label">{{ __('Оператор консоль') }}</p>
                    </div>
                    <h2 class="ai-strategy-promo__console-title">
                        <a href="{{ route('nexus-ai') }}">{{ __('Глубокая интеграция ИИ расширяет базовые возможности') }}</a>
                    </h2>
                    <ul class="ai-strategy-promo__list">
                        <li>{{ __('Автоматизация проектного скоринга с вынесением индекса инвестиционной привлекательности и решения об алгоритме токенизации, прогнозы по капитализации после завершения проекта.') }}</li>
                        <li>{{ __('ИИ анализирует потоки заявок, конверсии и выплаты, подсвечивая сильные и слабые сегменты портфеля.') }}</li>
                        <li>{{ __('Стратегические дашборды показывают план/факт по привлечению, срокам и доходности для разных групп инвесторов и проектов.') }}</li>
                        <li>{{ __('Встроенный риск‑анализ и комплаенс‑фильтры помогают снижать долю проблемных кейсов и спекулятивных историй.') }}</li>
                        <li>{{ __('Гибкие сценарии стратегии позволяют моделировать доходность и ликвидность портфеля на горизонте 3–5 лет.') }}</li>
                    </ul>
                </div>

                <div class="ai-strategy-promo__visual">
                    <div class="ai-strategy-promo__media">
                        <img
                            src="{{ asset('assets/imgs/page/homepage1/ai-strategy.png') }}"
                            alt="{{ __('НЕКСУС ИИ — интеллектуальный контур платформы') }}"
                            loading="lazy"
                            decoding="async"
                            width="440"
                            height="440"
                        >
                    </div>
                    <a class="btn btn-brand-4 ai-strategy-promo__cta" href="{{ route('nexus-ai') }}">
                        {{ __('Подробнее') }}
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Система iGND — full-bleed тёмный фон на всю ширину --}}
    <div class="ignd-promo">
        <div class="ignd-promo__frame">
            <div class="ignd-promo__grid">
                <div class="ignd-promo__content">
                    <p class="ignd-promo__eyebrow">{{ __('Система iGND') }}</p>
                    <h2 class="ignd-promo__title">{{ __('В случае реализации инвестиционных рисков') }}</h2>
                    <p class="ignd-promo__lead">{{ __('Система смягчения инвестиционных и проектных рисков') }}</p>
                    <p class="ignd-promo__text">
                        {{ __('Автоматизированная система смягчения рисков (смарт-контракт платформы, нативный внутренний токен iGND) для инвесторов и инициаторов проектов') }}
                    </p>
                    <ul class="ignd-promo__list">
                        <li>{{ __('Участникам системы смягчения рисков, в случае реализации инвестиционных рисков по отдельным проектам, начисляются дополнительные специализированные внутренние токены системы.') }}</li>
                        <li>{{ __('Начисление и обращение токенов iGND реализуется через смарт‑контракты блокчейна экосистемы') }}</li>
                        <li>{{ __('Пулы смягчения рисков на базе iGND аккумулируют ресурсы и позволяют при наступлении риск‑событий частично компенсировать их последствия по выбранным планам участия.') }}</li>
                        <li>{{ __('Полученные токены предоставляют право на участие в отобранных инвестиционных возможностях на специальных условиях в пределах, установленных документацией платформы.') }}</li>
                        <li>{{ __('Функционал системы направлен на частичное сглаживание последствий неблагоприятного исхода отдельных проектов') }}</li>
                    </ul>
                    <a class="btn btn-brand-4 ignd-promo__cta" href="{{ route('ignd') }}">
                        {{ __('Подробнее') }}
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                    <p class="ignd-promo__note">
                        {{ __('не является гарантией сохранения капитала или доходности.') }}
                        {{ __('не исключает риск потери инвестированных средств.') }}
                    </p>
                    <span class="ignd-promo__pill">{{ __('смарт-контракт') }} · {{ __('токен iGND') }}</span>
                </div>

                <div class="ignd-promo__visual">
                    <div class="ignd-promo__orbit ignd-promo__orbit--tl">
                        <span class="ignd-promo__orbit-icon" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.6"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M4.9 4.9l2.1 2.1M17 17l2.1 2.1M4.9 19.1 7 17M17 7l2.1-2.1" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                        </span>
                        <span class="ignd-promo__orbit-label">{{ __('Доверие') }}</span>
                    </div>
                    <div class="ignd-promo__orbit ignd-promo__orbit--tr">
                        <span class="ignd-promo__orbit-icon" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M12 3 5 6v5c0 5 3.2 8.4 7 9.8 3.8-1.4 7-4.8 7-9.8V6l-7-3Z" stroke="currentColor" stroke-width="1.6"/><path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <span class="ignd-promo__orbit-label">{{ __('Защита') }}</span>
                    </div>
                    <div class="ignd-promo__orbit ignd-promo__orbit--bl">
                        <span class="ignd-promo__orbit-icon" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="8" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.6"/></svg>
                        </span>
                        <span class="ignd-promo__orbit-label">{{ __('Прозрачность') }}</span>
                    </div>
                    <div class="ignd-promo__orbit ignd-promo__orbit--br">
                        <span class="ignd-promo__orbit-icon" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M4 19V5M4 19h16M8 16V9M12 16v-5M16 16V7" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                        </span>
                        <span class="ignd-promo__orbit-label">{{ __('Стабильность') }}</span>
                    </div>

                    <div class="ignd-promo__shield">
                        <img src="{{ asset('assets/imgs/page/homepage1/sheld-ignd.png') }}" alt="{{ __('Система смягчения инвестиционных рисков iGND') }}" loading="lazy" decoding="async" width="420" height="420">
                    </div>
                    <p class="ignd-promo__tagline">{{ __('Система смягчения инвестиционных и проектных рисков') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>
{{-- Дорожная карта выделена в отдельный компонент, чтобы главная оставалась понятной точкой сборки. --}}
<x-guest.home.roadmap />

{{-- Инвестиционные потребности регионов РФ — интерактивная карта --}}
@include('partials.investment-map-section', ['regionsForMap' => $regionsForMap ?? [], 'mapSvg' => $mapSvg ?? '', 'mapFilterDictionaries' => $mapFilterDictionaries ?? []])

{{-- Новости + FAQ — единая горизонтальная тёмная секция --}}
@php
    $hasNewsFeed = isset($newsFeedItems) && $newsFeedItems->isNotEmpty();
    $newsPlaceholder = asset('assets/imgs/page/homepage1/img-news.png');
@endphp
<section class="section-box wow fadeIn box-our-track-2 box-our-track-2--dark-stack mt-0" id="news-feed-section">
    <div class="news-faq-promo" id="faq">
        <div class="news-faq-promo__frame">
            <header class="news-faq-promo__head">
                <h2 class="news-faq-promo__section-title">{{ __('НОВОСТИ И ВОПРОСЫ') }}</h2>
            </header>
            <div class="news-faq-promo__grid{{ $hasNewsFeed ? '' : ' news-faq-promo__grid--faq-only' }}">
                @if($hasNewsFeed)
                    <div class="news-faq-promo__news">
                        <div class="news-faq-promo__news-head">
                            <div class="news-faq-promo__news-intro">
                                <p class="news-faq-promo__eyebrow">{{ __('Актуальные материалы и обновления платформы из нашего канала ДЗЕН.') }}</p>
                            </div>
                            <div class="news-faq-promo__news-actions">
                                <div class="box-button-slider box-button-slider-team news-faq-promo__nav">
                                    <button type="button" class="swiper-button-prev swiper-button-prev-testimonials swiper-button-prev-3" id="news-carousel-prev" aria-label="{{ __('Назад') }}"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M6.66667 3.33398L2 8.00065M2 8.00065L6.66667 12.6673M2 8.00065H14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></button>
                                    <button type="button" class="swiper-button-next swiper-button-next-testimonials swiper-button-next-3" id="news-carousel-next" aria-label="{{ __('Вперёд') }}"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M9.33333 3.33398L14 8.00065M14 8.00065L9.33333 12.6673M14 8.00065H2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></button>
                                </div>
                            </div>
                        </div>
                        <div class="box-swiper news-faq-promo__swiper">
                            <div class="swiper-container swiper-group-3" id="news-feed-carousel">
                                <div class="swiper-wrapper">
                                    @foreach($newsFeedItems as $item)
                                        @php
                                            $cover = $item->cover_url ?: $newsPlaceholder;
                                            $itemDate = $item->published_at ?? $item->created_at;
                                            $href = $item->permalink ?: ($item->url ?: '#');
                                        @endphp
                                        <div class="swiper-slide">
                                            <article class="news-home-card">
                                                <div class="news-home-card__body">
                                                    @if($itemDate)
                                                        <time class="news-home-card__date" datetime="{{ $itemDate->toDateString() }}">{{ $itemDate->translatedFormat('d F Y') }}</time>
                                                    @endif
                                                    <a class="news-home-card__title" href="{{ $href }}" @if($item->is_external) target="_blank" rel="noopener noreferrer" @endif>{{ e($item->title) }}</a>
                                                    @if($item->description)
                                                        <p class="news-home-card__excerpt">{{ e(str()->limit($item->description, 140)) }}</p>
                                                    @endif
                                                </div>
                                                <a class="news-home-card__media" href="{{ $href }}" @if($item->is_external) target="_blank" rel="noopener noreferrer" @endif>
                                                    <img
                                                        class="news-home-card__img"
                                                        src="{{ $cover }}"
                                                        alt="{{ e($item->title) }}"
                                                        width="600"
                                                        height="400"
                                                        loading="lazy"
                                                        decoding="async"
                                                        onerror="this.onerror=null;this.src='{{ $newsPlaceholder }}';"
                                                    >
                                                </a>
                                                <a class="news-home-card__cta" href="{{ $href }}" @if($item->is_external) target="_blank" rel="noopener noreferrer" @endif>
                                                    <span class="news-home-card__cta-icon" aria-hidden="true">
                                                        <svg width="13" height="13" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M10.6557 3.81393L1.71996 12.7497L0.251953 11.2817L9.18664 2.34592H1.31195V0.269531H12.7321V11.6897H10.6557V3.81393Z" fill="currentColor"></path>
                                                        </svg>
                                                    </span>
                                                    {{ __('Подробнее') }}
                                                </a>
                                            </article>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="news-faq-promo__news-foot">
                            <a class="btn btn-brand-4-sm" href="{{ route('news.index') }}">{{ __('Все новости') }}</a>
                            <a class="news-faq-promo__dzen-link" href="{{ config('dzen.channel_url', 'https://dzen.ru/digital_fintech') }}" target="_blank" rel="noopener noreferrer">
                                <img src="{{ asset('assets/imgs/template/icons/dzen.svg') }}?v={{ config('app.asset_version') }}" alt="" width="18" height="18" decoding="async" aria-hidden="true">
                                {{ __('Канал Дзен') }}
                            </a>
                        </div>
                    </div>
                @endif

                <div class="news-faq-promo__faq">
                    <x-guest.faq-panel-dark
                        :items="$welcomeFaqItems"
                        accordion-id="accordionWelcomeNewsFaq"
                        :lead="$welcomeFaqLead"
                        :all-questions-url="route('documentation')"
                    />
                </div>
            </div>
        </div>
    </div>
</section>
@if($hasNewsFeed)
    @push('scripts')
        <script>
            (function() {
                var el = document.getElementById('news-feed-carousel');
                if (!el || typeof Swiper === 'undefined') return;
                var swiper = new Swiper('#news-feed-carousel', {
                    spaceBetween: 20,
                    slidesPerView: 1,
                    slidesPerGroup: 1,
                    initialSlide: 0,
                    loop: false,
                    watchOverflow: true,
                    observer: false,
                    observeParents: false,
                    cssMode: false,
                    autoplay: { delay: 5000, disableOnInteraction: false },
                    navigation: {
                        nextEl: '#news-carousel-next',
                        prevEl: '#news-carousel-prev'
                    },
                    breakpoints: {
                        576: { slidesPerView: 1 },
                        992: { slidesPerView: 2 },
                        1400: { slidesPerView: 2 }
                    },
                    on: {
                        reachEnd: function () {
                            var self = this;
                            setTimeout(function () { self.slideTo(0); }, 5000);
                        }
                    }
                });
                void swiper;
            })();
        </script>
    @endpush
@endif

{{-- ОТРАСЛЕВЫЕ ИНДИКАТОРЫ --}}
@include('partials.industry-indicators-board', ['indicatorsBoardId' => 'home-indicators-board'])

{{-- лаборатория full-bleed тёмный фон на всю ширину --}}
<section class="section-box wow fadeIn box-our-track-2 box-our-track-2--dark-stack mt-0">
<div class="nx-lab-promo">
    <div class="nx-lab-promo__frame">
        <div class="nx-lab-promo__grid">

            <div class="nx-lab-promo__content">
                <p class="nx-lab-promo__eyebrow">{{ __('Цифровая лаборатория') }}</p>
                <h2 class="nx-lab-promo__title">{{ __('Цифровая лаборатория НЕКСУС') }}</h2>
                <p class="nx-lab-promo__lead">{{ __('Среда для исследования, моделирования и запуска проектов на пересечении технологий, финансов, архитектуры и права.') }}</p>
                <p class="nx-lab-promo__text_white">
                    {{ __('Цифровая лаборатория — инфраструктура для экспериментов, где каждый проект проходит через четыре дисциплины одновременно.') }}
                </p>
                <ul class="nx-lab-promo__list">
                    <li>{{ __('Междисциплинарность по умолчанию. Архитектура, код, финансы и право работают в одном проектном потоке, а не последовательно.') }}</li>
                    <li>{{ __('Прототип вместо презентации. Результат работы — работающая модель, а не только концепт.')}}</li>
                    <li>{{ __('Проверяемость. Каждая гипотеза получает метрику, бюджет и юридическую рамку.') }}</li>
                    <li>{{ __('Открытость к экспериментам. Лаборатория ведёт собственные исследования параллельно с клиентскими проектами.') }}</li>
                    <li>{{ __('Модульность. Сервисы собираются под задачу, как конструктор.') }}</li>
                </ul>
                <ul class="hero-legal__list" role="list">
                    <li>
                                            <span class="hero-legal-chip" title="{{ __('Архитектура') }}">
                                                   <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-building2 lucide-building-2 h-5 w-5 nx-text-lime" aria-hidden="true"><path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"></path><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"></path><path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"></path><path d="M10 6h4"></path><path d="M10 10h4"></path><path d="M10 14h4"></path><path d="M10 18h4"></path></svg>
                                                {{--<span class="hero-legal-chip__code">{{ __('Модели процессов, архитектуры.') }}</span><br>--}}
                                                <span class="hero-legal-chip__hint">{{ __('Цифровое моделирование.') }}</span>
                                            </span>
                    </li>
                    <li>
                                            <span class="hero-legal-chip" title="{{ __('Код') }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chart-column h-5 w-5 nx-text-lime" aria-hidden="true"><path d="M3 3v16a2 2 0 0 0 2 2h16"></path><path d="M18 17V9"></path><path d="M13 17V5"></path><path d="M8 17v-3"></path></svg>
                                                <span class="hero-legal-chip__hint">{{ __('Аналитические панели экономики и рисков.') }}</span>
                                            </span>
                    </li>
                    <li>
                                            <span class="hero-legal-chip" title="{{ __('Код') }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-code-xml h-5 w-5 nx-text-lime" aria-hidden="true"><path d="m18 16 4-4-4-4"></path><path d="m6 8-4 4 4 4"></path><path d="m14.5 4-5 16"></path></svg>
                                                <span class="hero-legal-chip__hint">{{ __('Прототипы, MVP и автоматизация, версионирование решений.') }}</span>
                                            </span>
                    </li>
                    <li>
                                            <span class="hero-legal-chip" title="{{ __('Автоматизация договоров, комплаенса и IP-структур.') }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-pen-line h-5 w-5 nx-text-lime" aria-hidden="true"><path d="m18 5-2.414-2.414A2 2 0 0 0 14.172 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2"></path><path d="M21.378 12.626a1 1 0 0 0-3.004-3.004l-4.01 4.012a2 2 0 0 0-.506.854l-.837 2.87a.5.5 0 0 0 .62.62l2.87-.837a2 2 0 0 0 .854-.506z"></path><path d="M8 18h1"></path></svg>
                                                <span class="hero-legal-chip__hint">{{ __('Автоматизация договоров, комплаенса и IP-структур.') }}</span>
                                            </span>
                    </li>

                    <li>
                                            <span class="hero-legal-chip" title="{{ __('API-шина') }}">

                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plug h-5 w-5 text-[#0E0E0E]" aria-hidden="true"><path d="M12 22v-5"></path><path d="M9 8V2"></path><path d="M15 8V2"></path><path d="M18 8v5a4 4 0 0 1-4 4h-4a4 4 0 0 1-4-4V8Z"></path></svg>
                                                <span class="hero-legal-chip__hint">{{ __('API-шина. Связывает модельрование, финансы, аналитику, код и документооборот.') }}</span>
                                            </span>
                    </li>
                </ul>
                <a class="btn btn-brand-4 nx-lab-promo__cta" href="{{ route('nexus-lab') }}">
                    {{ __('Подробнее') }}
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
            </div>
            <div class="nx-lab-promo__visual" >
                <div class="nx-lab-promo__orbit nx-lab-promo__orbit--tl">
                        <span class="nx-lab-promo__orbit-icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-scan-search h-5 w-5 nx-text-lime" aria-hidden="true"><path d="M3 7V5a2 2 0 0 1 2-2h2"></path><path d="M17 3h2a2 2 0 0 1 2 2v2"></path><path d="M21 17v2a2 2 0 0 1-2 2h-2"></path><path d="M7 21H5a2 2 0 0 1-2-2v-2"></path><circle cx="12" cy="12" r="3"></circle><path d="m16 16-1.9-1.9"></path></svg>
                        </span>
                    <span class="nx-lab-promo__orbit-label">{{ __('Архитектурная мастерская') }}</span>
                </div>
                <div class="nx-lab-promo__orbit nx-lab-promo__orbit--bc">
                        <span class="nx-lab-promo__orbit-icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-flask-conical h-6 w-6 nx-text-lime" aria-hidden="true"><path d="M14 2v6a2 2 0 0 0 .245.96l5.51 10.08A2 2 0 0 1 18 22H6a2 2 0 0 1-1.755-2.96l5.51-10.08A2 2 0 0 0 10 8V2"></path><path d="M6.453 15h11.094"></path><path d="M8.5 2h7"></path></svg>
                        </span>
                    <span class="nx-lab-promo__orbit-label-center uppercase">{{ __('Облачное ядро') }}</span>
                </div>
                <div class="nx-lab-promo__orbit nx-lab-promo__orbit--tr">
                        <span class="nx-lab-promo__orbit-icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-cpu h-6 w-6 nx-text-lime" aria-hidden="true"><path d="M12 20v2"></path><path d="M12 2v2"></path><path d="M17 20v2"></path><path d="M17 2v2"></path><path d="M2 12h2"></path><path d="M2 17h2"></path><path d="M2 7h2"></path><path d="M20 12h2"></path><path d="M20 17h2"></path><path d="M20 7h2"></path><path d="M7 20v2"></path><path d="M7 2v2"></path><rect x="4" y="4" width="16" height="16" rx="2"></rect><rect x="8" y="8" width="8" height="8" rx="1"></rect></svg>
                        </span>
                    <span class="nx-lab-promo__orbit-label">{{ __('Инженерный хаб') }}</span>
                </div>
                <div class="nx-lab-promo__orbit nx-lab-promo__orbit--bl">
                        <span class="nx-lab-promo__orbit-icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-trending-up h-6 w-6 nx-text-lime" aria-hidden="true"><path d="M16 7h6v6"></path><path d="m22 7-8.5 8.5-5-5L2 17"></path></svg>
                        </span>
                    <span class="nx-lab-promo__orbit-label">{{ __('Финансовая аналитика') }}</span>
                </div>
                <div class="nx-lab-promo__orbit nx-lab-promo__orbit--br">
                        <span class="nx-lab-promo__orbit-icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shield-check h-6 w-6 nx-text-lime" aria-hidden="true"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path><path d="m9 12 2 2 4-4"></path></svg>
                        </span>
                    <span class="nx-lab-promo__orbit-label">{{ __('Правовой контур') }}</span>
                </div>

                <div class="nx-lab-promo__shield">
                    <img src="{{ asset('assets/imgs/page/homepage1/nx-lab.png') }}" alt="{{ __('Система смягчения инвестиционных рисков nx-lab') }}" loading="lazy" decoding="async" width="420" height="420">
                </div>

            </div>
        </div>
        <div class="lab-contours">
            <article class="lab-contours__tile">
                <span class="team-contours__check" aria-hidden="true"></span>
                <h3 class="team-contours__title">{{ __('01. Диагностика проекта') }}</h3>
                <p class="team-contours__text">{{ __('Экспресс-аудит идеи по четырём осям — пространство, технология, деньги, право.') }}</p>
            </article>
            <article class="lab-contours__tile">
                <span class="team-contours__check" aria-hidden="true"></span>
                <h3 class="team-contours__title">{{ __('02. Лабораторный спринт') }}</h3>
                <p class="team-contours__text">{{ __('Короткий цикл от гипотезы до прототипа за фиксированный срок.') }}</p>
            </article>
            <article class="lab-contours__tile">
                <span class="team-contours__check" aria-hidden="true"></span>
                <h3 class="team-contours__title">{{ __('03. Цифровой двойник') }}</h3>
                <p class="team-contours__text">{{ __('Модель процесса с привязанной экономикой и юридическими ограничениями.') }}</p>
            </article>
            <article class="lab-contours__tile">
                <span class="team-contours__check" aria-hidden="true"></span>
                <h3 class="team-contours__title">{{ __('04. Аналитические продукты') }}</h3>
                <p class="team-contours__text">{{ __('Финмодели, дашборды, сценарии развития.') }}</p>
            </article>
            <article class="lab-contours__tile">
                <span class="team-contours__check" aria-hidden="true"></span>
                <h3 class="team-contours__title">{{ __('05. Правовая песочница') }}</h3>
                <p class="team-contours__text">{{ __('Тестирование бизнес-моделей в рамках регуляторных ограничений.') }}</p>
            </article>
            <article class="lab-contours__tile">
                <span class="team-contours__check" aria-hidden="true"></span>
                <h3 class="team-contours__title">{{ __('06. Образовательный контур') }}</h3>
                <p class="team-contours__text">{{ __('Воркшопы и программы по междисциплинарному проектированию.') }}</p>
            </article>

        </div>
    </div>
</div>
</section>
{{-- КОМАНДА — галерея руководителей + полоса контуров --}}
{{--<section class="section-box wow box-why-trusted-black team-section" id="team">
    <div class="container">
        <div class="team-block">
            <div class="team-block__head">
                <a class="btn btn-brand-4-sm" href="#onwer">{{ __('Руководители команды и проекта') }}</a>
                <h2 class="team-block__title">{{ __('Команда, которая строит новый стандарт проектного запуска и цифровых инвестиций') }}</h2>
            </div>

            <div class="team-leaders" id="onwer">
                <article class="team-leader">
                    <div class="team-leader__photo">
                        <img src="{{ asset('assets/imgs/page/homepage1/img-review.png') }}" alt="{{ __('ЮРИЙ ХЕ') }}" loading="lazy" decoding="async" width="420" height="420">
                    </div>
                    <h3 class="team-leader__name">{{ __('ЮРИЙ ХЕ') }}</h3>
                    <p class="team-leader__role">{{ __('Генеральный директор - соучредитель') }}</p>
                    <p class="team-leader__quote">{{ __('Мы создаём не просто бизнес‑платформу для инвестиций, а новую инфраструктуру рынка, где цифровые инструменты становятся понятным, прозрачным и эффективно работающим каналом капитала в реальную экономику.') }}</p>
                    <div class="team-leader__stars" aria-hidden="true">
                        <img src="{{ asset('assets/imgs/page/homepage1/star.svg') }}" alt=""><img src="{{ asset('assets/imgs/page/homepage1/star.svg') }}" alt=""><img src="{{ asset('assets/imgs/page/homepage1/star.svg') }}" alt=""><img src="{{ asset('assets/imgs/page/homepage1/star.svg') }}" alt=""><img src="{{ asset('assets/imgs/page/homepage1/star.svg') }}" alt="">
                    </div>
                </article>

                <article class="team-leader">
                    <div class="team-leader__photo">
                        <img src="{{ asset('assets/imgs/page/homepage1/img-review-finance.png') }}" alt="{{ __('АДЫЛ НУРМАНБЕТОВ') }}" loading="lazy" decoding="async" width="420" height="420">
                    </div>
                    <h3 class="team-leader__name">{{ __('АДЫЛ НУРМАНБЕТОВ') }}</h3>
                    <p class="team-leader__role">{{ __('Финансовый директор - соучредитель') }}</p>
                    <p class="team-leader__quote">{{ __('Финансовая архитектура платформы выстроена так, чтобы обеспечивать прозрачную структуру капитала, контролируемую доходность инструментов и устойчивость модели роста на каждом этапе проектного цикла.') }}</p>
                    <div class="team-leader__stars" aria-hidden="true">
                        <img src="{{ asset('assets/imgs/page/homepage1/star.svg') }}" alt=""><img src="{{ asset('assets/imgs/page/homepage1/star.svg') }}" alt=""><img src="{{ asset('assets/imgs/page/homepage1/star.svg') }}" alt=""><img src="{{ asset('assets/imgs/page/homepage1/star.svg') }}" alt=""><img src="{{ asset('assets/imgs/page/homepage1/star.svg') }}" alt="">
                    </div>
                </article>

                <article class="team-leader">
                    <div class="team-leader__photo">
                        <img src="{{ asset('assets/imgs/page/homepage1/img-review-k.png') }}" alt="{{ __('КИРИЛЛ БОЯРИНОВ') }}" loading="lazy" decoding="async" width="420" height="420">
                    </div>
                    <h3 class="team-leader__name">{{ __('КИРИЛЛ БОЯРИНОВ') }}</h3>
                    <p class="team-leader__role">{{ __('Автор платформы, системный архитектор - соучредитель') }}</p>
                    <p class="team-leader__quote">{{ __('Я проектирую платформу как целостный механизм, в котором архитектура, код и каждый технический узел связаны в одну логику — превратить сложную финансовую “машину” в управляемую, безопасную и предсказуемую среду роста для проектов и инвесторов.') }}</p>
                    <div class="team-leader__stars" aria-hidden="true">
                        <img src="{{ asset('assets/imgs/page/homepage1/star.svg') }}" alt=""><img src="{{ asset('assets/imgs/page/homepage1/star.svg') }}" alt=""><img src="{{ asset('assets/imgs/page/homepage1/star.svg') }}" alt=""><img src="{{ asset('assets/imgs/page/homepage1/star.svg') }}" alt=""><img src="{{ asset('assets/imgs/page/homepage1/star.svg') }}" alt="">
                    </div>
                </article>
            </div>

            <div class="team-contours" id="team-contours">
                <article class="team-contours__tile">
                    <div class="team-contours__media" aria-hidden="true">
                        <img src="{{ asset('assets/imgs/page/homepage1/team-contour-1.png') }}" alt="" loading="lazy" decoding="async" width="640" height="480">
                    </div>
                    <span class="team-contours__check" aria-hidden="true"></span>
                    <h3 class="team-contours__title">{{ __('Инженерный контур') }}</h3>
                    <p class="team-contours__text">{{ __('Backend, frontend, mobile, DevOps и QA — собирают клиентский слой цифрового банка, личные кабинеты, API‑шлюз к ОИС НЕКСУС и технологический слой ГАНИМЕД в единую управляемую среду.') }}</p>
                </article>
                <article class="team-contours__tile">
                    <div class="team-contours__media" aria-hidden="true">
                        <img src="{{ asset('assets/imgs/page/homepage1/team-contour-2.png') }}" alt="" loading="lazy" decoding="async" width="640" height="480">
                    </div>
                    <span class="team-contours__check" aria-hidden="true"></span>
                    <h3 class="team-contours__title">{{ __('Методологи проектного цикла') }}</h3>
                    <p class="team-contours__text">{{ __('Описывают, как проект проходит путь от заявки инициатора до выпуска ЦФА, размещения, контроля траншей и выплат: структуры финансирования, KPI, ковенанты и регламенты, которые затем становятся правилами ОИС и сценариями в экосистеме.') }}</p>
                </article>
                <article class="team-contours__tile">
                    <div class="team-contours__media" aria-hidden="true">
                        <img src="{{ asset('assets/imgs/page/homepage1/team-contour-3.png') }}" alt="" loading="lazy" decoding="async" width="640" height="480">
                    </div>
                    <span class="team-contours__check" aria-hidden="true"></span>
                    <h3 class="team-contours__title">{{ __('Аналитики и риск‑менеджеры') }}</h3>
                    <p class="team-contours__text">{{ __('Следят за концентрацией портфелей, отклонениями plan/fact, просрочками и событиями по выпускам; формируют сигналы для инвесторов в кабинете и для операционного контура ОИС — до того, как риск превращается в регуляторный или репутационный инцидент.') }}</p>
                </article>
                <article class="team-contours__tile">
                    <div class="team-contours__media" aria-hidden="true">
                        <img src="{{ asset('assets/imgs/page/homepage1/team-contour-4.png') }}" alt="" loading="lazy" decoding="async" width="640" height="480">
                    </div>
                    <span class="team-contours__check" aria-hidden="true"></span>
                    <h3 class="team-contours__title">{{ __('Специалисты комплаенс и правового блока') }}</h3>
                    <p class="team-contours__text">{{ __('Выстраивают допуск участников и проектов под 282‑ФЗ, 115‑ФЗ и требования Банка России к ОИС: KYC/KYB, раскрытие, договорная модель выпуска, взаимодействие с депозитарным и расчётным контуром — отдельно от маркетингового бренда цифрового банка.') }}</p>
                </article>
                <article class="team-contours__tile">
                    <div class="team-contours__media" aria-hidden="true">
                        <img src="{{ asset('assets/imgs/page/homepage1/team-contour-5.png') }}" alt="" loading="lazy" decoding="async" width="640" height="480">
                    </div>
                    <span class="team-contours__check" aria-hidden="true"></span>
                    <h3 class="team-contours__title">
                        <a href="{{ route('nexus-ai') }}">{{ __('Операторы скоринга, ML и оптимизации (НЕКСУС ИИ)') }}</a>
                    </h3>
                    <p class="team-contours__text">{{ __('Обучают и разрабатывают модели предварительного скоринга проектов, подбора инструментов для инвестора и раннего выявления аномалий, контроль параметров допуска и мониторинг обязательств без подмены юридического решения алгоритмом.') }}</p>
                </article>
            </div>
        </div>
    </div>
</section>--}}



@endsection

@push('scripts')
    @php
        $v = config('app.asset_version');
    @endphp
    <script src="{{ asset('assets/js/public-launch-countdown.js') }}?v={{ $v }}"></script>
    <script src="{{ asset('assets/js/industry-indicators.js') }}?v={{ $v }}" defer></script>
@endpush
