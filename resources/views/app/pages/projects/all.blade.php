@extends('layouts.nexus.lk')

@section('nkTitle', 'Каталог проектов')

@section('nkContent')
    <x-nexus-demo text="{{ __('Проекты и показатели демонстрационные. Просмотр карточек не создаёт заявку или инвестицию.') }}" />

    <x-nexus-page-header
        title="{{ __('Каталог проектов') }}"
        subtitle="{{ __('Примеры проектов, фильтры по статусу и демонстрационные условия инвестирования.') }}"
        :crumbs="[['Личный кабинет', route('lk')], ['Инвестор'], ['Каталог проектов']]">
        <x-slot:actions>
            <a href="{{ route('lk.strategy') }}" class="nk-btn outline">{{ __('Моя стратегия') }}</a>
        </x-slot:actions>
    </x-nexus-page-header>

    <div x-data="nkFilter()">
        <div class="nk-toolbar">
            <input type="search" class="nk-input" x-model.debounce.300ms="q" x-on:input="apply()" placeholder="{{ __('Поиск: название, отрасль, регион…') }}" aria-label="{{ __('Поиск по каталогу') }}">
            <select class="nk-select" style="max-width:200px" x-model="status" x-on:change="apply()" aria-label="{{ __('Статус проекта') }}">
                <option value="all">{{ __('Все статусы') }}</option>
                <option value="funding">{{ __('Идёт сбор') }}</option>
                <option value="active">{{ __('Реализация') }}</option>
                <option value="done">{{ __('Завершён') }}</option>
            </select>
            <span class="spacer"></span>
            <span class="nk-muted" style="font-size:13px"><span x-text="found"></span> {{ __('из') }} <span x-text="total"></span> {{ __('проектов') }}</span>
        </div>

        <div class="nk-grid cols-3">
            <div data-filter-item data-filter-text="логистический хаб м-4 цкад логистика московская область 80 млн 16,0" data-filter-status="funding">
                <x-nexus-project-card :project="[
                    'label' => __('Под ваш профиль'),
                    'name' => __('Мультимодальный логистический хаб на пересечении М-4 и ЦКАД'),
                    'industry' => __('Логистика'), 'region' => __('Московская обл.'),
                    'amount' => '80 млн ₽', 'yield' => '16,0%', 'progress' => 78,
                    'status' => 'funding', 'url' => route('lk.projects.demo', 'logistics-hub'),
                    'meta' => __('Срок 18 мес. · от 50 000 ₽ · залог и гарантии'),
                ]" />
            </div>
            <div data-filter-item data-filter-text="солнечная станция заря энергетика esg ростовская 85 млн 15,2" data-filter-status="funding">
                <x-nexus-project-card :project="[
                    'label' => __('ESG-проект'),
                    'name' => __('Солнечная станция «Заря», 2-я очередь'),
                    'industry' => __('Энергетика'), 'region' => __('Ростовская обл.'),
                    'amount' => '85 млн ₽', 'yield' => '15,2%', 'progress' => 72,
                    'status' => 'funding', 'url' => route('lk.projects.demo', 'solar-zarya'),
                    'meta' => __('Срок 24 мес. · от 50 000 ₽ · рейтинг ESG A'),
                ]" />
            </div>
            <div data-filter-item data-filter-text="межпоселковый газопровод инфраструктура воронежская 310 млн 12,0" data-filter-status="active">
                <x-nexus-project-card :project="[
                    'name' => __('Строительство межпоселкового газопровода для 14 населённых пунктов'),
                    'industry' => __('Инфраструктура'), 'region' => __('Воронежская обл.'),
                    'amount' => '310 млн ₽', 'yield' => '12,0%', 'progress' => 54,
                    'status' => 'active', 'url' => route('lk.projects.demo', 'gas-pipeline'),
                    'meta' => __('Срок 60 мес. · квартальные выплаты'),
                ]" />
            </div>
            <div data-filter-item data-filter-text="модернизация мельзавода колос апк белгородская 46 млн 13,0" data-filter-status="done">
                <x-nexus-project-card :project="[
                    'name' => __('Модернизация мельзавода «Колос»'),
                    'industry' => __('АПК'), 'region' => __('Белгородская обл.'),
                    'amount' => '46 млн ₽', 'yield' => '13,0%', 'progress' => 100,
                    'status' => 'done', 'url' => route('lk.projects.demo', 'mill-kolos'),
                    'meta' => __('Срок 24 мес. · закрыт досрочно'),
                ]" />
            </div>
            <div data-filter-item data-filter-text="ферма крс придонье агро волгоградская 95 млн 13,4" data-filter-status="funding">
                <x-nexus-project-card :project="[
                    'name' => __('Молочно-товарная ферма «Придонье»'),
                    'industry' => __('АПК'), 'region' => __('Волгоградская обл.'),
                    'amount' => '95 млн ₽', 'yield' => '13,4%', 'progress' => 18,
                    'status' => 'funding', 'url' => route('lk.projects.demo', 'farm-pridonie'),
                    'meta' => __('Срок 48 мес. · от 100 000 ₽'),
                ]" />
            </div>
            <div data-filter-item data-filter-text="переработка полимеров экотех промышленность тульская 62 млн 16,0" data-filter-status="funding">
                <x-nexus-project-card :project="[
                    'label' => __('Новинка'),
                    'name' => __('Завод переработки вторичных полимеров'),
                    'industry' => __('Промышленность'), 'region' => __('Тульская обл.'),
                    'amount' => '62 млн ₽', 'yield' => '16,0%', 'progress' => 9,
                    'status' => 'funding', 'url' => route('lk.projects.demo', 'recycled-polymers'),
                    'meta' => __('Срок 36 мес. · от 25 000 ₽'),
                ]" />
            </div>
        </div>
        <div class="nk-card-note" x-show="found === 0" x-cloak>{{ __('Проектов не найдено — измените фильтры.') }}</div>
    </div>
@endsection
