@extends('layouts.nexus.lk')

@section('nkTitle', __('Роли'))

@section('nkContent')
    <x-nexus-page-header
        title="{{ __('Роли') }}"
        subtitle="{{ __('Управляйте системными ролями и полномочиями пользователей.') }}"
        :crumbs="[['Личный кабинет', route('lk')], ['Управление ролями']]">
        <x-slot:actions>
            <a href="{{ route('lk.admin.roles.role.create') }}" class="nk-btn primary">{{ __('Создать роль') }}</a>
        </x-slot:actions>
    </x-nexus-page-header>

        <section class="nk-card">
            <p class="nk-muted nk-mb-2">{{ __('Создавайте роли и назначайте им разрешения.') }}</p>
            <div class="nk-table-wrap">
                <table class="nk-table">
                    <thead>
                        <tr>
                            <th>{{ __('Название') }}</th>
                            <th>{{ __('Описание (slug)') }}</th>
                            <th>{{ __('Разрешений') }}</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($roles as $role)
                            <tr>
                                <td data-label="{{ __('Название') }}">{{ $role->name }}</td>
                                <td class="text-muted small" data-label="{{ __('Описание (slug)') }}">{{ $role->slug ?? '—' }}</td>
                                <td data-label="{{ __('Разрешений') }}">{{ $role->permissions_count }}</td>
                                <td class="actions-cell">
                                    <div class="nk-flex">
                                        <a href="{{ route('lk.admin.roles.role.edit', $role) }}" class="nk-btn outline sm mr-1">{{ __('Изменить') }}</a>
                                        @if(!in_array($role->name, ['roles-admin'], true))
                                            <form method="post" action="{{ route('lk.admin.roles.role.destroy', $role) }}" data-swal-confirm="{{ __('Удалить роль?') }}" data-swal-title="{{ __('Подтверждение') }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="nk-btn danger sm">{{ __('Удалить') }}</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
@endsection
