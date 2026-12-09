@extends('layouts.nexus.lk')

@section('nkTitle', __('Роли пользователя'))

@section('nkContent')
    <x-nexus-page-header
        title="{{ __('Роли пользователя') }}"
        subtitle="{{ $user->name }} · {{ $user->email }}"
        :crumbs="[['Личный кабинет', route('lk')], ['Пользователи и роли', route('lk.admin.roles.users')], [$user->name]]" />

    @if($errors->any())
        <div class="nk-demo" role="alert">{{ $errors->first() }}</div>
    @endif

    <section class="nk-card">
            <p class="nk-muted nk-mb-2">{{ __('Отметьте роли и разрешения, которые должны быть назначены.') }}</p>
            <form method="post" action="{{ route('lk.admin.roles.user.update', $user) }}">
                @csrf
                @method('PATCH')
                <div class="nk-field nk-mb-3">
                    <span class="nk-label">{{ __('Роли') }}</span>
                    @if(!auth()->user()->hasRole('super-admin'))
                        <p class="text-muted small">{{ __('Администратор ролей может назначать только стандартные роли участника.') }}</p>
                    @endif
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach($roles as $role)
                            <div>
                                <div class="flex items-center gap-2">
                                    <input type="checkbox" class="nk-checkbox" id="role-{{ $role->id }}" name="roles[]" value="{{ $role->name }}" {{ $user->hasRole($role->name) ? 'checked' : '' }}>
                                    <label class="nk-label" for="role-{{ $role->id }}">
                                        {{ $role->name }}@if($role->slug)<span class="text-muted small"> — {{ $role->slug }}</span>@endif
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @if(auth()->user()->hasRole('super-admin'))
                <div class="nk-field nk-mb-3">
                    <span class="nk-label">{{ __('Разрешения (прямое назначение)') }}</span>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach($permissions as $perm)
                            <div>
                                <div class="flex items-center gap-2">
                                    <input type="checkbox" class="nk-checkbox" id="perm-{{ $perm->id }}" name="permissions[]" value="{{ $perm->id }}" {{ $user->hasPermissionTo($perm->name) ? 'checked' : '' }}>
                                    <label class="nk-label" for="perm-{{ $perm->id }}">
                                        {{ $perm->name }}@if($perm->slug)<span class="text-muted small"> — {{ $perm->slug }}</span>@endif
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if($permissions->isEmpty())
                        <p class="nk-muted">{{ __('Нет разрешений в системе.') }}</p>
                    @endif
                </div>
                @endif
                <div class="nk-flex nk-mt-2">
                    <button type="submit" class="nk-btn primary">{{ __('Сохранить') }}</button>
                    <a href="{{ route('lk.admin.roles.users') }}" class="nk-btn outline">{{ __('Отмена') }}</a>
                </div>
            </form>
    </section>
@endsection
