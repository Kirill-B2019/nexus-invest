@extends('layouts.nexus.lk')

@section('nkTitle', $dictionary ? 'Редактирование справочника' : 'Новый справочник')

@section('nkContent')
    @php($pageTitle = $dictionary ? __('Редактирование справочника') : __('Новый справочник'))
    <x-nexus-page-header
        :title="$pageTitle"
        :subtitle="__('Укажите группу и основные сведения о справочнике.')"
        :crumbs="[['Личный кабинет', route('lk')], ['Настройки', route('lk.admin.settings.index')], ['Справочники', route('lk.admin.settings.dictionaries.index')], [$pageTitle]]">
    </x-nexus-page-header>

    @if ($errors->any())
        <div class="nk-toast" data-tone="error" role="alert">
            @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif

    <section class="nk-card">
        <form method="POST" action="{{ $dictionary ? route('lk.admin.settings.dictionaries.dictionary.update', $dictionary) : route('lk.admin.settings.dictionaries.dictionary.store') }}" class="nk-grid">
            @csrf
            @if ($dictionary) @method('PATCH') @endif

            <label class="nk-field">
                <span class="nk-label">{{ __('Группа') }}</span>
                <select class="nk-select" id="ref_dictionary_group_id" name="ref_dictionary_group_id" required
                        @error('ref_dictionary_group_id') aria-invalid="true" @enderror>
                    @foreach ($groups as $group)
                        <option value="{{ $group->id }}" @selected(old('ref_dictionary_group_id', $selectedGroup?->id) == $group->id)>
                            {{ $group->name }} ({{ $group->code }})
                        </option>
                    @endforeach
                </select>
                @error('ref_dictionary_group_id')<span class="nk-hint" style="color:var(--rose)">{{ $message }}</span>@enderror
            </label>

            <label class="nk-field">
                <span class="nk-label">{{ __('Код (латиница, цифры, дефис)') }}</span>
                <input type="text" class="nk-input" id="code" name="code" value="{{ old('code', $dictionary?->code) }}"
                       required maxlength="50" pattern="[a-z0-9_-]+" placeholder="countries"
                       @error('code') aria-invalid="true" @enderror>
                @error('code')<span class="nk-hint" style="color:var(--rose)">{{ $message }}</span>@enderror
            </label>

            <label class="nk-field">
                <span class="nk-label">{{ __('Название') }}</span>
                <input type="text" class="nk-input" id="name" name="name" value="{{ old('name', $dictionary?->name) }}"
                       required maxlength="255" placeholder="{{ __('Страны') }}"
                       @error('name') aria-invalid="true" @enderror>
                @error('name')<span class="nk-hint" style="color:var(--rose)">{{ $message }}</span>@enderror
            </label>

            <label class="nk-field">
                <span class="nk-label">{{ __('Описание') }}</span>
                <textarea class="nk-textarea" id="description" name="description" rows="3" maxlength="2000"
                          @error('description') aria-invalid="true" @enderror>{{ old('description', $dictionary?->description) }}</textarea>
                @error('description')<span class="nk-hint" style="color:var(--rose)">{{ $message }}</span>@enderror
            </label>

            <label class="nk-field" style="max-width:220px">
                <span class="nk-label">{{ __('Порядок сортировки') }}</span>
                <input type="number" class="nk-input" id="sort_order" name="sort_order"
                       value="{{ old('sort_order', $dictionary?->sort_order ?? 0) }}" min="0"
                       @error('sort_order') aria-invalid="true" @enderror>
                @error('sort_order')<span class="nk-hint" style="color:var(--rose)">{{ $message }}</span>@enderror
            </label>

            <div class="nk-flex nk-wrap">
                <button type="submit" class="nk-btn primary">{{ __('Сохранить') }}</button>
                <a href="{{ route('lk.admin.settings.dictionaries.index') }}" class="nk-btn outline">{{ __('Отмена') }}</a>
            </div>
        </form>
    </section>
@endsection
