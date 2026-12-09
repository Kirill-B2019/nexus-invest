{{--
|НЕКСУС ЛК 2026-12-07 Заголовок страницы: крошки + H1 + подзаголовок + действия.
|
| Пример:
|   <x-nexus-page-header
|       :crumbs="[['Личный кабинет', route('lk')], ['Кошелёк']]"
|       title="Кошелёк"
|       subtitle="Пополнение, вывод и распределение средств по проектам">
|       <x-slot:actions>
|           <button class="nk-btn primary">Пополнить</button>
|       </x-slot:actions>
|   </x-nexus-page-header>
--}}
@props(['title' => '', 'subtitle' => null, 'crumbs' => null])
<div class="nk-page-head">
    <div class="nk-grow">
        @if ($crumbs && is_array($crumbs) && count($crumbs))
            <nav class="nk-crumbs" aria-label="{{ __('Навигация') }}">
                @foreach ($crumbs as $i => $crumb)
                    @if ($i > 0)<span class="sep">/</span>@endif
                    @if (isset($crumb[1]))
                        <a href="{{ $crumb[1] }}">{{ $crumb[0] }}</a>
                    @else
                        <span>{{ $crumb[0] }}</span>
                    @endif
                @endforeach
            </nav>
        @endif
        <h1>{{ $title }}</h1>
        @if ($subtitle)<p class="nk-page-sub">{{ $subtitle }}</p>@endif
    </div>
    @if (isset($actions) && !$actions->isEmpty())
        <div class="nk-page-actions">{{ $actions }}</div>
    @endif
</div>
