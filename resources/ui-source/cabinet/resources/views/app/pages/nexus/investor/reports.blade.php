{{--
|НЕКСУС ЛК 2026-12-07 Отчётность инвестора.
| Маршрут: lk.reports → App\Http\Controllers\App\WalletController::reports
| Переменные: $reports (name/meta/size/tone/icon), $summary (k/v)
| Подключение: документы отчётности по портфелю и сделкам.
--}}
@extends('layouts.nexus.lk')

@section('nkTitle', 'Отчётность')

@section('nkContent')
    <x-nexus-demo />

    <x-nexus-page-header
        title="{{ __('Отчётность') }}"
        subtitle="{{ __('Брокерские отчёты, справки и отчёты проектов. Документы хранятся 5 лет.') }}"
        :crumbs="[['Личный кабинет', route('lk')], ['Инвестор'], ['Отчётность']]">
        <x-slot:actions>
            <button class="nk-btn outline"><x-nexus-icon name="download" :size="16" /> {{ __('Выгрузить всё за год') }}</button>
        </x-slot:actions>
    </x-nexus-page-header>

    <div class="nk-grid sidebar-2">
        <div class="nk-card">
            <div class="nk-card-title">{{ __('Документы') }}</div>
            <div class="nk-toolbar" x-data="nkFilter()">
                <input type="search" class="nk-input" x-model.debounce.300ms="q" x-on:input="apply()" placeholder="{{ __('Поиск по документам…') }}" aria-label="{{ __('Поиск по документам') }}">
                <span class="spacer"></span>
                <span class="nk-muted" style="font-size:13px"><span x-text="found"></span> {{ __('из') }} <span x-text="total"></span></span>
            </div>
            <div class="nk-list" x-data="nkTabs(0)">
                @foreach ($reports as $doc)
                    <div data-filter-item data-filter-text="{{ $doc['name'] }}">
                        <x-nexus-doc-row :doc="$doc">
                            <x-slot:actions>
                                <button class="nk-btn ghost sm"><x-nexus-icon name="download" :size="14" /> {{ __('Скачать') }}</button>
                            </x-slot:actions>
                        </x-nexus-doc-row>
                    </div>
                @endforeach
                <div class="nk-card-note" x-show="found === 0" x-cloak>{{ __('Документы не найдены.') }}</div>
            </div>
        </div>

        <div style="display:flex;flex-direction:column;gap:14px">
            <div class="nk-card">
                <div class="nk-card-title">{{ __('Сводка') }}</div>
                <x-nexus-kpi :rows="$summary" />
            </div>
            <div class="nk-card">
                <div class="nk-card-title">{{ __('Электронная подпись') }}</div>
                <p class="nk-muted" style="font-size:13.5px;margin:0 0 10px">
                    {{ __('Документы подписываются УКЭП в интерфейсе платформы. Подписанный экземпляр появляется в этом списке автоматически.') }}
                </p>
                <x-nexus-badge status="in_progress" label="1 документ ждёт подписи" />
            </div>
        </div>
    </div>
@endsection
