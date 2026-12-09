{{--
|НЕКСУС ЛК 2026-12-07 Футер закрытой части.
--}}
<footer class="nk-footer">
    <div class="nk-flex nk-wrap">
        <span>© {{ date('Y') }} {{ config('app.name', 'НЕКСУС') }} — инвестиционная платформа</span>
        <span class="grow"></span>
        <a href="{{ route('lk') }}" class="nk-link">{{ __('Личный кабинет') }}</a>
        <span class="nk-muted">·</span>
        <span class="nk-muted">{{ __('Версия ЛК 2.0 (НЕКСУС)') }}</span>
    </div>
</footer>
