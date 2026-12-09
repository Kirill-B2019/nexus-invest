{{--
|НЕКСУС ЛК 2026-12-07 Мастер «Новый проект» — демо-версия целевого UX (5 шагов).
| Маршрут: lk.project.wizard → App\Http\Controllers\App\InitiatorController::wizard
|
| Демо-страница: данные не сохраняются. Рабочая форма — lk.projects.create
| (ProjectsController + SaveProjectDraftAction). После валидации UX перенесите
| разметку шагов в app.pages.projects.create, сохранив имена полей StoreProjectRequest.
| Alpine: nkWizard (шаги), валидация required-полей текущего шага.
--}}
@extends('layouts.nexus.lk')

@section('nkTitle', 'Новый проект')

@section('nkContent')
    <x-nexus-demo text="{{ __('Демо-версия мастера: поля не сохраняются. Рабочая форма — «Новый проект» в меню.') }}" />

    <x-nexus-page-header
        title="{{ __('Новый проект') }}"
        subtitle="{{ __('Пять шагов: суть проекта, финансы, компания, документы и отправка на модерацию. Черновик можно сохранять на любом шаге.') }}"
        :crumbs="[['Личный кабинет', route('lk')], ['Инициатор'], ['Новый проект']]">
        <x-slot:actions>
            <a href="{{ route('lk.projects.create') }}" class="nk-btn ghost">{{ __('Рабочая форма') }}</a>
        </x-slot:actions>
    </x-nexus-page-header>

    <div x-data="nkWizard(5)">
        <div class="nk-steps">
            @foreach ([1 => __('Суть проекта'), 2 => __('Финансы'), 3 => __('Компания'), 4 => __('Документы'), 5 => __('Модерация')] as $n => $label)
                <span class="nk-step" :class="stepClass({{ $n }})">
                    <span class="n">{{ $n }}</span> {{ $label }}
                </span>
            @endforeach
        </div>

        <form x-on:submit.prevent="next()" novalidate>
            {{-- Шаг 1: Суть проекта --}}
            <div class="nk-card" data-step="1" x-show="isActive(1)">
                <div class="nk-card-title">{{ __('Шаг 1. Суть проекта') }}</div>
                <div class="nk-grid cols-2">
                    <div class="nk-field">
                        <span class="nk-label">{{ __('Название проекта') }} *</span>
                        <input type="text" class="nk-input" name="name" placeholder="{{ __('Например: логистический хаб М-4/ЦКАД') }}" required data-error-msg="{{ __('Укажите название проекта') }}">
                    </div>
                    <div class="nk-field">
                        <span class="nk-label">{{ __('Отрасль') }} *</span>
                        <select class="nk-select" name="industry" required data-error-msg="{{ __('Выберите отрасль') }}">
                            <option value="">{{ __('Выберите…') }}</option>
                            <option>{{ __('Инфраструктура') }}</option>
                            <option>{{ __('Энергетика') }}</option>
                            <option>{{ __('Логистика') }}</option>
                            <option>{{ __('АПК') }}</option>
                            <option>{{ __('Промышленность') }}</option>
                        </select>
                    </div>
                    <div class="nk-field">
                        <span class="nk-label">{{ __('Регион') }} *</span>
                        <input type="text" class="nk-input" name="region" placeholder="{{ __('Московская область') }}" required data-error-msg="{{ __('Укажите регион') }}">
                    </div>
                    <div class="nk-field">
                        <span class="nk-label">{{ __('Стадия') }} *</span>
                        <select class="nk-select" name="stage" required data-error-msg="{{ __('Выберите стадию') }}">
                            <option value="">{{ __('Выберите…') }}</option>
                            <option>{{ __('Идея') }}</option>
                            <option>{{ __('Стадия строительства') }}</option>
                            <option>{{ __('Работающий бизнес') }}</option>
                        </select>
                    </div>
                    <div class="nk-field" style="grid-column: 1 / -1">
                        <span class="nk-label">{{ __('Пич (одно предложение)') }} *</span>
                        <input type="text" class="nk-input" name="pitch" maxlength="120" placeholder="{{ __('Короткая суть проекта до 120 символов') }}" required data-error-msg="{{ __('Заполните пич проекта') }}">
                    </div>
                    <div class="nk-field" style="grid-column: 1 / -1">
                        <span class="nk-label">{{ __('Описание') }} *</span>
                        <textarea class="nk-textarea" name="description" placeholder="{{ __('Что реализуется, зачем, для кого. 300–2000 символов.') }}" required data-error-msg="{{ __('Опишите проект') }}"></textarea>
                        <span class="nk-hint">{{ __('Это описание увидят инвесторы в карточке проекта.') }}</span>
                    </div>
                </div>
            </div>

            {{-- Шаг 2: Финансы --}}
            <div class="nk-card" data-step="2" x-show="isActive(2)" x-cloak>
                <div class="nk-card-title">{{ __('Шаг 2. Финансовые параметры') }}</div>
                <div class="nk-grid cols-2">
                    <div class="nk-field">
                        <span class="nk-label">{{ __('Целевая сумма инвестиций, ₽') }} *</span>
                        <input type="number" class="nk-input" name="target_amount" min="1000000" step="100000" placeholder="50 000 000" required data-error-msg="{{ __('Укажите целевую сумму (от 1 млн ₽)') }}">
                    </div>
                    <div class="nk-field">
                        <span class="nk-label">{{ __('Минимальный чек, ₽') }} *</span>
                        <input type="number" class="nk-input" name="min_investment" min="10000" step="10000" placeholder="100 000" required data-error-msg="{{ __('Укажите минимальный чек') }}">
                    </div>
                    <div class="nk-field">
                        <span class="nk-label">{{ __('Срок, мес.') }} *</span>
                        <input type="number" class="nk-input" name="duration_months" min="6" max="120" placeholder="36" required data-error-msg="{{ __('Укажите срок проекта') }}">
                    </div>
                    <div class="nk-field">
                        <span class="nk-label">{{ __('Форма инвестиций') }} *</span>
                        <select class="nk-select" name="investment_form" required data-error-msg="{{ __('Выберите форму инвестиций') }}">
                            <option value="">{{ __('Выберите…') }}</option>
                            <option>{{ __('Долевое участие с выплатами') }}</option>
                            <option>{{ __('Заём с процентами') }}</option>
                            <option>{{ __('Токены эффекта') }}</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Шаг 3: Компания --}}
            <div class="nk-card" data-step="3" x-show="isActive(3)" x-cloak>
                <div class="nk-card-title">{{ __('Шаг 3. Компания и контакты') }}</div>
                <div class="nk-grid cols-2">
                    <div class="nk-field">
                        <span class="nk-label">{{ __('Название юр. лица') }} *</span>
                        <input type="text" class="nk-input" name="company_name" placeholder="ООО «…»" required data-error-msg="{{ __('Укажите название компании') }}">
                    </div>
                    <div class="nk-field">
                        <span class="nk-label">{{ __('ИНН') }} *</span>
                        <input type="text" class="nk-input" name="inn" pattern="\d{10,12}" placeholder="7712345678" required data-error-msg="{{ __('ИНН: 10 или 12 цифр') }}">
                    </div>
                    <div class="nk-field">
                        <span class="nk-label">{{ __('Контактное лицо') }} *</span>
                        <input type="text" class="nk-input" name="contact_person" placeholder="{{ __('ФИО') }}" required data-error-msg="{{ __('Укажите контактное лицо') }}">
                    </div>
                    <div class="nk-field">
                        <span class="nk-label">{{ __('Телефон') }} *</span>
                        <input type="tel" class="nk-input" name="phone" placeholder="+7 (___) ___-__-__" required data-error-msg="{{ __('Укажите телефон') }}">
                    </div>
                    <div class="nk-field">
                        <span class="nk-label">{{ __('E-mail') }} *</span>
                        <input type="email" class="nk-input" name="email" placeholder="info@company.ru" required data-error-msg="{{ __('Укажите корректный e-mail') }}">
                    </div>
                    <div class="nk-field">
                        <span class="nk-label">{{ __('Сайт') }}</span>
                        <input type="url" class="nk-input" name="website" placeholder="https://…">
                    </div>
                </div>
            </div>

            {{-- Шаг 4: Документы --}}
            <div class="nk-card" data-step="4" x-show="isActive(4)" x-cloak>
                <div class="nk-card-title">{{ __('Шаг 4. Документы и изображения') }}</div>
                <div class="nk-grid cols-2">
                    <div class="nk-field">
                        <span class="nk-label">{{ __('Документы (PDF, до 20 МБ)') }} *</span>
                        <label class="nk-btn outline" style="height:auto;padding:22px;flex-direction:column;gap:6px;cursor:pointer">
                            <x-nexus-icon name="upload" :size="22" />
                            {{ __('Перетащите файлы или выберите') }}
                            <input type="file" class="nk-sr-only" name="documents[]" multiple accept=".pdf,.doc,.docx,.xlsx,.xlsx">
                        </label>
                        <span class="nk-hint">{{ __('Финансовая модель, ТЭО, выписка ЕГРЮЛ, договоры.') }}</span>
                    </div>
                    <div class="nk-field">
                        <span class="nk-label">{{ __('Изображения') }} *</span>
                        <label class="nk-btn outline" style="height:auto;padding:22px;flex-direction:column;gap:6px;cursor:pointer">
                            <x-nexus-icon name="upload" :size="22" />
                            {{ __('Обложка 1:1 и карточка 16:9') }}
                            <input type="file" class="nk-sr-only" name="images[]" multiple accept="image/*">
                        </label>
                        <span class="nk-hint">{{ __('Для отправки на модерацию нужны минимум: 1 обложка (1:1) и 1 карточка (16:9).') }}</span>
                    </div>
                </div>
            </div>

            {{-- Шаг 5: Модерация --}}
            <div class="nk-card" data-step="5" x-show="isActive(5)" x-cloak>
                <div class="nk-card-title">{{ __('Шаг 5. Проверка и отправка') }}</div>
                <div class="nk-grid cols-2">
                    <div>
                        <x-nexus-kpi :rows="[
                            ['k' => __('Название'), 'v' => __('Логистический хаб М-4/ЦКАД')],
                            ['k' => __('Целевая сумма'), 'v' => '120 000 000 ₽'],
                            ['k' => __('Срок'), 'v' => '36 мес.'],
                            ['k' => __('Документов'), 'v' => '4'],
                            ['k' => __('Изображений'), 'v' => '3 (1 обложка, 2 карточки)'],
                        ]" />
                    </div>
                    <div>
                        <label class="nk-field" style="flex-direction:row;align-items:flex-start;gap:10px">
                            <input type="checkbox" class="nk-checkbox" required data-error-msg="{{ __('Подтвердите достоверность данных') }}">
                            <span class="nk-muted" style="font-size:13.5px">
                                {{ __('Подтверждаю достоверность данных и согласие на проверку модератором и экспертом платформы.') }}
                            </span>
                        </label>
                        <div class="nk-demo nk-mt-2" style="margin-bottom:0">
                            <x-nexus-icon name="info" :size="16" />
                            <span>{{ __('Модерация — до 3 рабочих дней, экспертиза — до 7. Статусы приходят уведомлениями в ЛК.') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Ошибка валидации --}}
            <div class="nk-demo" x-show="error" x-cloak style="border-color:rgba(242,99,95,.4);background:rgba(242,99,95,.06);color:var(--rose)">
                <x-nexus-icon name="alert" :size="16" />
                <span x-text="error"></span>
            </div>

            {{-- Навигация --}}
            <div class="nk-flex nk-wizard-actions nk-mt-3">
                <button type="button" class="nk-btn outline" x-show="step > 1" x-on:click="back()">{{ __('Назад') }}</button>
                <button type="button" class="nk-btn ghost" x-on:click="saveDraft()">
                    <span x-show="!draftSaved">{{ __('Сохранить черновик') }}</span>
                    <span x-show="draftSaved" x-cloak style="color:var(--lime)">{{ __('Черновик сохранён ✓') }}</span>
                </button>
                <span class="spacer nk-grow"></span>
                <span class="nk-muted" style="font-size:13px">{{ __('Шаг') }} <span x-text="step"></span> {{ __('из') }} <span x-text="total"></span></span>
                <button type="submit" class="nk-btn primary" x-show="step < total">{{ __('Далее') }}</button>
                <button type="button" class="nk-btn primary" x-show="step === total" x-cloak>{{ __('Отправить на модерацию') }}</button>
            </div>
        </form>
    </div>
@endsection
