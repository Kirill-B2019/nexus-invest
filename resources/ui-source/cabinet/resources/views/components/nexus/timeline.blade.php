{{--
|НЕКСУС ЛК 2026-12-07 Timeline статусов (продвижение проекта/сделки).
| $items: [['title' => '…', 'meta' => '…', 'state' => 'done|active|']]
| Пример: <x-nexus-timeline :items="$steps" />
--}}
@props(['items' => []])
<div class="nk-timeline">
    @foreach ($items as $item)
        <div class="nk-tl-item {{ ($item['state'] ?? '') === 'done' ? 'is-done' : '' }} {{ ($item['state'] ?? '') === 'active' ? 'is-active' : '' }}">
            <div class="nk-tl-title">{{ $item['title'] }}</div>
            @if (!empty($item['meta']))
                <div class="nk-tl-meta">{{ $item['meta'] }}</div>
            @endif
        </div>
    @endforeach
</div>
