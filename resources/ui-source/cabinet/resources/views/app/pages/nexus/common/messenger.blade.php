{{--
|НЕКСУС ЛК 2026-12-07 Оболочка мессенджера Nmess (тёмная тема НЕКСУС).
| Маршрут: lk.messenger → App\Http\Controllers\App\NmessPageController (существующий).
|
| ВНИМАНИЕ: текущий NmessPageController возвращает прежний view (Dore).
| Для перехода на тёмную оболочку замените view в контроллере на этот шаблон
| или подключите живые чаты в разметку двухколоночной сетки ниже.
| Разметка: список чатов слева, лента сообщений справа (Alpine nkTabs не нужен).
--}}
@extends('layouts.nexus.lk')

@section('nkTitle', 'Мессенджер Nmess')

@section('nkContent')
    <x-nexus-demo text="{{ __('Оболочка Nmess в тёмной теме. Живые чаты подключаются контроллером NmessPageController.') }}" />

    <x-nexus-page-header
        title="{{ __('Мессенджер Nmess') }}"
        subtitle="{{ __('Переписка с участниками платформы: сделки, экспертиза, поддержка. Шифрование на стороне сервера.') }}"
        :crumbs="[['Личный кабинет', route('lk')], ['Мессенджер Nmess']]" />

    <div class="nk-grid nk-chat-grid">
        {{-- Список чатов --}}
        <div class="nk-card" style="padding:0;overflow:hidden">
            <div class="nk-toolbar" style="padding:14px 14px 0;margin:0">
                <input type="search" class="nk-input" placeholder="{{ __('Поиск по чатам…') }}" aria-label="{{ __('Поиск по чатам') }}">
            </div>
            <div class="nk-list" style="padding:10px 14px 14px">
                <div class="nk-row is-active" style="background:rgba(197,255,65,.06);border-radius:12px">
                    <span class="nk-avatar">К</span>
                    <div class="nk-row-main">
                        <div class="nk-row-title">{{ __('Комплаенс-служба') }}</div>
                        <div class="nk-row-meta">{{ __('Документы KYC приняты') }}</div>
                    </div>
                    <span class="nk-nav-badge" style="position:static">1</span>
                </div>
                <div class="nk-row">
                    <span class="nk-avatar" style="background:linear-gradient(135deg,var(--teal),var(--sky))">Л</span>
                    <div class="nk-row-main">
                        <div class="nk-row-title">{{ __('ООО «Логистика Юг»') }}</div>
                        <div class="nk-row-meta">{{ __('Хаб М-4: ответим до конца дня') }}</div>
                    </div>
                </div>
                <div class="nk-row">
                    <span class="nk-avatar" style="background:linear-gradient(135deg,var(--purple),var(--rose))">П</span>
                    <div class="nk-row-main">
                        <div class="nk-row-title">{{ __('Пётр Ковалёв') }}</div>
                        <div class="nk-row-meta">{{ __('Эксперт') }} · {{ __('Запрошена финмодель v4') }}</div>
                    </div>
                </div>
                <div class="nk-row">
                    <span class="nk-avatar" style="background:linear-gradient(135deg,var(--amber),var(--lime))">Э</span>
                    <div class="nk-row-main">
                        <div class="nk-row-title">{{ __('АО «Энергия Региона»') }}</div>
                        <div class="nk-row-meta">{{ __('График отгрузок на январь') }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Лента сообщений --}}
        <div class="nk-card" style="display:flex;flex-direction:column;padding:0">
            <div class="nk-drop-head" style="padding:14px 18px">
                {{ __('Комплаенс-служба') }}
                <span class="nk-chip">{{ __('онлайн') }}</span>
            </div>
            <div style="flex:1;padding:18px;display:flex;flex-direction:column;gap:12px;overflow-y:auto">
                <div style="max-width:70%;align-self:flex-start;background:rgba(255,255,255,.05);border:1px solid var(--line);border-radius:14px 14px 14px 4px;padding:10px 14px;font-size:13.5px">
                    {{ __('Добрый день! Ваши документы KYC приняты, уровень будет повышен в течение часа.') }}
                    <div class="nk-row-meta">12:04</div>
                </div>
                <div style="max-width:70%;align-self:flex-end;background:rgba(197,255,65,.12);border:1px solid rgba(197,255,65,.25);border-radius:14px 14px 4px 14px;padding:10px 14px;font-size:13.5px">
                    {{ __('Спасибо! Подскажите, когда откроется лимит для крупных сделок?') }}
                    <div class="nk-row-meta">12:06</div>
                </div>
                <div style="max-width:70%;align-self:flex-start;background:rgba(255,255,255,.05);border:1px solid var(--line);border-radius:14px 14px 14px 4px;padding:10px 14px;font-size:13.5px">
                    {{ __('После подтверждения «Расширенного» уровня — автоматически. Сейчас это ваш единственный шаг.') }}
                    <div class="nk-row-meta">12:08</div>
                </div>
            </div>
            <form class="nk-flex" style="padding:14px 18px;border-top:1px solid var(--line)" x-data="{ msg: '' }">
                <input type="text" class="nk-input" x-model="msg" placeholder="{{ __('Сообщение…') }}" aria-label="{{ __('Текст сообщения') }}">
                <button type="button" class="nk-btn primary" :disabled="!msg.trim()"><x-nexus-icon name="send" :size="16" /></button>
            </form>
        </div>
    </div>
@endsection
