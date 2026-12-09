{{--
|НЕКСУС ЛК 2026-12-07 Статусный бейдж.
|
| Варианты использования:
|   <x-nexus-badge status="moderation" />                     — статус из config('lk.statuses')
|   <x-nexus-badge tone="lime" label="Активен" />             — произвольный
|   <x-nexus-badge tone="teal" dot-only />                    — только цветная точка (чипы ролей)
--}}
@props(['status' => null, 'tone' => 'muted', 'label' => null, 'dot' => true, 'dotOnly' => false])

@php
    $nkStatuses = config('lk.statuses', []);
    if ($status && isset($nkStatuses[$status])) {
        [$label, $tone] = $nkStatuses[$status];
    }
@endphp
@if ($dotOnly)
    <span class="nk-dot" data-tone="{{ $tone }}" aria-hidden="true"></span>
@else
    <span class="nk-badge" data-tone="{{ $tone }}" {{ $attributes }}>
        @if ($dot)<span class="nk-dot"></span>@endif
        {{ $label }}
    </span>
@endif
