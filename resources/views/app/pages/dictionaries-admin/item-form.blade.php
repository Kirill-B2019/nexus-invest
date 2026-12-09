@extends('layouts.nexus.lk')

@section('nkTitle', $item ? 'Редактирование элемента' : 'Новый элемент')

@section('nkContent')
    @php($pageTitle = $item ? __('Редактирование элемента') : __('Новый элемент'))
    <x-nexus-page-header
        :title="$pageTitle"
        :subtitle="__('Добавьте справочное значение и укажите его свойства.')"
        :crumbs="[['Личный кабинет', route('lk')], ['Настройки', route('lk.admin.settings.index')], ['Справочники', route('lk.admin.settings.dictionaries.index')], [$dictionary->name, route('lk.admin.settings.dictionaries.show', $dictionary)], [$pageTitle]]">
    </x-nexus-page-header>

    @if ($errors->any())
        <div class="nk-toast" data-tone="error" role="alert">
            @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif

    <section class="nk-card">
        <form method="POST" action="{{ $item ? route('lk.admin.settings.dictionaries.item.update', [$dictionary, $item]) : route('lk.admin.settings.dictionaries.item.store', $dictionary) }}" class="nk-grid">
            @csrf
            @if ($item) @method('PATCH') @endif

            <label class="nk-field">
                <span class="nk-label">{{ __('Код') }}</span>
                <input type="text" class="nk-input" id="code" name="code" value="{{ old('code', $item?->code) }}"
                       required maxlength="100" placeholder="ru" @error('code') aria-invalid="true" @enderror>
                @error('code')<span class="nk-hint" style="color:var(--rose)">{{ $message }}</span>@enderror
            </label>

            <label class="nk-field">
                <span class="nk-label">{{ __('Название') }}</span>
                <input type="text" class="nk-input" id="name" name="name" value="{{ old('name', $item?->name) }}"
                       required maxlength="255" @error('name') aria-invalid="true" @enderror>
                @error('name')<span class="nk-hint" style="color:var(--rose)">{{ $message }}</span>@enderror
            </label>

            <label class="nk-field">
                <span class="nk-label">{{ __('Описание') }}</span>
                <textarea class="nk-textarea" id="description" name="description" rows="3" maxlength="2000"
                          @error('description') aria-invalid="true" @enderror>{{ old('description', $item?->description) }}</textarea>
                @error('description')<span class="nk-hint" style="color:var(--rose)">{{ $message }}</span>@enderror
            </label>

            @if ($dictionary->code === 'regions')
                <label class="nk-field">
                    <span class="nk-label">{{ __('Тип') }}</span>
                    <select class="nk-select" id="item_type" name="item_type" @error('item_type') aria-invalid="true" @enderror>
                        <option value="">{{ __('— не указан —') }}</option>
                        <option value="country" @selected(old('item_type', $item?->item_type) === 'country')>{{ __('Страна') }}</option>
                        <option value="region" @selected(old('item_type', $item?->item_type) === 'region')>{{ __('Регион') }}</option>
                        <option value="city" @selected(old('item_type', $item?->item_type) === 'city')>{{ __('Город') }}</option>
                    </select>
                    @error('item_type')<span class="nk-hint" style="color:var(--rose)">{{ $message }}</span>@enderror
                </label>

                <label class="nk-field">
                    <span class="nk-label">{{ __('Страна (код ISO)') }}</span>
                    <input type="text" class="nk-input" id="country_code" name="country_code"
                           value="{{ old('country_code', $item?->country_code) }}" maxlength="10" placeholder="RU"
                           @error('country_code') aria-invalid="true" @enderror>
                    @error('country_code')<span class="nk-hint" style="color:var(--rose)">{{ $message }}</span>@enderror
                </label>

                <label class="nk-field">
                    <span class="nk-label">{{ __('Код на карте') }}</span>
                    <input type="text" class="nk-input" id="map_code" name="map_code"
                           value="{{ old('map_code', $item?->map_code) }}" maxlength="20" placeholder="RU-MOW"
                           @error('map_code') aria-invalid="true" @enderror>
                    <span class="nk-hint">{{ __('Для синхронизации с картой регионов (напр. RU-MOW, RU-SPE).') }}</span>
                    @error('map_code')<span class="nk-hint" style="color:var(--rose)">{{ $message }}</span>@enderror
                </label>
            @endif

            @if ($dictionary->code === 'regulatory_documents')
                <label class="nk-field">
                    <span class="nk-label">{{ __('Ссылка на документ') }}</span>
                    <input type="url" class="nk-input" id="document_url" name="document_url"
                           value="{{ old('document_url', $item?->document_url) }}" maxlength="500" placeholder="https://"
                           @error('document_url') aria-invalid="true" @enderror>
                    <span class="nk-hint">{{ __('URL страницы или файла с текстом документа.') }}</span>
                    @error('document_url')<span class="nk-hint" style="color:var(--rose)">{{ $message }}</span>@enderror
                </label>

                <label class="nk-field">
                    <span class="nk-label">{{ __('Страна документа') }}</span>
                    <span class="nk-flex">
                        <input type="checkbox" class="nk-checkbox" id="is_ru" name="is_ru" value="1"
                               @checked(old('is_ru', $item?->is_ru ?? false))>
                        <span>{{ __('Российский документ (RU)') }}</span>
                    </span>
                    @error('is_ru')<span class="nk-hint" style="color:var(--rose)">{{ $message }}</span>@enderror
                </label>
            @endif

            <label class="nk-field" style="max-width:220px">
                <span class="nk-label">{{ __('Порядок сортировки') }}</span>
                <input type="number" class="nk-input" id="sort_order" name="sort_order"
                       value="{{ old('sort_order', $item?->sort_order ?? 0) }}" min="0"
                       @error('sort_order') aria-invalid="true" @enderror>
                @error('sort_order')<span class="nk-hint" style="color:var(--rose)">{{ $message }}</span>@enderror
            </label>

            <label class="nk-field">
                <span class="nk-label">{{ __('Состояние') }}</span>
                <span class="nk-flex">
                    <input type="checkbox" class="nk-checkbox" id="is_active" name="is_active" value="1"
                           @checked(old('is_active', $item?->is_active ?? true))>
                    <span>{{ __('Активен') }}</span>
                </span>
                @error('is_active')<span class="nk-hint" style="color:var(--rose)">{{ $message }}</span>@enderror
            </label>

            <div class="nk-flex nk-wrap">
                <button type="submit" class="nk-btn primary">{{ __('Сохранить') }}</button>
                <a href="{{ route('lk.admin.settings.dictionaries.show', $dictionary) }}" class="nk-btn outline">{{ __('Отмена') }}</a>
            </div>
        </form>
    </section>
@endsection
