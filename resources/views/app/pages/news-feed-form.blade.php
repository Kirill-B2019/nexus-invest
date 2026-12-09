@extends('layouts.nexus.lk')

@section('nkTitle', $isEdit ? __('Редактирование статьи') : __('Новая статья'))

@section('nkContent')
    @php($pageTitle = $isEdit ? __('Редактирование статьи') : __('Новая статья'))
    <x-nexus-page-header
        :title="$pageTitle"
        :subtitle="__('Редактируйте материал и его состояние публикации.')"
        :crumbs="[['Личный кабинет', route('lk')], ['Настройки', route('lk.admin.settings.index')], ['Новости', route('lk.admin.news-feed.index')], [$pageTitle]]">
    </x-nexus-page-header>

    @if ($errors->any())
        <div class="nk-toast nk-mb-2" data-tone="error" role="alert">
            @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif

    <section class="nk-card">
        <form method="POST"
              action="{{ $isEdit ? route('lk.admin.news-feed.item.update', $item) : route('lk.admin.news-feed.store') }}"
              enctype="multipart/form-data"
              class="nk-grid">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <label class="nk-field">
                <span class="nk-label">{{ __('Заголовок') }}</span>
                <input type="text" name="title" id="title" class="nk-input" value="{{ old('title', $item->title) }}" required maxlength="500"
                       @error('title') aria-invalid="true" @enderror>
                @error('title')<span class="nk-hint" style="color:var(--rose)">{{ $message }}</span>@enderror
            </label>

            <label class="nk-field">
                <span class="nk-label">{{ __('Slug (URL)') }}</span>
                <input type="text" name="slug" id="slug" class="nk-input" value="{{ old('slug', $item->slug) }}" maxlength="200"
                       placeholder="{{ __('Латиница, авто из заголовка если пусто') }}"
                       @error('slug') aria-invalid="true" @enderror>
                @error('slug')<span class="nk-hint" style="color:var(--rose)">{{ $message }}</span>@enderror
                @if ($isEdit && $item->slug && $item->status === 'published')
                    <a href="{{ route('news.show', $item->slug) }}" target="_blank" rel="noopener noreferrer" class="nk-link">
                        {{ __('Открыть опубликованную статью') }}
                    </a>
                @endif
            </label>

            <label class="nk-field">
                <span class="nk-label">{{ __('Анонс') }}</span>
                <textarea name="description" id="description" rows="3" maxlength="2000" class="nk-textarea"
                          @error('description') aria-invalid="true" @enderror>{{ old('description', $item->description) }}</textarea>
                @error('description')<span class="nk-hint" style="color:var(--rose)">{{ $message }}</span>@enderror
            </label>

            <label class="nk-field">
                <span class="nk-label">{{ __('Текст статьи (HTML)') }}</span>
                <textarea name="body" id="body" rows="14" class="nk-textarea"
                          @error('body') aria-invalid="true" @enderror>{{ old('body', $item->body) }}</textarea>
                <span class="nk-hint">{{ __('Допустимы: p, br, strong, em, ul/ol/li, a, h2, h3, blockquote, img.') }}</span>
                @error('body')<span class="nk-hint" style="color:var(--rose)">{{ $message }}</span>@enderror
            </label>

            <div class="nk-grid cols-2">
                <label class="nk-field">
                    <span class="nk-label">{{ __('Статус') }}</span>
                    <select name="status" id="status" class="nk-select" required @error('status') aria-invalid="true" @enderror>
                        <option value="draft" @selected(old('status', $item->status) === 'draft')>{{ __('Черновик') }}</option>
                        <option value="published" @selected(old('status', $item->status) === 'published')>{{ __('Опубликовано') }}</option>
                        <option value="hidden" @selected(old('status', $item->status) === 'hidden')>{{ __('Скрыто') }}</option>
                    </select>
                    @error('status')<span class="nk-hint" style="color:var(--rose)">{{ $message }}</span>@enderror
                </label>
                <label class="nk-field">
                    <span class="nk-label">{{ __('Дата публикации') }}</span>
                    <input type="datetime-local" name="published_at" id="published_at" class="nk-input"
                           value="{{ old('published_at', optional($item->published_at)->format('Y-m-d\TH:i')) }}"
                           @error('published_at') aria-invalid="true" @enderror>
                    @error('published_at')<span class="nk-hint" style="color:var(--rose)">{{ $message }}</span>@enderror
                </label>
            </div>

            <div class="nk-field">
                <span class="nk-label">{{ __('Обложка') }}</span>
                @if ($item->cover_url)
                    <img src="{{ $item->cover_url }}" alt="{{ __('Текущая обложка статьи') }}"
                         style="max-width:240px;border-radius:8px">
                    <label class="nk-flex nk-wrap">
                        <input type="checkbox" class="nk-checkbox" name="remove_cover" id="remove_cover" value="1" @checked(old('remove_cover'))>
                        <span>{{ __('Удалить обложку') }}</span>
                    </label>
                @endif
                <input type="file" name="cover" id="cover" class="nk-input" accept="image/*"
                       @error('cover') aria-invalid="true" @enderror>
                @error('cover')<span class="nk-hint" style="color:var(--rose)">{{ $message }}</span>@enderror
            </div>

            <div class="nk-flex nk-wrap">
                <button type="submit" class="nk-btn primary">{{ __('Сохранить') }}</button>
                <a href="{{ route('lk.admin.news-feed.index') }}" class="nk-btn outline">{{ __('К списку') }}</a>
            </div>
        </form>
    </section>
@endsection
