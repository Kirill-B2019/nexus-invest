{{--
|НЕКСУС ЛК 2026-12-07 Пустое состояние раздела.
| Пример:
|   <x-nexus-empty title="Нет операций" desc="Пополните кошелёк, чтобы начать">
|       <a href="..." class="nk-btn primary">Пополнить</a>
|   </x-nexus-empty>
--}}
@props(['title' => __('Пока пусто'), 'desc' => null, 'icon' => null])
<div class="nk-card nk-empty" {{ $attributes }}>
    <div class="big">{{ $icon ?? '◌' }}</div>
    <h3>{{ $title }}</h3>
    @if ($desc)<p style="margin:6px 0 0">{{ $desc }}</p>@endif
    @if (isset($slot) && !$slot->isEmpty())
        <div class="nk-flex" style="justify-content:center;margin-top:16px">{{ $slot }}</div>
    @endif
</div>
