{{--
|НЕКСУС ЛК 2026-12-07 Шкала прогресса.
|
| Пример: <x-nexus-progress :value="68" tone="teal" label="Сбор средств" />
--}}
@props(['value' => 0, 'tone' => null, 'label' => null, 'showValue' => true])
@php
    $nkVal = max(0, min(100, (int) $value));
    // show-value="false" в Blade приходит строкой — приводим к boolean
    $nkShowValue = filter_var($showValue, FILTER_VALIDATE_BOOLEAN);
@endphp
<div>
    @if ($label)
        <div class="nk-flex nk-mb-2" style="margin-bottom:6px">
            <span class="nk-label">{{ $label }}</span>
            @if ($nkShowValue)
                <span class="grow nk-right nk-mono" style="color:#fff;font-weight:700">{{ $nkVal }}%</span>
            @endif
        </div>
    @endif
    <div class="nk-progress" role="progressbar"
         aria-label="{{ $label ?: __('Прогресс') }}"
         aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $nkVal }}"
         @if($tone) data-tone="{{ $tone }}" @endif>
        <i style="width: {{ $nkVal }}%"></i>
    </div>
</div>
