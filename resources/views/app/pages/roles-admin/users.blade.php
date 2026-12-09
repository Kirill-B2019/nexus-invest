@extends('layouts.nexus.lk')

@section('nkTitle', __('Пользователи'))

@section('nkContent')
    <x-nexus-page-header
        title="{{ __('Пользователи и роли') }}"
        subtitle="{{ __('Назначайте стандартные роли участникам личного кабинета.') }}"
        :crumbs="[['Личный кабинет', route('lk')], ['Управление ролями']]" />

    <section class="nk-card">
            <p class="nk-muted nk-mb-2">{{ __('Назначьте роли пользователям. Нажмите «Изменить роли» у нужного пользователя.') }}</p>
            <div class="nk-table-wrap">
                <table class="nk-table">
                    <thead>
                        <tr>
                            <th>{{ __('Имя') }}</th>
                            <th>{{ __('Email') }}</th>
                            <th>{{ __('Роли') }}</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td data-label="{{ __('Имя') }}">{{ $user->name }}</td>
                                <td data-label="{{ __('Email') }}">{{ $user->email }}</td>
                                <td data-label="{{ __('Роли') }}">
                                    @forelse($user->roles as $r)
                                        <span class="nk-badge" data-tone="muted">{{ $r->name }}</span>
                                    @empty
                                        <span class="nk-muted">—</span>
                                    @endforelse
                                </td>
                                <td class="actions-cell">
                                    @if ($user->getKey())
                                        <a href="{{ route('lk.admin.roles.user.edit', ['user' => $user]) }}" class="nk-btn outline sm">{{ __('Изменить роли') }}</a>
                                    @else
                                        <span class="nk-muted">{{ __('Недоступно: отсутствует ID') }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
    </section>
@endsection
