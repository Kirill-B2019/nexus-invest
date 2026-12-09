@extends('layouts.nexus.lk')

@section('nkTitle', $role ? __('Редактирование роли') : __('Создание роли'))

@section('nkContent')
    <x-nexus-page-header
        title="{{ $role ? __('Редактирование роли') : __('Создание роли') }}"
        :crumbs="[['Личный кабинет', route('lk')], ['Роли', route('lk.admin.roles.roles')], [$role ? $role->name : __('Новая')]]" />

    @if($errors->any())
        <div class="nk-demo" role="alert">
            @foreach($errors->all() as $e)
                <div>{{ $e }}</div>
            @endforeach
        </div>
    @endif

    <section class="nk-card">
            <form method="post" action="{{ $role ? route('lk.admin.roles.role.update', $role) : route('lk.admin.roles.role.store') }}">
                @csrf
                @if($role) @method('PATCH') @endif
                <div class="nk-field nk-mb-2">
                    <label for="name" class="nk-label">{{ __('Название роли') }}</label>
                    <input type="text" class="nk-input" id="name" name="name" value="{{ old('name', $role?->name) }}" required maxlength="255">
                </div>
                <div class="nk-field nk-mb-2">
                    <label for="slug" class="nk-label">{{ __('Описание (slug)') }}</label>
                    <input type="text" class="nk-input" id="slug" name="slug" value="{{ old('slug', $role?->slug) }}" maxlength="500" placeholder="{{ __('Краткое описание роли') }}">
                </div>
                <div class="nk-field nk-mb-2">
                    <span class="nk-label">{{ __('Разрешения') }}</span>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach($permissions as $perm)
                            <div>
                                <div class="flex items-center gap-2">
                                    @php
                                        $checked = $role && $role->hasPermissionTo($perm->name);
                                    @endphp
                                    <input type="checkbox" class="nk-checkbox" id="perm-{{ $perm->id }}" name="permissions[]" value="{{ $perm->id }}" {{ old('permissions') !== null ? (in_array($perm->id, old('permissions', [])) ? 'checked' : '') : ($checked ? 'checked' : '') }}>
                                    <label class="nk-label" for="perm-{{ $perm->id }}">{{ $perm->name }}@if($perm->slug)<span class="nk-muted"> — {{ $perm->slug }}</span>@endif</label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if($permissions->isEmpty())
                        <p class="nk-muted">{{ __('Нет разрешений в системе. Они создаются сидерами или при первом использовании (например, use-messenger).') }}</p>
                    @endif
                </div>
                <div class="nk-flex nk-mt-2">
                    <button type="submit" class="nk-btn primary">{{ __('Сохранить') }}</button>
                    <a href="{{ route('lk.admin.roles.roles') }}" class="nk-btn outline">{{ __('Отмена') }}</a>
                </div>
            </form>
    </section>
@endsection
