{{--
|НЕКСУС ЛК 2026-12-07 Иконка-плитка (для списков, уведомлений, документов).
| Пример: <x-nexus-ico-tile tone="lime" icon="doc" />
--}}
@props(['icon' => 'doc', 'tone' => null, 'size' => 18])
<span class="nk-ico-tile" @if($tone) data-tone="{{ $tone }}" @endif {{ $attributes }}>
    <x-nexus-icon name="{{ $icon }}" :size="$size" />
</span>
