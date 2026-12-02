@extends('layouts.guest.guest')

@section('metaDescription')
{{ __('ГАНИМЕД — высокопроизводительная распределённая вычислительная платформа на Go с гибридным консенсусом PoW+PoSA, EVM/WASM/MoveVM и многотокеновой моделью GND+GANI+mGND. Блокчейн для реальных активов и экосистемы НЕКСУС.') }}
@endsection

@section('metaKeywords')
{{ __('ГАНИМЕД, блокчейн, PoW, PoSA, mGND, майнинг, ГОСТ-криптография, GNDst-1, токенизация RWA, комплаенс, НЕКСУС, смарт-контракты') }}
@endsection

@section('ogImage')
{{ asset('assets/imgs/page/homepage1/gndgani.png') }}
@endsection

@section('content')
@php
    $pageTitle = __('ГАНИМЕД');
@endphp
{{-- ГАНИМЕД --}}
<section class="section-box wow animate__animated animate__fadeIn ganimed-hero animated pt-130" style="visibility: visible;" id="ganimed-hero">
    <div class="container">
        <div class="text-center"><a class="btn btn-brand-5" href="{{ url('https://main-node.gnd-net.com') }}" target="_blank" rel="noopener noreferrer">{{ __('Гибридный блокчейн') }}</a>
            <h1 class="display-1 neutral-0 text-semibold pt-3">{{ __('ГАНИМЕД') }}</h1>
            <h2 class="mb-25 mt-15 neutral-0">{{ __(' в экосистеме') }} <br class="d-none d-lg-block">{{ __('НЕКСУС') }}</h2>
            <p class="text-md neutral-300 mb-55">{{ __('умная распределённая вычислительная платформа с гибридным консенсусом PoW+PoSA, ГОСТ‑криптографией и многотокеновой экономикой GND+GANI+mGND, ') }}<br class="d-none d-lg-block">{{ __('созданная для токенизации реальных активов в российской юрисдикции.') }}</p>
        </div>
        <div class="row">
            <div class="col-lg-4 col-sm-6">
                <div class="card-features-5">
                    <div class="card-image"> <i class="fi-rr-layout-fluid color-green"></i></div>
                    <div class="card-info">
                        <h6>{{__('Смарт‑блокчейн для российской токенизации')}}</h6>
                        <p class="text-sm neutral-500">{{__('ГАНИМЕД изначально спроектирован под российский контур цифровых финансовых активов и ГОСТ‑криптографию, совмещая закрытый/открытый блокчейн и требования локального регулятора.')}}</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6">
                <div class="card-features-5">
                    <div class="card-image"> <i class="fi-rr-chart-network color-green"></i></div>
                    <div class="card-info">
                        <h6>{{__('Стандарт токенов GNDst‑1 с KYC «из коробки»')}}</h6>
                        <p class="text-sm neutral-500">{{__('В стандарте токена сразу зашиты параметры проверки клиентов, белые и чёрные списки и фиксация прав, поэтому выпуск токенов под реальные активы не превращается в отдельный комплаенс‑проект.')}}</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6">
                <div class="card-features-5">
                    <div class="card-image"> <i class="fi-rr-flip-horizontal color-green"></i></div>
                    <div class="card-info">
                        <h6>{{__('Гибридный консенсус PoW+PoSA')}}</h6>
                        <p class="text-sm neutral-500">{{__('Уникальная схема гибридного консенсуса (Proof-of-Work / Proof-of-Stake / Proof-of-Authority) объединяет вычислительную защиту сети, экономическую ответственность валидаторов и роль надёжных операторов — что важно для инфраструктурных и регулируемых активов.')}}</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6">
                <div class="card-features-5">
                    <div class="card-image"> <i class="fi-rr-head-side-thinking color-green"></i></div>
                    <div class="card-info">
                        <h6>{{__('Искусственный интеллект как «мозг» сети')}}</h6>
                        <p class="text-sm neutral-500">{{__('Сеть изначально задумана с интеллект‑слоем на основе графовых нейросетей: он анализирует поведение узлов и транзакций и помогает управлять рисками, нагрузкой и параметрами консенсуса в реальном времени.')}}</p>
                        <p class="text-sm neutral-500 mt-10 mb-0"><a href="{{ route('nexus-ai') }}">{{ __('См. также НЕКСУС ИИ — мозг экосистемы') }}</a></p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6">
                <div class="card-features-5">
                    <div class="card-image"> <i class="fi-rr-shield-check color-green"></i></div>
                    <div class="card-info">
                        <h6>{{__('Встроенные предохранители для DeFi‑экосистемы')}}</h6>
                        <p class="text-sm neutral-500">{{__('В протокол включены механизмы аварийного торможения и штрафов для узлов, которые работают как элементы защиты на уровне всей сети, а не только отдельного смарт‑контракта.')}}</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6">
                <div class="card-features-5">
                    <div class="card-image"> <i class="fi-rr-resources color-green"></i></div>
                    <div class="card-info">
                        <h6>{{__('Три виртуальные машины в одном блокчейне')}}</h6>
                        <p class="text-sm neutral-500">{{__('Поддержка трёх сред исполнения смарт‑контрактов (EVM, WASM и MoveVM) позволяет запускать разные типы приложений в одной сети без смены инфраструктуры.')}}</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6">
                <div class="card-features-5">
                    <div class="card-image"> <i class="fi-rr-hammer color-green"></i></div>
                    <div class="card-info">
                        <h6>{{__('Майнинг инфраструктуры mGND')}}</h6>
                        <p class="text-sm neutral-500">{{__('Участники сети могут подключаться к добыче инфраструктурного токена mGND, обеспечивая вычислительную защиту сети: создание блоков (PoW), валидацию транзакций (PoS) и исполнение смарт‑контрактов (PoA). Вознаграждение начисляется за подтверждённую работу, полезную сети.')}}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center mt-80">
            <p class="text-xl neutral-0">{{__('Блокчейн для ')}}<span class="color-green">{{__('реальных активов и реального права')}}</span></p>
            <a class="btn btn-brand-5 mt-2 uppercase" href="{{ url('https://scan.gnd-net.com') }}" target="_blank" rel="noopener noreferrer">{{__('Сканер ГАНИМЕД - scan.gnd-net.com')}}</a>
        </div>
    </div>
