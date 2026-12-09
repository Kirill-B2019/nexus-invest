@extends('layouts.nexus.lk')

@section('nkTitle', 'Создать уведомление')

@section('nkContent')
    <x-nexus-page-header
        title="{{ __('Создать уведомление') }}"
        subtitle="{{ __('Сформируйте сообщение и выберите, кому оно будет доставлено.') }}"
        :crumbs="[['Личный кабинет', route('lk')], ['Уведомления', route('lk.admin.notifications.index')], ['Создать']]">
        <x-slot:actions>
            <a href="{{ route('lk.admin.notifications.index') }}" class="nk-btn ghost">{{ __('К списку') }}</a>
        </x-slot:actions>
    </x-nexus-page-header>

    <form method="post" action="{{ route('lk.admin.notifications.store') }}" class="nk-grid sidebar-2">
        @csrf
        <section class="nk-card">
            <div class="nk-card-title">{{ __('Содержание') }}</div>
            <div class="nk-field">
                <label for="title" class="nk-label">{{ __('Заголовок') }} *</label>
                <input type="text" class="nk-input @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title') }}" maxlength="255" required>
                @error('title')<span class="nk-hint" role="alert">{{ $message }}</span>@enderror
            </div>
            <div class="nk-field">
                <label for="body" class="nk-label">{{ __('Текст') }} *</label>
                <textarea class="nk-textarea @error('body') is-invalid @enderror" id="body" name="body" rows="6" maxlength="5000" required>{{ old('body') }}</textarea>
                @error('body')<span class="nk-hint" role="alert">{{ $message }}</span>@enderror
            </div>
            <div class="nk-field">
                <label for="link" class="nk-label">{{ __('Ссылка') }}</label>
                <input type="url" class="nk-input @error('link') is-invalid @enderror" id="link" name="link" value="{{ old('link') }}" maxlength="500" placeholder="https://">
                @error('link')<span class="nk-hint" role="alert">{{ $message }}</span>@enderror
            </div>
        </section>

        <div style="display:flex;flex-direction:column;gap:14px">
            <section class="nk-card">
                <div class="nk-card-title">{{ __('Параметры доставки') }}</div>
                <div class="nk-field">
                    <label for="importance" class="nk-label">{{ __('Важность') }}</label>
                    <select class="nk-select @error('importance') is-invalid @enderror" id="importance" name="importance">
                        @foreach ($importanceLevels as $value => $label)
                            <option value="{{ $value }}" @selected(old('importance', 'normal') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('importance')<span class="nk-hint" role="alert">{{ $message }}</span>@enderror
                </div>
                <div class="nk-field">
                    <label for="expires_at" class="nk-label">{{ __('Срок действия') }}</label>
                    <input type="datetime-local" class="nk-input @error('expires_at') is-invalid @enderror" id="expires_at" name="expires_at" value="{{ old('expires_at') }}">
                    <span class="nk-hint">{{ __('Не заполняйте, если уведомление не должно истекать.') }}</span>
                    @error('expires_at')<span class="nk-hint" role="alert">{{ $message }}</span>@enderror
                </div>
                <div class="nk-field">
                    <span class="nk-label">{{ __('Аудитория') }}</span>
                    <div style="display:grid;gap:10px">
                        <label style="display:flex;align-items:center;gap:10px">
                            <input type="radio" name="audience" value="all" @checked(old('audience', 'all') === 'all')>
                            <span>{{ __('Все пользователи с доступом в ЛК') }}</span>
                        </label>
                        <label style="display:flex;align-items:center;gap:10px">
                            <input type="radio" name="audience" value="role" @checked(old('audience') === 'role')>
                            <span>{{ __('Пользователи по роли') }}</span>
                        </label>
                        <label style="display:flex;align-items:center;gap:10px">
                            <input type="radio" name="audience" value="user" @checked(old('audience') === 'user')>
                            <span>{{ __('Конкретный пользователь') }}</span>
                        </label>
                    </div>
                    @error('audience')<span class="nk-hint" role="alert">{{ $message }}</span>@enderror
                </div>
                <div class="nk-field" id="role_select_wrap" @if (old('audience') !== 'role') hidden @endif>
                    <label for="role_id" class="nk-label">{{ __('Роль') }}</label>
                    <select class="nk-select @error('role_id') is-invalid @enderror" name="role_id" id="role_id">
                        <option value="">{{ __('Выберите роль') }}</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}" @selected((int) old('role_id') === $role->id)>{{ $role->name }}</option>
                        @endforeach
                    </select>
                    @error('role_id')<span class="nk-hint" role="alert">{{ $message }}</span>@enderror
                </div>
                <div class="nk-field" id="user_select_wrap" @if (old('audience') !== 'user') hidden @endif>
                    <label for="user_id" class="nk-label">{{ __('ID пользователя') }}</label>
                    <input type="number" class="nk-input @error('user_id') is-invalid @enderror" name="user_id" id="user_id" value="{{ old('user_id') }}" placeholder="{{ __('Введите ID пользователя') }}" min="1">
                    @error('user_id')<span class="nk-hint" role="alert">{{ $message }}</span>@enderror
                </div>
            </section>

            <section class="nk-card">
                <div class="nk-card-title">{{ __('Отправка') }}</div>
                <p class="nk-muted" style="font-size:13px">{{ __('Уведомление появится в кабинете каждого выбранного получателя.') }}</p>
                <div class="nk-flex nk-wrap nk-mt-2">
                    <button type="submit" class="nk-btn primary">{{ __('Отправить уведомление') }}</button>
                    <a href="{{ route('lk.admin.notifications.index') }}" class="nk-btn ghost">{{ __('Отмена') }}</a>
                </div>
            </section>
        </div>
    </form>

    @push('scripts')
        <script>
            document.querySelectorAll('input[name="audience"]').forEach(function (radio) {
                radio.addEventListener('change', function () {
                    document.getElementById('role_select_wrap').hidden = this.value !== 'role';
                    document.getElementById('user_select_wrap').hidden = this.value !== 'user';
                });
            });
        </script>
    @endpush
@endsection
