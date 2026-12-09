<section>
    <div class="nk-card-title">{{ __('Смена пароля') }}</div>
    <p class="nk-muted nk-mb-2">{{ __('Используйте надёжный пароль для защиты аккаунта.') }}</p>

    <form method="post" action="{{ route('password.update') }}">
        @csrf
        @method('put')

        <div class="nk-field nk-mb-2">
            <label for="update_password_current_password" class="nk-label">{{ __('Текущий пароль') }}</label>
            <input id="update_password_current_password" name="current_password" type="password" class="nk-input {{ optional($errors->updatePassword)->has('current_password') ? 'is-invalid' : '' }}" autocomplete="current-password">
            @error('current_password', 'updatePassword')
                <div class="nk-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="nk-field nk-mb-2">
            <label for="update_password_password" class="nk-label">{{ __('Новый пароль') }}</label>
            <input id="update_password_password" name="password" type="password" class="nk-input {{ optional($errors->updatePassword)->has('password') ? 'is-invalid' : '' }}" autocomplete="new-password">
            @error('password', 'updatePassword')
                <div class="nk-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="nk-field nk-mb-2">
            <label for="update_password_password_confirmation" class="nk-label">{{ __('Подтверждение пароля') }}</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="nk-input {{ optional($errors->updatePassword)->has('password_confirmation') ? 'is-invalid' : '' }}" autocomplete="new-password">
            @error('password_confirmation', 'updatePassword')
                <div class="nk-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="nk-flex nk-mt-2">
            <button type="submit" class="nk-btn primary">{{ __('Сменить пароль') }}</button>
        </div>
    </form>
</section>
