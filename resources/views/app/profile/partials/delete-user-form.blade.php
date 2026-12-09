<section x-data="nkModal()" @if(optional($errors->userDeletion)->isNotEmpty()) x-init="$nextTick(() => open('delete'))" @endif>
    <div class="nk-card-title">{{ __('Удаление аккаунта') }}</div>
    <p class="nk-muted nk-mb-2">{{ __('После удаления аккаунта все данные будут удалены безвозвратно. Сохраните нужные данные заранее.') }}</p>

    @if(optional($errors->userDeletion)->isNotEmpty())
        <div class="nk-error nk-mb-2" role="alert">{{ __('Исправьте ошибки в форме удаления.') }}</div>
    @endif

    <button type="button" class="nk-btn danger" x-on:click="open('delete', $event)">
        {{ __('Удалить аккаунт') }}
    </button>

    <div class="nk-modal" x-ref="deleteModal" x-show="isOpen('delete')" x-cloak x-on:keydown.escape.window="close()" x-on:click.self="close()" x-on:keydown.tab="trapFocus($event)">
        <div class="nk-modal-box nk-profile-delete-dialog" role="dialog" aria-modal="true" aria-labelledby="confirmDeleteAccountModalLabel" tabindex="-1">
            <div class="nk-flex nk-profile-modal-header">
                <h2 id="confirmDeleteAccountModalLabel">{{ __('Удалить аккаунт?') }}</h2>
                <button type="button" class="nk-ico-btn" x-on:click="close()" aria-label="{{ __('Закрыть') }}">×</button>
            </div>
            <form method="post" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('delete')
                    <div class="nk-profile-modal-body">
                        <p class="nk-muted">{{ __('Все данные аккаунта будут удалены безвозвратно. Введите пароль для подтверждения.') }}</p>
                        <div class="nk-field">
                            <label for="password_confirm_delete" class="nk-label">{{ __('Пароль') }}</label>
                            <input id="password_confirm_delete" name="password" type="password" class="nk-input {{ optional($errors->userDeletion)->has('password') ? 'is-invalid' : '' }}" placeholder="{{ __('Пароль') }}" required autocomplete="current-password">
                            @error('password', 'userDeletion')
                                <div class="nk-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="nk-flex nk-profile-modal-footer">
                        <button type="button" class="nk-btn outline" x-on:click="close()">{{ __('Отмена') }}</button>
                        <button type="submit" class="nk-btn danger">{{ __('Удалить аккаунт') }}</button>
                    </div>
            </form>
        </div>
    </div>
</section>
