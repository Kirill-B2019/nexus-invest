{{--
|НЕКСУС ЛК 2026-12-07 Стат-карточка KPI.
|
| Пример:
|   <x-nexus-stat label="Портфель" value="2 480 000" suffix="₽"
|                 delta="+12,4% за квартал" trend="up" note="IRR 14,2%" />
|   <x-nexus-stat ...>произвольное содержимое вместо value</x-nexus-stat>
--}}
@props(['label' => '', 'value' => null, 'suffix' => null, 'delta' => null, 'trend' => 'flat', 'note' => null])
<div class="nk-card nk-stat" {{ $attributes }}>
    <span class="nk-stat-label">{{ $label }}</span>
    @if (isset($slot) && !$slot->isEmpty())
        {{ $slot }}
    @elseif ($value !== null)
        <span class="nk-stat-value">{{ $value }}@if($suffix)<small>{{ $suffix }}</small>@endif</span>
    @endif
    @if ($delta)
        <span class="nk-stat-delta {{ $trend }}">
            @if ($trend === 'up')<x-nexus-icon name="up" :size="13" />
            @elseif ($trend === 'down')<x-nexus-icon name="down" :size="13" />
            @else<x-nexus-icon name="info" :size="13" />@endif
            {{ $delta }}
        </span>
    @endif
    @if ($note)<span class="nk-card-note">{{ $note }}</span>@endif
</div>
