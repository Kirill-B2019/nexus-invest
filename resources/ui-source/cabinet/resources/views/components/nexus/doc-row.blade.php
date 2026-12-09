{{--
|НЕКСУС ЛК 2026-12-07 Строка документа/файла в списке.
| $doc: ['name' => '…', 'meta' => '…', 'size' => '1,2 МБ', 'tone' => 'lime', 'icon' => 'doc']
| Кнопки — в слот actions.
| Пример:
|   <x-nexus-doc-row :doc="['name' => 'Бизнес-план.pdf', 'meta' => '12.03.2026', 'size' => '2,1 МБ']">
|       <x-slot:actions><button class="nk-btn ghost sm">Скачать</button></x-slot:actions>
|   </x-nexus-doc-row>
--}}
@props(['doc' => []])
<div class="nk-row">
    <x-nexus-ico-tile :tone="$doc['tone'] ?? null" :icon="$doc['icon'] ?? 'doc'" />
    <div class="nk-row-main">
        <div class="nk-row-title">{{ $doc['name'] ?? '' }}</div>
        <div class="nk-row-meta">
            @if (!empty($doc['meta']))<span>{{ $doc['meta'] }}</span>@endif
            @if (!empty($doc['size']))<span>·</span><span>{{ $doc['size'] }}</span>@endif
        </div>
    </div>
    @if (isset($actions) && !$actions->isEmpty())
        <div class="nk-row-side">{{ $actions }}</div>
    @endif
</div>