</section>
{{-- Особенности --}}
<section class="section-box box-all-in-one animated box-pricing-2" id="ganimed-features">
    <div class="container">
        <div class="row align-items-start">
            <div class="col-12 col-lg-4 mb-30">
                <h2 class="header-2 neutral-1000 uppercase">{{ __('Особенности') }}</h2>
            </div>
            <div class="col-12 col-lg-8 mb-30">
                <p class="text-lg neutral-700">{{ __('ГАНИМЕД (GANIMED) — высокопроизводительная распределённая вычислительная платформа, разработанная на языке Go, с гибридным консенсусом PoW+PoSA (Proof-of-Work / Proof-of-Stake / Proof-of-Authority), EVM-совместимой виртуальной машиной, поддержкой WASM и MoveVM и многотокеновой экономической моделью (GND + GANI + майнинговый mGND).') }}</p>
            </div>
        </div>
        <div class="row mt-40">
            <div class="col-12 col-lg-5">
                <div class="card-design">
                    <div class="card-image"><img alt="{{__('Блокчейн для реальных активов')}}" src="{{ asset('assets/imgs/page/homepage6/ready.png') }}" loading="lazy" decoding="async"></div>
                    <div class="card-info">
                        <p class=" text-xl mb-30">{{__('Блокчейн для реальных активов')}}</p>
                        <p class="text-lg card-desc">{{__('ГАНИМЕД создан как основа для токенизации «понятных» вещей — недвижимости, бизнеса, инфраструктурных проектов и других реальных активов, а не ради спекуляций «ради токена»')}}</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-7">
                <div class="card-design card-design-style2">
                    <div class="card-image"><img alt="{{__('Интеллектуальный слой')}}" src="{{__(asset('assets/imgs/page/homepage6/integration.png'))}}" loading="lazy" decoding="async"></div>
                    <div class="card-info">
                        <p class=" text-xl mb-30">{{__('Интеллектуальный слой на основе ИИ анализирует своё состояние с помощью моделей искусственного интеллекта, чтобы лучше управлять нагрузкой, рисками и параметрами работы блокчейна по мере роста экосистемы.')}}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-lg-4">
                <div class="card-design card-design-style4">
                    <div class="card-image"><img alt="{{__('Экосистема - не одиночная сеть')}}" src="{{ asset('assets/imgs/page/homepage6/design.png') }}" loading="lazy" decoding="async"></div>
                    <div class="card-info">
                        <p class=" text-xl mb-30">{{__('Экосистема - не одиночная сеть')}}</p>
                        <p class="text-lg card-desc">{{__('ГАНИМЕД реализован как технологическое ядро для целой экосистемы: инвестиционная платформа, вторичный рынок, депозитарий, маркетплейс — всё работает на одной технологической базе.')}}</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-4">
                <div class="card-design card-design-style3">
                    <div class="card-image"><img alt="{{__('Прозрачные правила')}}" src="{{ asset('assets/imgs/page/homepage6/fast.png') }}" loading="lazy" decoding="async"></div>
                    <div class="card-info">
                        <p class=" text-xl mb-30">{{__('Прозрачные правила')}}</p>
                        <p class="text-lg card-desc">{{__('Условия выпуска токенов, ограничения, права и роли участников, данные системы смягчения заранее зашиваются в протокол и смарт‑контракты, поэтому участники видят правила и могут им доверять, а не полагаться на чьи‑то обещания.')}}</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-4">
                <div class="card-design card-design-style5">
                    <div class="card-image"><img alt="{{__('Токены')}}" src="{{ asset('assets/imgs/page/homepage6/power.png') }}" loading="lazy" decoding="async"></div>
                    <div class="card-info">
                        <p class=" text-xl mb-30">{{__('Токены в сети могут отражать долю в проекте, право на доход или актив, который стоит за сделкой, убирая часть бумажной волокиты и делая учёт прозрачным в онлайне.')}}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <p class="text-sm neutral-700">{{ __('Платформа предназначена для: создания и функционирования децентрализованных приложений (dApps); токенизации проектного инвестирования, токенизации реальных активов (RWA) — недвижимости, долговых и долевых инструментов; выпуска и обращения цифровых финансовых активов (ЦФА) по 259-ФЗ; обеспечения работы DeFi-протоколов; интеграции с IoT для автоматизированных расчётов; предоставления инфраструктуры для корпоративных и государственных заказчиков; организации майнинга инфраструктурного токена mGND и распределённой вычислительной защиты сети.') }}</p>
                <p class="text-sm neutral-700">{{ __('ГАНИМЕД входит в единую инфраструктуру платформы НЕКСУС вместе с каталогом проектов, вторичным рынком СФОРДЕКС, цифровым депозитарием НЕКСУС-ДЕПО и маркетплейсом НЕКСУС.') }}</p>
                <p class="text-sm neutral-700">{{ __('Проект функционирует в двойной юрисдикции: РФ (259-ФЗ, ЦБ РФ) и международные площадки.') }}</p>
            </div>
        </div>
    </div>
