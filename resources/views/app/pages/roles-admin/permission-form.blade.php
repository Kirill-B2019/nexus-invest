@extends('layouts.nexus.lk')

@section('nkTitle', $permission ? __('Редактирование разрешения') : __('Создание разрешения'))

@section('nkContent')
    <x-nexus-page-header
        title="{{ $permission ? __('Редактирование разрешения') : __('Создание разрешения') }}"
        :crumbs="[['Личный кабинет', route('lk')], ['Разрешения', route('lk.admin.roles.permissions')], [$permission ? $permission->name : __('Новое')]]" />

    @if($errors->any())
        <div class="nk-demo" role="alert">
            @foreach($errors->all() as $e)
                <div>{{ $e }}</div>
            @endforeach
        </div>
    @endif

    <section class="nk-card">
            <form method="post" action="{{ $permission ? route('lk.admin.roles.permission.update', $permission) : route('lk.admin.roles.permission.store') }}">
                @csrf
                @if($permission) @method('PATCH') @endif
                <div class="nk-field nk-mb-2">
                    <label for="name" class="nk-label">{{ __('Название разрешения') }}</label>
                    <input type="text" class="nk-input" id="name" name="name" value="{{ old('name', $permission?->name) }}" required maxlength="255" placeholder="например: use-messenger">
                </div>
                <div class="nk-field nk-mb-2">
                    <label for="slug" class="nk-label">{{ __('Описание (slug)') }}</label>
                    <input type="text" class="nk-input" id="slug" name="slug" value="{{ old('slug', $permission?->slug) }}" maxlength="500" placeholder="{{ __('Краткое описание разрешения') }}">
                </div>
                <div class="nk-flex nk-mt-2">
                    <button type="submit" class="nk-btn primary">{{ __('Сохранить') }}</button>
                    <a href="{{ route('lk.admin.roles.permissions') }}" class="nk-btn outline">{{ __('Отмена') }}</a>
                </div>
            </form>
    </section>
@endsection
