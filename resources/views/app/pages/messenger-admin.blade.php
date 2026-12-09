@extends('layouts.nexus.lk')

@section('nkTitle', 'Управление мессенджером')

@section('nkContent')
    <x-nexus-page-header
        title="{{ __('Управление мессенджером') }}"
        subtitle="{{ __('Назначайте доступ к Nmess и управляйте синхронизацией с TrueConf.') }}"
        :crumbs="[['Личный кабинет', route('lk')], ['Управление мессенджером']]" />

    @if(!($trueconf_configured ?? false))
        <div class="nk-demo" role="status">
            {{ __('TrueConf не настроен. Укажите TRUECONF_CLIENT_ID и TRUECONF_CLIENT_SECRET в .env. Назначение доступа создаст учётные записи после настройки.') }}
        </div>
    @endif

    <div class="nk-card">
            <p class="nk-muted nk-mb-2">{{ __('Отметьте пользователей, которым разрешён доступ к мессенджеру (чат и звонки). При первом включении для них создаётся учётная запись в TrueConf.') }}</p>
            @if($trueconf_configured ?? false)
                <div class="nk-mb-2">
                    <form method="post" action="{{ route('lk.admin.messenger.sync') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="nk-btn outline sm">{{ __('Синхронизировать пользователей с сервером TrueConf') }}</button>
                    </form>
                </div>
            @endif
            <form method="post" action="{{ route('lk.admin.messenger.update') }}">
                @csrf
                <p class="nk-mobile-scroll-hint">{{ __('На узком экране таблицу можно прокручивать по горизонтали.') }}</p>
                <div class="nk-table-wrap" role="region" aria-label="{{ __('Пользователи Nmess; прокручиваемая таблица') }}" tabindex="0">
                    <table class="nk-table">
                        <thead>
                            <tr>
                                <th>{{ __('Имя') }}</th>
                                <th>{{ __('Email') }}</th>
                                <th>{{ __('Доступ к мессенджеру') }}</th>
                                <th>{{ __('Логин TrueConf') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users ?? [] as $user)
                                <tr>
                                    <td data-label="{{ __('Имя') }}">
                                        <input type="hidden" name="user_ids[]" value="{{ $user->id }}">
                                        {{ $user->name }}
                                    </td>
                                    <td data-label="{{ __('Email') }}">{{ $user->email }}</td>
                                    <td data-label="{{ __('Доступ к мессенджеру') }}">
                                        <input class="nk-checkbox" id="messenger-user-{{ $user->id }}" type="checkbox" name="users[]" value="{{ $user->id }}" {{ $user->messenger_access ? 'checked' : '' }}>
                                        <label class="nk-label" for="messenger-user-{{ $user->id }}">{{ __('Доступ включён') }}</label>
                                    </td>
                                    <td class="nk-muted" data-label="{{ __('Логин TrueConf') }}">{{ $user->trueconf_login ?? '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="nk-flex nk-mt-2">
                    <button type="submit" class="nk-btn primary">{{ __('Сохранить доступ') }}</button>
                </div>
            </form>
            @if ($users->hasPages())
                <div class="nk-pager">{{ $users->links() }}</div>
            @endif
    </div>
@endsection
