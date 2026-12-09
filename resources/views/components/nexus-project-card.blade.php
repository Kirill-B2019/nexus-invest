{{--
|НЕКСУС ЛК 2026-12-07 Карточка проекта (каталог, маркетплейс, портфель).
| $project: [
|   'name', 'industry', 'region', 'amount' => '120 млн ₽',
|   'yield' => '13,5%', 'progress' => 68, 'status' => 'funding',
|   'meta' => 'Срок 24 мес · от 100 000 ₽', 'url', 'label' => 'Ключевой проект'
| ]
| Пример: <x-nexus-project-card :project="$p" />
--}}
@props(['project' => []])
<article class="nk-card" style="display:flex;flex-direction:column;gap:12px;height:100%">
    <div class="nk-flex nk-wrap" style="align-items:flex-start">
        <div class="nk-grow">
            @if (!empty($project['label']))
                <span class="nk-badge" data-tone="purple" style="margin-bottom:8px">{{ $project['label'] }}</span>
            @endif
            <h3 style="font-size:16.5px;line-height:1.3">{{ $project['name'] ?? '' }}</h3>
            <div class="nk-row-meta" style="margin-top:6px">
                @if (!empty($project['industry']))<span>{{ $project['industry'] }}</span>@endif
                @if (!empty($project['region']))<span>·</span><span>{{ $project['region'] }}</span>@endif
            </div>
        </div>
        @if (!empty($project['status']))
            <x-nexus-badge :status="$project['status']" />
        @endif
    </div>

    <div class="nk-grid" style="grid-template-columns: 1fr 1fr; gap:10px">
        <div>
            <div class="nk-stat-label">{{ __('Объём') }}</div>
            <div style="color:#fff;font-weight:800;font-family:var(--font-head);font-size:18px">{{ $project['amount'] ?? '—' }}</div>
        </div>
        <div>
            <div class="nk-stat-label">{{ __('Доходность') }}</div>
            <div style="color:var(--lime);font-weight:800;font-family:var(--font-head);font-size:18px">{{ $project['yield'] ?? '—' }}</div>
        </div>
    </div>

    <x-nexus-progress :value="$project['progress'] ?? 0" label="{{ __('Сбор средств') }}" />

    @if (!empty($project['meta']))
        <div class="nk-row-meta">{{ $project['meta'] }}</div>
    @endif

    <a href="{{ $project['url'] ?? '#' }}" class="nk-btn outline sm" style="align-self:flex-start;margin-top:auto">
        {{ __('Подробнее') }} <x-nexus-icon name="chevron" :size="14" />
    </a>
</article>
