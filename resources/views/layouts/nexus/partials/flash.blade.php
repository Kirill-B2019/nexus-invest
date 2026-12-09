{{--
|НЕКСУС ЛК 2026-12-07 Тосты flash-сообщений (совместимы с ключами репо:
| alert_error, alert_success, alert_warning, error, status, info).
--}}
<div class="nk-toasts" aria-live="polite">
    @foreach ([
        'alert_success' => 'success',
        'alert_error'   => 'error',
        'alert_warning' => 'warning',
        'error'         => 'error',
        'status'        => 'info',
        'info'          => 'info',
    ] as $key => $tone)
        @if (session()->has($key))
            <div class="nk-toast" data-tone="{{ $tone }}"
                 x-data="{ show: true }"
                 x-show="show"
                 x-init="setTimeout(() => show = false, 6000)"
                 x-transition.opacity.duration.300ms
                 role="status">
                <x-nexus-icon name="info" />
                <span class="grow">{{ session($key) }}</span>
                <button type="button" class="nk-ico-btn" style="width:28px;height:28px" x-on:click="show = false" aria-label="{{ __('Закрыть') }}">
                    <x-nexus-icon name="x" />
                </button>
            </div>
        @endif
    @endforeach
</div>
