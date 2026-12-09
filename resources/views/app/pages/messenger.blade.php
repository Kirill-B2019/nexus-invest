@extends('layouts.nexus.lk')

@section('nkTitle', 'Мессенджер')

@push('styles')
    <style>
        .nk-messenger-frame-wrap { height:calc(100vh - 250px); min-height:480px; overflow:hidden; border:1px solid var(--line); border-radius:var(--r-lg); background:var(--charcoal); }
        .nk-messenger-frame { display:block; width:100%; height:100%; border:0; background:#fff; }
        .nk-messenger-error { display:none; margin-top:12px; padding:12px 14px; color:#ffaaa6; background:rgba(242,99,95,.08); border:1px solid rgba(242,99,95,.25); border-radius:var(--r-md); }
        @media (max-width:720px) { .nk-messenger-frame-wrap { height:calc(100vh - 220px); min-height:380px; } }
    </style>
@endpush

@section('nkContent')
    <x-nexus-page-header
        title="{{ __('Мессенджер') }}"
        subtitle="{{ __('Переписка с участниками платформы через подключённый клиент.') }}"
        :crumbs="[['Личный кабинет', route('lk')], ['Мессенджер']]">
        @if (!empty($use_trueconf))
            <x-slot:actions>
                <a href="#" id="messenger-open-new" class="nk-btn outline" target="_blank" rel="noopener">{{ __('Открыть в новом окне') }}</a>
            </x-slot:actions>
        @endif
    </x-nexus-page-header>

    <div class="nk-messenger-frame-wrap">
        @if (!empty($use_trueconf))
            <iframe id="trueconf-frame" title="{{ __('Мессенджер TrueConf') }}" class="nk-messenger-frame" allow="microphone; camera"></iframe>
        @else
            <iframe src="{{ asset('nmess/index.html') }}" title="{{ __('Мессенджер НЕКСУС') }}" class="nk-messenger-frame"></iframe>
        @endif
    </div>
    @if (!empty($use_trueconf))
        <p id="messenger-error" class="nk-messenger-error" role="alert"></p>
        <script>
        (function() {
            var apiUrl = @json(url('/api/messenger/trueconf-token'));
            var frame = document.getElementById('trueconf-frame');
            var link = document.getElementById('messenger-open-new');
            var error = document.getElementById('messenger-error');
            fetch(apiUrl, { credentials: 'include' })
                .then(function(response) {
                    if (!response.ok) throw new Error(response.status === 403 ? @json(__('Нет доступа к мессенджеру.')) : @json(__('Ошибка загрузки мессенджера.')));
                    return response.json();
                })
                .then(function(data) {
                    var baseUrl = (data.web_client_url || '').replace(/\/$/, '');
                    if (!baseUrl || !data.access_token) throw new Error(@json(__('Сервис не вернул данные для входа.')));
                    var separator = baseUrl.indexOf('?') >= 0 ? '&' : '?';
                    var clientUrl = baseUrl + separator + 'access_token=' + encodeURIComponent(data.access_token);
                    frame.src = clientUrl;
                    link.href = clientUrl;
                })
                .catch(function(exception) {
                    error.textContent = exception.message || @json(__('Не удалось загрузить мессенджер.'));
                    error.style.display = 'block';
                });
        })();
        </script>
    @endif
@endsection