</section>
{{-- Характеристики --}}
<section class="section-box wow animate__animated animate__fadeIn box-preparing-3 animated" style="visibility: visible;">
    <div class="container">
        <div class="text-center">
            <h2 class="neutral-0 mb-20 uppercase">{{__('Характеристики')}}</h2>
            <p class="text-lg neutral-700">{{__('Техническая основа блокчейна: скорость и надёжность, используемая криптография, поддержка разных сред для смарт‑контрактов, механизм консенсуса и многослойная архитектура, на которой строятся приложения и сервисы')}}</p>
        </div>
        <div class="row mt-90">
            <div class="col-12 col-md-4">
                <div class="card-preparing-3">
                    <div class="card-image card-image-center ">
                        <i class="fi-rr-time-fast text-green h2 h"></i>
                    </div>
                    <div class="card-info">
                            <h5 class="text-22-bold">{{__('Производительность')}}</h5>
                        <p class="text-start neutral-200">{{ __('Целевые показатели: ') }}</p>
                   <p class="text-start">{{ __('- 1 500–5 000 TPS') }}</p>
                   <p class="text-start">{{ __('- время блока 3 секунды') }}</p>
                   <p class="text-start">{{ __('- финализация ≤ 10 секунд') }}</p>
                   <p class="text-start">{{ __('- uptime ≥ 99,9%') }}</p>
                   <p class="text-start">{{ __('- до 1 000 000 активных адресов без деградации') }}</p>
                   <p class="text-start">{{ __('- API до 10 000 RPS при задержке 500 ms') }}</p>
                   <p class="text-start">{{ __('- горизонт майнинга (эпоха наград PoW) — 6 часов') }}</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card-preparing-3">
                    <div class="card-image card-image-center ">
                        <i class="fi-rr-shield text-green h2 h"></i>
                    </div>
                    <div class="card-info">
                        <h5 class="text-22-bold">{{__('Криптография по ГОСТ')}}</h5>
                        <p class="text-start">{{ __('- ГОСТ 34.10-2018 (подпись ECGOST)') }}</p>
                        <p class="text-start">{{ __('- ГОСТ 34.11-2018 (хэш Стрибог) — включая хеширование PoW-блоков и Proof-of-Work заголовков') }}</p>
                        <p class="text-start">{{ __('- ГОСТ 34.12-2015 (Кузнечик/Магма)') }}</p>
                        <p class="text-start">{{ __('- интеграция через КриптоПро CSP') }}</p>
                        <p class="text-start">{{ __('- сертификация ФСБ (СКЗИ)') }}</p>
                        <p class="text-start">{{ __('- Соответствие 259-ФЗ, 282-ФЗ, 289-ФЗ, 115-ФЗ, 152-ФЗ, 187-ФЗ') }}</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card-preparing-3">
                    <div class="card-image card-image-center ">
                        <i class="fi-rr-compress-alt text-green h2 h"></i>
                    </div>
                    <div class="card-info">
                        <h5 class="text-22-bold">{{__('Мульти-VM и смарт‑контракты')}}</h5>
                        <p class="text-start">{{ __('- EVM (Solidity)') }}</p>
                        <p class="text-start">{{ __('- WASM (Rust, C++, AssemblyScript)') }}</p>
                        <p class="text-start">{{ __('- Совместимость с Ethereum (ETH/Tron)') }}</p>
                        <p class="text-start">{{ __('- миграция dApps') }}</p>
                        <p class="text-start">{{ __('- cмарт‑контракты для выпуска токенов, iGND, ЦФА, УЦП, эскроу, купона и погашения') }}</p>
                        <p class="text-start">{{ __('- контур майнинговых контрактов: учёт майнеров, распределение наград, реестр пулов, регулирование сложности') }}</p>
                        <p class="text-start">{{ __('- песочница исполнения и аудит кода') }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-md-6">
                <div class="card-preparing-3">
                    <div class="card-image card-image-center ">
                        <i class="fi-rr-shuffle h2"></i>
                    </div>
                    <div class="card-info">
                        <h5 class="text-22-bold">{{__('Консенсус PoW+PoSA')}}</h5>
                        <p class="text-start">{{ __('- гибридный консенсус Proof-of-Work / Proof-of-Stake / Proof-of-Authority') }}</p>
                        <p class="text-start">{{ __('- PoW-слой: создание блоков по доказательству работы; вычислительная сложность с автоматическим ретаргетингом по эпохам') }}</p>
                        <p class="text-start">{{ __('- PoS-слой: динамическое переключение PoS ↔ PoA по встроенному алгоритму; ≥ 100 валидаторов; slashing 1,5% при сбое') }}</p>
                        <p class="text-start">{{ __('- PoA-слой: финализация исполнения смарт‑контрактов уполномоченными узлами с криптографической необратимостью') }}</p>
                        <p class="text-start">{{ __('- epoch 6 часов (единый горизонт для наград PoW, распределения наград PoS и пересмотра состава полномочных узлов)') }}</p>
                        <p class="text-start">{{ __('- награда за эпоху распределяется пропорционально вкладу: доле хешрейта (PoW), стейку и аптайму (PoS), статусу полномочного узла (PoA)') }}</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="card-preparing-3">
                    <div class="card-image card-image-center ">
                        <i class="fi-rr-layers h2"></i>
                    </div>
                    <div class="card-info">
                        <h5 class="text-22-bold">{{__('Пятислойная архитектура')}}</h5>
                        <p class="text-start">{{ __('- СЛОЙ 0 — физическая инфраструктура и сеть (libp2p, ГОСТ-шифрование), включая майнинговые ноды') }}</p>
                        <p class="text-start">{{ __('- СЛОЙ 1 — данные (блоки, DAG-подграфы, снапшоты), включая PoW-заголовки') }}</p>
                        <p class="text-start">{{ __('- СЛОЙ 2 — консенсус (PoW + PoSA)') }}</p>
                        <p class="text-start">{{ __('- СЛОЙ 3 — исполнение (EVM, WASM, MoveVM)') }}</p>
                        <p class="text-start">{{ __('- СЛОЙ 4 — приложения (REST, RPC, WebSocket API, блок-обозреватель, кошельки, пул-интерфейсы, мониторинг майнера)') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Монеты --}}
<section class="section-box wow fadeIn box-our-track box-pricing-2" id="ganimed-tokens">
    <div class="container">
        <div class="row align-items-lg-start align-items-center">
            <div class="col-12 mb-40 order-1 order-lg-2">
                <div class="box-padding-left-50">
                    <div class="btn btn-brand-4-sm mb-20">{{ __('Нативные монеты ГАНИМЕД') }}</div>
                    <h2 class="heading-2 mb-20 uppercase">{{ __('Токены и стандарт GNDst-1') }}</h2>
                    <p class="text-lg neutral-700">
                        {{__('Создать единую цифровую инфраструктуру для привлечения капитала в реальные проекты (бизнес, девелопмент, инфраструктура, ГЧП).') }}
                        <br>{{__('Обеспечить законный, технологичный и ликвидный рынок цифровых активов, доступный как для частных, так и для институциональных инвесторов.') }}
                        <br>{{__('Предоставить возможность реализации продукции и услуг, запущенных через экосистему, проектов, возможность постпроектного сопровождения.') }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Три токена --}}
        <div class="row block-steps-badges">
            <div class="col-12 col-lg-4 mb-4 mb-lg-0">
                <div class="box-border-rounded h-100">
                    <div class="card-casestudy">
                        <div class="card-title">
                            <h6 class="mb-0"><span class="number">1</span>{{ __('Токен GND') }}</h6>
                            <p class="text-sm neutral-500 mb-0">{{ __('Утилитарный · эмиссия 1 млрд') }}</p>
                        </div>
                        <div class="card-desc">
                            <p class="text-md neutral-800">{{ __('Нативный утилитарный токен сети.') }}</p>
                            <ul class="list-unstyled mb-2">
                                <li class="mb-1">{{ __('оплата комиссий (gas)') }}</li>
                                <li class="mb-1">{{ __('стейкинг валидаторов') }}</li>
                                <li class="mb-1">{{ __('обеспечение DeFi') }}</li>
                                <li class="mb-1">{{ __('обеспечение мостов (оракулов)') }}</li>
                                <li class="mb-1">{{ __('деривативный токен на проектные токены и активы в СФОРДЕКС') }}</li>
                            </ul>
                            <p class="mb-0 text-sm neutral-600">{{ __('Инфляционная модель +2–5% в год для вознаграждения валидаторов, 50% комиссий сжигается, создавая дефляционное давление.') }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-4 mb-4 mb-lg-0">
                <div class="box-border-rounded h-100">
                    <div class="card-casestudy">
                        <div class="card-title">
                            <h6 class="mb-0"><span class="number">2</span>{{ __('Токен GANI') }}</h6>
                            <p class="text-sm neutral-500 mb-0">{{ __('Управление · эмиссия 100 млн') }}</p>
                        </div>
                        <div class="card-desc">
                            <p class="text-md neutral-800">{{ __('Токен управления сетью, используемый для голосования и управления экосистемой.') }}</p>
                            <ul class="list-unstyled mb-0">
                                <li class="mb-1">{{ __('право голоса в DAO по параметрам протокола, казначейству, стратегическим партнёрствам') }}</li>
                                <li class="mb-1">{{ __('механика vote-escrow: блокировка до 4 лет даёт множитель до 2× к силе голоса') }}</li>
                                <li class="mb-1">{{ __('кворум ≥ 10% GANI при подтверждении эскроу') }}</li>
                                <li class="mb-0">{{ __('критические решения принимаются при ≥ 66%') }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-4">
                <div class="box-border-rounded h-100">
                    <div class="card-casestudy">
                        <div class="card-title">
                            <h6 class="mb-0"><span class="number">3</span>{{ __('Токен mGND') }}</h6>
                            <p class="text-sm neutral-500 mb-0">{{ __('Майнинговый') }}</p>
                        </div>
                        <div class="card-desc">
                            <p class="text-md neutral-800">{{ __('Технический токен вознаграждения за вклад в вычислительную инфраструктуру сети.') }}</p>
                            <ul class="list-unstyled mb-2">
                                <li class="mb-1">{{ __('эмиссия только через майнинг-модуль протокола: PoW-блоки, валидация PoS, исполнение PoA') }}</li>
                                <li class="mb-1">{{ __('фиксированный потолок предложения и убывающий график наград за эпоху') }}</li>
                                <li class="mb-1">{{ __('встроенная защита от недобросовестного поведения: штрафы за пустые блоки, понижение веса нод с низким аптаймом') }}</li>
                            </ul>
                            <p class="mb-0 text-sm neutral-600">{{ __('Строго утилитарная функция — доступ к ресурсам сети, расчёты за вычисления, участие в консенсусе.') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Стандарт и изображение --}}
        <div class="row mt-60 align-items-center">
            <div class="col-12 col-lg-6">
                <div class="box-border-rounded h-100">
                    <div class="card-casestudy">
                        <div class="card-title"><h6 class="mb-0">{{ __('Стандарт токенов GNDst-1') }}</h6></div>
                        <div class="card-desc">
                            <p class="text-md neutral-800 mb-3">{{ __('GNDst-1 (GANIMED Standard Token v1) — расширенный стандарт токенов, совместимый с ERC-20 и дополненный функциями для токенизации RWA и соблюдения регуляторных требований.') }}</p>
                            <ul class="list-unstyled mb-3">
                                <li class="mb-1"><strong>{{ __('KYC/AML') }}</strong> — {{ __('whitelist/blacklist; интеграция Sumsub/Blockpass через оракулы') }}</li>
                                <li class="mb-1"><strong>{{ __('Travel Rule') }}</strong> — {{ __('данные отправителя/получателя для переводов свыше порога') }}</li>
                                <li class="mb-1"><strong>{{ __('Кросс-чейн') }}</strong> — {{ __('мосты GANIMED-cross (собственный), IBC, LayerZero, Wormhole V2') }}</li>
                                <li class="mb-1"><strong>{{ __('Снапшоты состояний') }}</strong> — {{ __('для начисления дивидендов/дохода') }}</li>
                                <li class="mb-0"><strong>RBAC</strong> — {{ __('Owner, Compliance Officer, Minter, Pauser') }}</li>
                            </ul>
                            <p class="text-sm neutral-600 mb-2">{{ __('Стандарт обеспечивает совместимость с экосистемой НЕКСУС, вторичным рынком СФОРДЕКС и цифровым депозитарием.') }}</p>
                            <p class="text-sm neutral-600 mb-0">{{ __('Техническая документация (API v1.0) доступна в разделе ')}} <a href="{{route('documentation')}}">{{__('«Документация».')}}</a></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-6 mt-40 mt-lg-0 d-none d-lg-block">
                <img class="wow fadeInUp w-80 mx-auto d-block" src="{{ asset('assets/imgs/page/homepage1/gndgani.png') }}" alt="{{ __('Токены GND и GANI') }}" loading="lazy" decoding="async">
            </div>
        </div>

        {{-- Майнинг --}}
        <div class="row mt-60">
            <div class="col-12 col-lg-7">
                <div class="box-border-rounded h-100">
                    <div class="card-casestudy">
                        <div class="card-title"><h6 class="mb-0">{{ __('Смарт-контур майнинга mGND') }}</h6></div>
                        <div class="card-desc">
                            <div class="table-responsive">
                                <table class="table table-sm table-borderless mb-0">
                                    <thead>
                                        <tr>
                                            <th class="text-md neutral-500 text-uppercase" style="width: 35%;">{{ __('Контракт') }}</th>
                                            <th class="text-md neutral-500 text-uppercase">{{ __('Функция') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="text-md neutral-800"><strong>mGndToken</strong></td>
                                            <td class="text-md neutral-700">{{ __('токен награды: эмиссия только от адреса консенсуса, потолок предложения, график эпох') }}</td>
                                        </tr>
                                        <tr>
                                            <td class="text-md neutral-800"><strong>PowBridge</strong></td>
                                            <td class="text-md neutral-700">{{ __('приём и проверка PoW-блоков, ретаргетинг сложности, расчёт доли майнера') }}</td>
                                        </tr>
                                        <tr>
                                            <td class="text-md neutral-800"><strong>MiningRegistry</strong></td>
                                            <td class="text-md neutral-700">{{ __('учёт майнеров и нод, привязка к верифицированному профилю') }}</td>
                                        </tr>
                                        <tr>
                                            <td class="text-md neutral-800"><strong>RewardDistributor</strong></td>
                                            <td class="text-md neutral-700">{{ __('распределение наград за эпоху, Merkle-клеймы, опция реинвеста в стейкинг') }}</td>
                                        </tr>
                                        <tr>
                                            <td class="text-md neutral-800"><strong>StakingEscrow</strong></td>
                                            <td class="text-md neutral-700">{{ __('стейкинг с периодом разблокировки и штрафами за недобросовестную валидацию') }}</td>
                                        </tr>
                                        <tr>
                                            <td class="text-md neutral-800"><strong>ComplianceGate</strong></td>
                                            <td class="text-md neutral-700">{{ __('регуляторный фильтр: ограничение операций для участников из юрисдикций с особым режимом') }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-5 mt-60 mt-lg-0">
                <div class="box-border-rounded h-100">
                    <div class="card-casestudy">
                        <div class="card-title"><h6 class="mb-0">{{ __('Участие в майнинге') }}</h6></div>
                        <div class="card-desc">
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2">{{ __('подключение через собственную ноду или пул; синхронизация по REST, RPC и WebSocket; API-доступ защищён ключами') }}</li>
                                <li class="mb-2">{{ __('совместимость со стандартным струм-протоколом майнинговых пулов') }}</li>
                                <li class="mb-2">{{ __('мониторинг в реальном времени: статистика эпох, задержки блоков, состояние наград') }}</li>
                                <li class="mb-0">{{ __('автоматическая отчётная выгрузка данных о добыче (объём, адрес-идентификатор, пул) для участников из юрисдикций с регуляторными требованиями') }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

                </div>
            </div>
        </div>
    </div>
</section>

{{-- Юридический контур майнинга --}}
<section class="section-box wow fadeIn" id="ganimed-mining-legal">
    <div class="container">
        <div class="text-center mb-60">
            <h2 class="heading-2 neutral-0 mb-20">{{ __('Юридический контур майнинга') }}</h2>
            <p class="text-lg neutral-300">{{ __('Проект разделяет режимы участия для разных юрисдикций.') }}</p>
        </div>
        <div class="ignd-steps-list">
            <x-guest.ignd-step
                :number="1"
                :title="__('Российская Федерация')"
                :paragraphs="[
                    __('Майнинг цифровой валюты регулируется федеральным законодательством. Участие резидентов РФ допустимо в следующем формате:'),
                    __('физические лица — майнинг без включения в реестр при потреблении энергии в пределах установленных государством лимитов;'),
                    __('юридические лица и ИП — только после включения в реестр майнеров ФНС, с регулярной отчётностью и налогообложением по общим ставкам (специальные налоговые режимы к майнингу не применяются);'),
                    __('территориальные ограничения — майнинговая деятельность запрещена или ограничена в ряде регионов РФ; размещение мощностей и нод для резидентов РФ в этих регионах не допускается;'),
                    __('оборот — GND, GANI, mGND, iGND — технические токены протокола блокчейна ГАНИМЕД, используемые исключительно для обеспечения работы блокчейн-инфраструктуры. Они не подлежат прямой продаже, покупке или иному обороту резидентами Российской Федерации в соответствии с российским законодательством (№ 282-ФЗ от 04.08.2026 «О цифровых валютах и цифровых правах»). Операции с цифровой валютой совершаются через лицензированных посредников либо в порядке исключений, предусмотренных законом (в том числе выплата вознаграждения майнеру).'),
                ]"
            />
            <x-guest.ignd-step
                :number="2"
                :title="__('Иные юрисдикции')"
                :paragraphs="[
                    __('Участие регулируется национальным законодательством соответствующей страны; перед подключением ноды рекомендуется проверить статус адреса через ComplianceGate.'),
                ]"
            />
            <x-guest.ignd-step
                :number="3"
                :title="__('Общий принцип')"
                :paragraphs="[
                    __('Проект не осуществляет инвестиционную деятельность, не принимает средств населения и не гарантирует доход. Майнинг mGND — вознаграждение за вклад в инфраструктуру сети, а не финансовый продукт. Информационная система блокчейна ГАНИМЕД является децентрализованной и мультиюрисдикционной сетью и самостоятельно не осуществляет выпуск ЦФА в смысле ФЗ-282; выпуск и обращение ЦФА осуществляет российский оператор (после регистрации в качестве ОИС).'),
                ]"
            />
        </div>
    </div>
</section>

{{-- Процесс реализации --}}
<section class="section-box wow fadeIn" id="ignd-steps">
    <div class="container">
        <div class="text-center mb-60">
            <h2 class="heading-2 neutral-0 mb-20">{{ __('Процесс реализации') }}</h2>
            <p class="text-lg neutral-600">{{ __('Внедрение ГАНИМЕД в рамках экосистемы НЕКСУС') }}</p>
        </div>
        <div class="ignd-steps-list">
            <x-guest.ignd-step
                :number="1"
                :title="__('ВЫПОЛНЕНО')"
                :paragraphs="[
                    __('запуск MVP блокчейна ГАНИМЕД, тестирование нагрузки, запуск API и сканера, деплой базовой библиотеки контрактов, начальная и циркулирующая эмиссия GND и GANI'),
                ]"
            />
            <x-guest.ignd-step
                :number="2"
                :title="__('Сертификация ФСБ (СКЗИ)')"
                :paragraphs="[
                    __('криптоядро, архитектура, хранение ключей; испытания и выдача сертификата соответствия.'),
                ]"
            />
            <x-guest.ignd-step
                :number="3"
                :title="__('Комплаенс')"
                :paragraphs="[
                    __('115-ФЗ (ПОД/ФТ).'),
                    __('152-ФЗ (персональные данные).'),
                    __('187-ФЗ (КИИ).'),
                    __('289-ФЗ (цифровые платформы).'),
                    __('282-ФЗ (цифровые валюты).'),
                ]"
            />
            <x-guest.ignd-step
                :number="4"
                :title="__('Ближайший этап (0–6 мес):')"
                :paragraphs="[
                    __('завершение Core, Tokens, VM.'),
                    __('нагрузочные тесты 1500 TPS; ГОСТ-интеграция.'),
                    __('запуск тестовой сети (запущена).'),
                ]"
            />
            <x-guest.ignd-step
                :number="5"
                :title="__('Средний этап (6–12 мес):')"
                :paragraphs="[
                    __('zk-EVM, DAG-оптимизация.'),
                    __('UI (Explorer, Wallet, DevPanel).'),
                    __('полная документация API.'),
                    __('запуск майнинг-контура PoW: контракт mGndToken, PowBridge, MiningRegistry, тестовая эпоха наград.'),
                ]"
            />
            <x-guest.ignd-step
                :number="6"
                :title="__('Долгосрочный этап (12–24 мес):')"
                :paragraphs="[
                    __('шардинг, мосты (IBC, LayerZero, Wormhole), 5000+ TPS, 100+ валидаторов.'),
                    __('промышленный майнинг mGND: пулы, токенизация хешрейта, интеграция отчётности майнеров.'),
                ]"
            />
            <x-guest.ignd-step
                :number="7"
                :title="__('Стратегический этап (24–36 мес):')"
                :paragraphs="[
                    __('полная децентрализация DAO.'),
                    __('подготовка и начало экспансии СНГ/БРИКС'),
                ]"
            />
        </div>
    </div>
</section>
@endsection
