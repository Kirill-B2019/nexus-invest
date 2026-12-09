@extends('layouts.nexus.lk')

@section('nkTitle', $project->name ?: __('Проект'))

@section('nkContent')
    <x-nexus-page-header
        :title="$project->name ?: __('Проект без названия')"
        :subtitle="$project->pitch ?: __('Сведения о проекте и результате рассмотрения.')"
        :crumbs="[['Личный кабинет', route('lk')], ['Мои проекты', route('lk.projects.my')], [$project->name ?: __('Проект')]]">
        <x-slot:actions>
            <x-nexus-badge :status="$project->status" :label="\App\Models\Project::statusLabel($project->status)" />
            @if ($project->canEdit())
                <a href="{{ route('lk.projects.edit', $project) }}" class="nk-btn primary">{{ __('Редактировать') }}</a>
            @endif
        </x-slot:actions>
    </x-nexus-page-header>

    @if ($project->isRejected())
        <div class="nk-card nk-mb-2" role="status">
            <div class="nk-card-title">{{ __('Проект отклонён') }}</div>
            <p class="nk-muted">{{ $project->moderation_comment ?: __('Комментарий модератора не указан.') }}</p>
            @if ($project->canEdit())
                <a href="{{ route('lk.projects.edit', $project) }}" class="nk-btn primary">{{ __('Исправить проект') }}</a>
            @endif
        </div>
    @elseif ($project->isModeration())
        <div class="nk-card nk-mb-2">{{ __('Проект ожидает решения модератора.') }}</div>
    @elseif ($project->isApproved())
        <div class="nk-card nk-mb-2">{{ __('Проект одобрен.') }}</div>
    @endif

    <div class="nk-grid cols-2 nk-mb-2">
        <section class="nk-card">
            <h2 class="nk-card-title">{{ __('Описание проекта') }}</h2>
            <p>{{ $project->description ?: '—' }}</p>
            <p class="nk-muted">{{ $project->industry ?: '—' }} · {{ $project->region ?: '—' }}</p>
        </section>
        <section class="nk-card">
            <h2 class="nk-card-title">{{ __('Параметры') }}</h2>
            <x-nexus-kpi :rows="[
                ['k' => __('Запрошенный объём'), 'v' => $project->target_amount ? number_format($project->target_amount, 0, ',', ' ').' ₽' : '—'],
                ['k' => __('Минимальная сумма'), 'v' => $project->min_investment ? number_format($project->min_investment, 0, ',', ' ').' ₽' : '—'],
                ['k' => __('Срок реализации'), 'v' => $project->duration_months ? $project->duration_months.' '. __('мес.') : '—'],
                ['k' => __('Подано'), 'v' => $project->submitted_at?->format('d.m.Y H:i') ?? '—'],
            ]" />
        </section>
    </div>

    @if ($project->documents->isNotEmpty())
        <section class="nk-card">
            <h2 class="nk-card-title">{{ __('Документы проекта') }}</h2>
            <div class="nk-list">
                @foreach ($project->documents as $document)
                    <a class="nk-row" href="{{ route('lk.projects.document.download', [$project, $document]) }}">
                        <span class="nk-row-title">{{ \App\Models\ProjectDocument::typeLabel($document->type) }}</span>
                        <span class="nk-row-meta">{{ $document->original_name ?? basename($document->path) }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    @if ($project->canSubmit())
        <form method="POST" action="{{ route('lk.projects.submit', $project) }}" class="nk-mt-2">
            @csrf
            <button type="submit" class="nk-btn primary">{{ __('Отправить на модерацию') }}</button>
        </form>
    @endif
@endsection
