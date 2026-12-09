@extends('layouts.nexus.lk')

@section('nkTitle', $group ? 'Редактирование группы' : 'Новая группа')

@section('nkContent')
    @php($pageTitle = $group ? __('Редактирование группы') : __('Новая группа'))
    <x-nexus-page-header
        :title="$pageTitle"
        :subtitle="__('Группы объединяют связанные справочники платформы.')"
        :crumbs="[['Личный кабинет', route('lk')], ['Настройки', route('lk.admin.settings.index')], ['Справочники', route('lk.admin.settings.dictionaries.index')], [$pageTitle]]">
    </x-nexus-page-header>

    @if ($errors->any())
        <div class="nk-toast" data-tone="error" role="alert">
            @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif

    <section class="nk-card">
        <form method="POST" action="{{ $group ? route('lk.admin.settings.dictionaries.group.update', $group) : route('lk.admin.settings.dictionaries.group.store') }}" class="nk-grid">
            @csrf
            @if ($group) @method('PATCH') @endif

            <label class="nk-field">
                <span class="nk-label">{{ __('Код (латиница, цифры, дефис)') }}</span>
                <input type="text" class="nk-input" id="code" name="code" value="{{ old('code', $group?->code) }}"
                       required maxlength="50" pattern="[a-z0-9_-]+" placeholder="economic"
                       @error('code') aria-invalid="true" @enderror>
                @error('code')<span class="nk-hint" style="color:var(--rose)">{{ $message }}</span>@enderror
            </label>

            <label class="nk-field">
                <span class="nk-label">{{ __('Название') }}</span>
                <input type="text" class="nk-input" id="name" name="name" value="{{ old('name', $group?->name) }}"
                       required maxlength="255" placeholder="{{ __('Экономические') }}"
                       @error('name') aria-invalid="true" @enderror>
                @error('name')<span class="nk-hint" style="color:var(--rose)">{{ $message }}</span>@enderror
            </label>

            <label class="nk-field">
                <span class="nk-label">{{ __('Описание') }}</span>
                <textarea class="nk-textarea" id="description" name="description" rows="3" maxlength="2000"
                          @error('description') aria-invalid="true" @enderror>{{ old('description', $group?->description) }}</textarea>
                @error('description')<span class="nk-hint" style="color:var(--rose)">{{ $message }}</span>@enderror
            </label>

            <label class="nk-field" style="max-width:220px">
                <span class="nk-label">{{ __('Порядок сортировки') }}</span>
                <input type="number" class="nk-input" id="sort_order" name="sort_order"
                       value="{{ old('sort_order', $group?->sort_order ?? 0) }}" min="0"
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
