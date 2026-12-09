{{--
|НЕКСУС ЛК: демонстрационный реестр ESG-токенов эффекта.
| Выпуск, погашение и запись в распределённый реестр не подключены.
--}}
@extends('layouts.nexus.lk')

@section('nkTitle', 'Токены эффекта ESG')

@section('nkContent')
    <x-nexus-demo text="{{ __('Токены, объёмы и верификация приведены для примера. Выпуск и погашение токенов не выполняются.') }}" />

    <x-nexus-page-header
        title="{{ __('Токены эффекта') }}"
        subtitle="{{ __('Учёт источников финансирования, целевого расходования и подтверждённых результатов инициатив.') }}"
        :crumbs="[['Личный кабинет', route('lk')], ['ESG-участник'], ['Токены эффекта']]">
        <x-slot:actions>
            <button type="button" class="nk-btn primary" disabled title="{{ __('Выпуск токенов не подключён') }}">
                <x-nexus-icon name="plus" :size="16" /> {{ __('Выпуск токена · демо') }}
            </button>
        </x-slot:actions>
    </x-nexus-page-header>

    <div class="nk-card">
        <div class="nk-card-title">{{ __('Реестр токенов') }}</div>
        <p class="nk-mobile-scroll-hint">{{ __('На узком экране таблицу можно прокручивать по горизонтали.') }}</p>
        <div class="nk-table-wrap" role="region" aria-label="{{ __('Реестр ESG-токенов; прокручиваемая таблица') }}" tabindex="0" style="border:none">
            <table class="nk-table">
                <thead>
                    <tr>
                        <th>{{ __('Токен') }}</th>
                        <th>{{ __('Тип') }}</th>
                        <th>{{ __('Инициатива') }}</th>
                        <th>{{ __('Выпущено') }}</th>
                        <th>{{ __('Использовано по назначению') }}</th>
                        <th>{{ __('Верификация') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tokens as $token)
                        <tr>
                            <td class="strong nk-mono">{{ $token['id'] }}</td>
                            <td><x-nexus-badge :tone="$token['tone']" :label="$token['type']" /></td>
                            <td>{{ $token['initiative'] }}</td>
                            <td class="num">{{ $token['issued'] }}</td>
                            <td style="min-width:170px">
                                <div class="nk-progress" aria-label="{{ __('Использовано :percent процентов', ['percent' => $token['used']]) }}">
                                    <i style="width:{{ $token['used'] }}%"></i>
                                </div>
                                <div class="nk-row-meta num">{{ $token['used'] }}%</div>
                            </td>
                            <td><x-nexus-badge :tone="$token['verification_tone']" :label="$token['verification']" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="nk-grid cols-2 nk-mt-3">
        <div class="nk-card">
            <div class="nk-card-title">{{ __('Модель токена') }} <x-nexus-badge tone="muted" label="демо" /></div>
            <x-nexus-kpi :rows="[
                ['k' => __('Правовой режим'), 'v' => __('Учёт помощи в реестре платформы')],
                ['k' => __('Привязка к результату'), 'v' => __('1 токен = помощь 1 получателю')],
                ['k' => __('Погашение'), 'v' => __('После верификации акта помощи')],
                ['k' => __('Публичность'), 'v' => __('Реестр доступен донорам и верификаторам')],
            ]" />
        </div>
        <div class="nk-card">
            <div class="nk-card-title">{{ __('Журнал выпуска и погашения') }}</div>
            <div class="nk-timeline">
                @foreach ($events as $event)
                    <div class="nk-tl-item {{ $event['state'] === 'done' ? 'is-done' : 'is-active' }}">
                        <div class="nk-tl-title">{{ $event['title'] }}</div>
                        <div class="nk-tl-meta">{{ $event['date'] }}@if ($event['detail']) · {{ $event['detail'] }}@endif</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
