@extends('layouts.nexus.lk')

@section('nkTitle', __('Разрешения'))

@section('nkContent')
    <x-nexus-page-header
        title="{{ __('Разрешения') }}"
        subtitle="{{ __('Настраивайте полномочия, назначаемые системным ролям.') }}"
        :crumbs="[['Личный кабинет', route('lk')], ['Роли', route('lk.admin.roles.roles')], ['Разрешения']]">
        <x-slot:actions>
            <a href="{{ route('lk.admin.roles.permission.create') }}" class="nk-btn primary">{{ __('Создать разрешение') }}</a>
        </x-slot:actions>
    </x-nexus-page-header>

        <section class="nk-card">
            <p class="nk-muted nk-mb-2">{{ __('Разрешения назначаются ролям в разделе «Роли».') }}</p>
            <div class="nk-table-wrap">
                <table class="nk-table">
                    <thead>
                        <tr>
                            <th>{{ __('Название') }}</th>
                            <th>{{ __('Описание (slug)') }}</th>
                            <th>{{ __('Guard') }}</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($permissions as $perm)
                            <tr>
                                <td data-label="{{ __('Название') }}">{{ $perm->name }}</td>
                                <td class="nk-muted" data-label="{{ __('Описание (slug)') }}">{{ $perm->slug ?? '—' }}</td>
                                <td data-label="{{ __('Guard') }}">{{ $perm->guard_name }}</td>
                                <td class="actions-cell">
                                    @if ($perm->getKey())
                                        <div class="nk-flex">
                                            <a href="{{ route('lk.admin.roles.permission.edit', ['permission' => $perm]) }}" class="nk-btn outline sm mr-1">{{ __('Изменить') }}</a>
                                            <form method="post" action="{{ route('lk.admin.roles.permission.destroy', ['permission' => $perm]) }}" data-swal-confirm="{{ __('Удалить разрешение?') }}" data-swal-title="{{ __('Подтверждение') }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="nk-btn danger sm">{{ __('Удалить') }}</button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="nk-muted">{{ __('Недоступно: отсутствует ID') }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="nk-muted">{{ __('Нет разрешений.') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
@endsection
