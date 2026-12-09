{{--
|НЕКСУС ЛК 2026-12-07 Форма ESG-оценки инициативы.
| Маршрут: lk.esg.assessment → App\Http\Controllers\App\EsgController::assessment
| Переменные: $initiative (id/name/org/category/amount),
|             $criteria (group/items[name/score/max])
| Сохранение — POST в lk-api.php (маршрут подключить после валидации UX).
--}}
@extends('layouts.nexus.lk')

@section('nkTitle', 'Оценка ESG')

@section('nkContent')
    <x-nexus-demo />

    <x-nexus-page-header
        title="{{ __('ESG-оценка инициативы') }}"
        subtitle="{{ $initiative['name'] }} · {{ $initiative['org'] }}"
        :crumbs="[['Личный кабинет', route('lk')], ['ESG-участник'], ['Реестр инициатив', route('lk.esg.registry')], ['Оценка']]" />

    <div class="nk-grid cols-3 nk-mb-3">
        <x-nexus-stat label="Категория" :value="$initiative['category']" />
        <x-nexus-stat label="Объём инвестиций" :value="$initiative['amount']" />
        <x-nexus-stat label="Предварительный рейтинг" value="B+" note="пересчитывается после всех критериев" />
    </div>

    <div class="nk-grid sidebar-2">
        <form class="nk-card" x-on:submit.prevent>
            <div class="nk-card-title">{{ __('Критерии оценки') }}</div>
            @foreach ($criteria as $group)
                <h3 style="font-size:14px;margin:18px 0 10px">{{ $group['group'] }}</h3>
                @foreach ($group['items'] as $item)
                    <div class="nk-field nk-mb-2" style="margin-bottom:14px">
                        <span class="nk-label">{{ $item['name'] }}</span>
                        <div class="nk-flex" style="gap:6px">
                            @for ($i = 1; $i <= $item['max']; $i++)
                                <label class="nk-btn {{ $i <= $item['score'] ? 'primary' : 'ghost' }} sm" style="min-width:44px;cursor:pointer">
                                    <input type="radio" class="nk-sr-only" name="score_{{ $loop->parent->iteration }}_{{ $i }}" value="{{ $i }}"> {{ $i }}
                                </label>
                            @endfor
                        </div>
                    </div>
                @endforeach
            @endforeach
            <div class="nk-field nk-mt-3">
                <span class="nk-label">{{ __('Комментарий к оценке') }}</span>
                <textarea class="nk-textarea" placeholder="{{ __('Обоснование баллов, ключевые наблюдения…') }}"></textarea>
            </div>
            <div class="nk-flex nk-assessment-actions nk-mt-3">
                <button type="button" class="nk-btn ghost" disabled>{{ __('Сохранение недоступно в демо') }}</button>
                <span class="nk-grow"></span>
                <button type="button" class="nk-btn primary" disabled>{{ __('Оценка не сохраняется в демо') }}</button>
            </div>
        </form>

        <div style="display:flex;flex-direction:column;gap:14px">
            <div class="nk-card">
                <div class="nk-card-title">{{ __('Шкала рейтингов') }}</div>
                <x-nexus-kpi :rows="[
                    ['k' => 'A — лидер', 'v' => '90–100'],
                    ['k' => 'B+ — сильный', 'v' => '75–89'],
                    ['k' => 'B — базовый', 'v' => '60–74'],
                    ['k' => 'C — требует работы', 'v' => '40–59'],
                    ['k' => 'D — низкий', 'v' => '< 40'],
                ]" />
            </div>
            <div class="nk-card">
                <div class="nk-card-title">{{ __('Сертификат') }}</div>
                <p class="nk-muted" style="font-size:13.5px;margin:0 0 12px">
                    {{ __('После завершения оценки карточка проекта получает метку ESG-рейтинга и попадает в «зелёный» фильтр каталога.') }}
                </p>
                <x-nexus-badge tone="teal" label="Влияет на каталог" />
            </div>
        </div>
    </div>
@endsection
