{{--
|НЕКСУС ЛК 2026-12-07 Рабочее место экспертизы: материалы заявки + чек-лист.
| Маршрут: lk.expert.review → App\Http\Controllers\App\ExpertController::review
| Переменные: $application (id/name/initiator/region/industry/amount/duration/yield/
|             submitted/deadline), $checklist (criterion/score/note), $documents
| Вердикт сохраняется POST-ом (маршрут API lk-api.php) — кнопки подготовлены.
--}}
@extends('layouts.nexus.lk')

@section('nkTitle', 'Экспертиза заявки №' . ($application['id'] ?? ''))

@section('nkContent')
    <x-nexus-demo />

    <x-nexus-page-header
        title="{{ __('Экспертиза заявки №') }}{{ $application['id'] }}"
        subtitle="{{ $application['name'] }}"
        :crumbs="[['Личный кабинет', route('lk')], ['Эксперт'], ['Задания на оценку', route('lk.expert.queue')], ['Заявка №' . $application['id']]]">
        <x-slot:actions>
            <a href="{{ route('lk.expert.queue') }}" class="nk-btn ghost">{{ __('К очереди') }}</a>
            <button type="button" class="nk-btn danger" disabled title="{{ __('Вердикт не сохраняется в демо-режиме') }}">{{ __('Отклонить · демо') }}</button>
            <button type="button" class="nk-btn primary" disabled title="{{ __('Вердикт не сохраняется в демо-режиме') }}">{{ __('Одобрить · демо') }}</button>
        </x-slot:actions>
    </x-nexus-page-header>

    <div class="nk-grid cols-4 nk-mb-3">
        <x-nexus-stat label="Запрошенная сумма" :value="$application['amount']" />
        <x-nexus-stat label="Срок" :value="$application['duration']" />
        <x-nexus-stat label="Заявленная доходность" :value="$application['yield']" />
        <x-nexus-stat label="Дедлайн оценки" :value="$application['deadline']" />
    </div>

    <div class="nk-grid sidebar-2">
        <div style="display:flex;flex-direction:column;gap:14px">
            <div class="nk-card">
                <div class="nk-card-title">{{ __('Чек-лист оценки') }}</div>
                <p class="nk-mobile-scroll-hint">{{ __('На узком экране таблицу можно прокручивать по горизонтали.') }}</p>
                <div class="nk-table-wrap" role="region" aria-label="{{ __('Чек-лист оценки; прокручиваемая таблица') }}" tabindex="0" style="border:none">
                    <table class="nk-table">
                        <thead>
                            <tr>
                                <th>{{ __('Критерий') }}</th>
                                <th>{{ __('Балл') }}</th>
                                <th>{{ __('Комментарий') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($checklist as $item)
                                <tr>
                                    <td class="strong">{{ $item['criterion'] }}</td>
                                    <td>
                                        <span class="nk-badge" data-tone="{{ $item['score'] >= 4 ? 'lime' : ($item['score'] >= 3 ? 'amber' : 'rose') }}">
                                            {{ $item['score'] }} / 5
                                        </span>
                                    </td>
                                    <td class="nk-muted">{{ $item['note'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="nk-field nk-mt-3">
                    <span class="nk-label">{{ __('Заключение эксперта') }}</span>
                    <textarea class="nk-textarea" placeholder="{{ __('Итоговая оценка, ключевые риски и условия сделки…') }}"></textarea>
                    <span class="nk-hint">{{ __('Заключение видят модерация и инициатор (в обезличенном виде).') }}</span>
                </div>
            </div>
        </div>

        <div style="display:flex;flex-direction:column;gap:14px">
            <div class="nk-card">
                <div class="nk-card-title">{{ __('Карточка заявки') }}</div>
                <x-nexus-kpi :rows="[
                    ['k' => __('Инициатор'), 'v' => $application['initiator']],
                    ['k' => __('Регион'), 'v' => $application['region']],
                    ['k' => __('Отрасль'), 'v' => $application['industry']],
                    ['k' => __('Подана'), 'v' => $application['submitted']],
                    ['k' => __('Дедлайн'), 'v' => $application['deadline']],
                ]" />
            </div>
            <div class="nk-card">
                <div class="nk-card-title">{{ __('Документы') }} <span class="nk-chip">{{ count($documents) }}</span></div>
                <div class="nk-list">
                    @foreach ($documents as $doc)
                        <x-nexus-doc-row :doc="$doc">
                            <x-slot:actions>
                                <button type="button" class="nk-btn ghost sm" disabled aria-label="{{ __('Демо-документ недоступен для скачивания') }}"><x-nexus-icon name="download" :size="14" /></button>
                            </x-slot:actions>
                        </x-nexus-doc-row>
                    @endforeach
                </div>
            </div>
            <div class="nk-card">
                <div class="nk-card-title">{{ __('Связь с инициатором') }}</div>
                @if (app(\App\Services\LkRoleSwitchService::class)->hasEffectiveMessengerAccess(auth()->user()))
                    <a href="{{ route('lk.messenger') }}" class="nk-btn outline sm nk-mt-1" style="display:inline-flex"><x-nexus-icon name="chat" :size="14" /> {{ __('Написать в Nmess') }}</a>
                @else
                    <button type="button" class="nk-btn outline sm nk-mt-1" disabled title="{{ __('Мессенджер пока недоступен') }}"><x-nexus-icon name="chat" :size="14" /> {{ __('Nmess пока недоступен') }}</button>
                @endif
                <p class="nk-card-note">{{ __('Запросы документов оформляйте в чате заявки — таймер SLA приостанавливается.') }}</p>
            </div>
        </div>
    </div>
@endsection
